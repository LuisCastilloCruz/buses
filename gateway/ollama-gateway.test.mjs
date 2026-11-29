import test from 'node:test';import assert from 'node:assert/strict';import {randomBytes} from 'node:crypto';import {Gateway} from './core.mjs';
const request={tenant:1,channel:10,operation:'ollama',id:'ollama-test-01',payload:{model:'qwen3:1.7b',messages:[{role:'user',content:'Hola'}]}};
function setup(enabled=true){let calls=0;const g=new Gateway({database:':memory:',localResourceProbe:async()=>{},keys:{worker:{secret:'x'.repeat(32),tenants:[1]}},channels:{10:{tenant:1,ollamaEnabled:enabled,ollamaModel:'qwen3:1.7b',monthlyCapUnits:2,maxRequestUnits:1}},encryptionKey:randomBytes(32),fetcher:async url=>{assert.equal(url,'http://127.0.0.1:11434/api/chat');calls++;return new Response(JSON.stringify({done:true,message:{content:'Hola'},prompt_eval_count:10,eval_count:2}));}});return {g,calls:()=>calls};}
test('local provider works with external providers disabled; replay encrypted',async()=>{const {g,calls}=setup();try{const a=await g.execute({tenants:[1]},request),b=await g.execute({tenants:[1]},request);assert.deepEqual(a,b);assert.equal(calls(),1);assert.ok(!g.db.prepare('SELECT response FROM requests').get().response.includes('Hola'));}finally{g.close();}});
test('local tenant, channel, enabled flag and cap enforced',async()=>{const {g,calls}=setup();try{await assert.rejects(g.execute({tenants:[2]},request));await assert.rejects(g.execute({tenants:[1]},{...request,channel:11}));await g.execute({tenants:[1]},request);await g.execute({tenants:[1]},{...request,id:'ollama-test-02'});await assert.rejects(g.execute({tenants:[1]},{...request,id:'ollama-test-03'}),/cap exhausted/);assert.equal(calls(),2);}finally{g.close();}const off=setup(false);try{await assert.rejects(off.g.execute({tenants:[1]},request));assert.equal(off.calls(),0);}finally{off.g.close();}});
test('shared gateway database serializes independent local requests without charging rejected work',async()=>{const {g}=setup();let release;g.fetcher=()=>new Promise(r=>{release=r;});try{const first=g.execute({tenants:[1]},request);await assert.rejects(g.execute({tenants:[1]},{...request,id:'different-request'}),/queue busy/);assert.equal(g.db.prepare('SELECT used FROM caps').get().used,1);release(new Response(JSON.stringify({done:true,message:{content:'Hola'},prompt_eval_count:10,eval_count:2})));await first;assert.equal(g.db.prepare('SELECT count(*) n FROM local_leases').get().n,0);}finally{g.close();}});

test('uncertain local inference stays protected when PHP retries its original request',async()=>{const {g}=setup();let calls=0;g.fetcher=async()=>{calls++;throw Error('simulated dropped provider response');};try{await assert.rejects(g.execute({tenants:[1]},request),/reconcile/);await assert.rejects(g.execute({tenants:[1]},request),/Reconciliation/);assert.equal(calls,1);assert.equal(g.db.prepare('SELECT used FROM caps').get().used,1);assert.equal(g.db.prepare('SELECT state FROM requests').get().state,'unknown');}finally{g.close();}});

test('local diagnostics retain fixed causes without provider text before deferred admission',async()=>{
 for(const [error,code] of [[Error('Local inference resource guard'),'resource_guard'],[new DOMException('secret provider token','TimeoutError'),'unclassified'],[new SyntaxError('private conversation content'),'unclassified'],[Error('sensitive unclassified response'),'unclassified']]){
  const {g}=setup();g.localResourceProbe=async()=>{throw error;};try{
   await assert.rejects(g.execute({tenants:[1]},request),/deferred/);
   const row=g.db.prepare('SELECT * FROM local_diagnostics').get();assert.equal(row.code,code);assert.equal(row.id,request.id);assert.ok(!JSON.stringify(row).includes(error.message));
   await assert.rejects(g.execute({tenants:[1]},request),/deferred/);assert.equal(g.db.prepare('SELECT attempts FROM requests').get().attempts,0);assert.equal(g.db.prepare('SELECT used FROM caps').get().used,0);
  }finally{g.close();}
 }
});

test('resource rejection releases quota and identical retry infers exactly once after recovery',async()=>{
 const {g,calls}=setup();g.localResourceProbe=async()=>{throw Error('Local inference resource guard');};try{
  await assert.rejects(g.execute({tenants:[1]},request),e=>e.retryAfter===5);
  assert.equal(calls(),0);assert.equal(g.db.prepare('SELECT state FROM requests').get().state,'local_deferred');
  assert.equal(g.db.prepare('SELECT used FROM caps').get().used,0);
  assert.equal(g.db.prepare('SELECT count(*) n FROM local_leases').get().n,0);
  await assert.rejects(g.execute({tenants:[1]},{...request,payload:{...request.payload,model:'qwen3:4b'}}),/Idempotency conflict/);
  g.localProviders.clear();g.localResourceProbe=async()=>{};
  const a=await g.execute({tenants:[1]},request);assert.deepEqual(await g.execute({tenants:[1]},request),a);
  assert.equal(calls(),1);assert.equal(g.db.prepare('SELECT used FROM caps').get().used,1);assert.equal(g.db.prepare('SELECT attempts FROM requests').get().attempts,1);
 }finally{g.close();}
});

test('each local channel keeps its configured model retention',async()=>{
 const {g}=setup();const retention=[];g.channels['10'].ollamaKeepAlive=0;g.channels['11']={...g.channels['10'],ollamaKeepAlive:'2m'};
 g.fetcher=async(u,o)=>{retention.push(JSON.parse(o.body).keep_alive);return new Response(JSON.stringify({done:true,message:{content:'Hola'},prompt_eval_count:10,eval_count:2}));};
 try{await g.execute({tenants:[1]},request);await g.execute({tenants:[1]},{...request,channel:11});assert.deepEqual(retention,[0,'2m']);}finally{g.close();}
});
