import test from 'node:test';import assert from 'node:assert/strict';import https from 'node:https';import fs from 'node:fs';import path from 'node:path';import os from 'node:os';import {execFileSync} from 'node:child_process';import {randomBytes} from 'node:crypto';import {Gateway} from './core.mjs';import {createGatewayServer} from './server.mjs';import {PrivateGatewayClient,OutboundInferenceWorker} from './private-worker.mjs';
test('private worker uses actual pinned localhost TLS and recovers persisted result after disconnect',async()=>{
 const base=path.resolve(os.tmpdir()),dir=fs.mkdtempSync(path.join(base,'ar-private-tls-'));let server,vault,gateway;const key=randomBytes(32),secret=randomBytes(32).toString('hex');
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
  const submitted=await remote.call('job_enqueue',{messages:[{role:'user',content:'FICTITIOUS private context'}]},'private-job-001');
  const duplicate=await remote.call('job_enqueue',{messages:[{role:'user',content:'FICTITIOUS private context'}]},'private-job-001');assert.equal(submitted.id,duplicate.id);
  let calls=0;const local={database:path.join(dir,'worker.sqlite'),encryptionKey:key,keys:{},channels:{}};vault=new Gateway(local);let worker=new OutboundInferenceWorker({vault,remote,provider:{propose:async()=>{calls++;return {proposals:[],usage:{input_tokens:1,output_tokens:1}};}}});
  assert.equal(await worker.once(),'completed');await new Promise(r=>server.close(r));await assert.rejects(worker.once());vault.close();vault=new Gateway(local);await listen(port);
  worker=new OutboundInferenceWorker({vault,remote,provider:{propose:async()=>{throw Error('must not repeat inference');}}});assert.equal(await worker.once(),'acknowledged');
  assert.equal((await remote.call('job_result',{id:submitted.id})).state,'completed');assert.equal(calls,1);
  assert.ok(!fs.readFileSync(path.join(dir,'worker.sqlite')).includes(Buffer.from('FICTITIOUS private context')));
 }finally{if(server?.listening)await new Promise(r=>server.close(r));vault?.close();gateway?.close();const resolved=path.resolve(dir);assert.ok(resolved.startsWith(base+path.sep)&&path.basename(resolved).startsWith('ar-private-tls-'));fs.rmSync(resolved,{recursive:true,force:true});}
});
