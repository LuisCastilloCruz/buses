import test from 'node:test';import assert from 'node:assert/strict';import https from 'node:https';import fs from 'node:fs';import path from 'node:path';import os from 'node:os';import {execFileSync,execFile} from 'node:child_process';import {promisify} from 'node:util';import {randomBytes} from 'node:crypto';import {Gateway} from '../../gateway/core.mjs';import {createGatewayServer} from '../../gateway/server.mjs';import {PrivateGatewayClient,OutboundInferenceWorker} from '../../gateway/private-worker.mjs';
test('actual private worker CLI executes Ollama through localhost TLS and resumes after disconnect',{skip:process.env.AR_LIVE_OLLAMA_TEST!=='1'},async()=>{
 const root=process.cwd(),settings=JSON.parse(fs.readFileSync('.native-runtime/settings.json'));assert.equal(settings.purpose,'multifactura-finish-local');assert.equal(path.resolve(settings.root),root);const base=path.resolve('.native-runtime'),dir=fs.mkdtempSync(path.join(base,'ar-private-tls-'));let server,vault,gateway;const key=randomBytes(32),secret=randomBytes(32).toString('hex');
 const php=process.env.AR_TEST_PHP||(process.platform==='win32'?'C:/laragon/bin/php/php-7.4.33-Win32-vc15-x64/php.exe':'php');
 try{
  fs.writeFileSync(path.join(dir,'openssl.cnf'),'[req]\ndistinguished_name=dn\nx509_extensions=v3\n[dn]\n[v3]\nsubjectAltName=DNS:localhost,IP:127.0.0.1\nbasicConstraints=critical,CA:TRUE\n');
  execFileSync(php,['-r',`$d=$argv[1];$o=['config'=>$d.'/openssl.cnf','private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA,'digest_alg'=>'sha256'];$k=openssl_pkey_new($o);$r=openssl_csr_new(['commonName'=>'localhost'],$k,$o);$c=openssl_csr_sign($r,null,$k,1,$o);if(!$c)exit(2);openssl_pkey_export_to_file($k,$d.'/key.pem',null,$o);openssl_x509_export_to_file($c,$d.'/cert.pem');`,dir],{stdio:'pipe',windowsHide:true});
  const cert=fs.readFileSync(path.join(dir,'cert.pem')),privateKey=fs.readFileSync(path.join(dir,'key.pem'));
  const config={database:path.join(dir,'server.sqlite'),encryptionKey:key,live:false,keys:{hp:{secret,tenants:[1],capabilities:['inference_submit','inference_worker']}},channels:{10:{tenant:1,ollamaEnabled:true}}};gateway=new Gateway(config);
  const plain=createGatewayServer(gateway,config),handler=plain.listeners('request')[0];
  async function listen(port=0){server=https.createServer({key:privateKey,cert},handler);await new Promise((r,j)=>{server.once('error',j);server.listen(port,'127.0.0.1',r);});return server.address().port;}
  const port=await listen();
  const fetcher=ca=>(url,opts)=>new Promise((resolve,reject)=>{const q=https.request(url,{method:opts.method,headers:opts.headers,ca,signal:opts.signal},r=>{let parts=[];r.on('data',x=>parts.push(x));r.on('end',()=>resolve(new Response(Buffer.concat(parts),{status:r.statusCode,headers:r.headers})));});q.on('error',reject);q.end(opts.body);});
  const args={origin:`https://127.0.0.1:${port}`,client:'hp',secret,tenant:1,channel:10};const remote=new PrivateGatewayClient({...args,fetcher:fetcher(cert)});
  await assert.rejects(new PrivateGatewayClient({...args,fetcher:fetcher(undefined)}).call('job_pull'));
  await assert.rejects(new PrivateGatewayClient({...args,tenant:2,fetcher:fetcher(cert)}).call('job_pull'));
  const payload={model:'qwen3:1.7b',messages:[{role:'user',content:'Hola, quiero saludar al negocio ficticio'}],tools:[{type:'function',name:'greeting',description:'Saludar sin operaciones',strict:true,parameters:{type:'object',properties:{},required:[],additionalProperties:false}}],context:4096,temperature:0,max_output_tokens:128};
  const submitted=await remote.call('job_enqueue',payload,'private-real-job-001');
  const file=path.join(dir,'worker.json');fs.writeFileSync(file,JSON.stringify({...args,purpose:'multifactura-v7-private-worker',authorized:true,database:path.join(dir,'worker.sqlite'),encryptionKey:key.toString('base64'),model:'qwen3:1.7b',context:4096,keepAlive:0}));
  const run=()=>promisify(execFile)(process.execPath,['gateway/run-private-worker.mjs'],{cwd:root,env:{...process.env,AR_PRIVATE_WORKER_CONFIG:file,NODE_EXTRA_CA_CERTS:path.join(dir,'cert.pem')},windowsHide:true,timeout:90000,maxBuffer:65536});
  const first=await run();assert.equal(JSON.parse(first.stdout).state,'completed');
  await new Promise(r=>server.close(r));await assert.rejects(run());await listen(port);
  const resumed=await run();assert.equal(JSON.parse(resumed.stdout).state,'acknowledged');
  const result=await remote.call('job_result',{id:submitted.id});assert.equal(result.state,'completed');assert.equal(result.result.proposals[0].name,'greeting');assert.ok(result.result.usage.output_tokens>0);
  const report={real_ollama:true,actual_worker_cli:true,tls_verified:true,untrusted_certificate_rejected:true,foreign_tenant_rejected:true,disconnection_simulated:true,resumed_state:'acknowledged',booking_confirmed:result.booking_confirmed,usage:result.result.usage,metrics:result.result.metrics,external_vps:false};
  fs.writeFileSync(path.join(root,'audit/finish-local/PRIVATE_WORKER_REAL.json'),JSON.stringify(report,null,2));console.log('PASS actual private worker with real Ollama, 4096 context and persisted acknowledgement recovery');

 }finally{if(server?.listening)await new Promise(r=>server.close(r));vault?.close();gateway?.close();const resolved=path.resolve(dir);assert.ok(resolved.startsWith(base+path.sep)&&path.basename(resolved).startsWith('ar-private-tls-'));console.log('Private fixture retained for recovery evidence: '+path.basename(resolved));}
});
