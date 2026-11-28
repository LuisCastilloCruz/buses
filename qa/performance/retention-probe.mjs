// Opt-in representative warm-model probe. No booking, database write, external API or process termination.
import fs from 'node:fs';import os from 'node:os';import {execFileSync} from 'node:child_process';import {OllamaProvider,localHeadroom} from '../../gateway/ollama.mjs';
if(process.env.AR_RETENTION_PROBE!=='1')throw Error('Explicit local probe opt-in required');
const settings=JSON.parse(fs.readFileSync('.native-runtime/settings.json'));if(settings.purpose!=='multifactura-finish-local')throw Error('Wrong lab');
const out='audit/finish-local/RETENTION_PROBE.json';if(fs.existsSync(out))throw Error('Preserve prior probe');
const c=JSON.parse(fs.readFileSync('audit/finish-local/conversations-f-full-regression/dental-heldout-f-1.json'));if(!c.complete)throw Error('Completed known regression required');
const facts=JSON.parse(fs.readFileSync('audit/finish-local/INDEPENDENT_500_F_FACTS.json')).businesses.dental;
const source=JSON.parse(fs.readFileSync('audit/finish-local/INDEPENDENT_500_F.json')).cases.find(x=>x.id===c.id);
const index=12,user=source.rows[index][0],state=c.rows[index-1].state;
const b=JSON.parse(execFileSync('C:/laragon/bin/php/php-7.4.33-Win32-vc15-x64/php.exe',['native-lab/v71-evaluation-state.php'],{input:JSON.stringify({text:user,old:state,services:[{id:1,name:c.profile[2]}],professionals:source.professionals,today:'2026-11-28',booking:true}),encoding:'utf8'}));
const payload={messages:[{role:'assistant',content:JSON.stringify({business:c.profile[1],facts,state:b.state})},...c.rows.slice(index-6,index).flatMap(x=>[{role:'user',content:x.user},{role:'assistant',content:x.reply}]),{role:'user',content:user}],tools:b.tools,context:4096,max_output_tokens:256,temperature:0,seed:201};
const controller=new AbortController(),samples=[],calls=[];let stop=false;
const provider=new OllamaProvider({keepAlive:'2m',resourceGuard:localHeadroom,fetcher:(url,options)=>fetch(url,{...options,signal:AbortSignal.any([options.signal,controller.signal])})});
const timer=setInterval(()=>{const free=os.freemem();samples.push({at:new Date().toISOString(),free_mib:free/1024**2});if(free<2.3*1024**3){stop=true;controller.abort();}},250);
try{await localHeadroom('qwen3:1.7b');for(let i=0;i<3;i++){if(stop)throw Error('Resource guard');const r=await provider.propose(payload);calls.push({metrics:r.metrics,usage:r.usage,tool:r.proposals[0]?.name,gpu:execFileSync('nvidia-smi',['--query-gpu=memory.used,utilization.gpu','--format=csv,noheader,nounits'],{encoding:'utf8'}).trim(),loaded:await(await fetch('http://127.0.0.1:11434/api/ps',{signal:AbortSignal.timeout(2000)})).json()});await new Promise(r=>setTimeout(r,3000));}}
finally{clearInterval(timer);fs.writeFileSync(out,JSON.stringify({model:'qwen3:1.7b',context:4096,retention:'2m',representative_known_history:true,booking_operations:false,resource_stop:stop,calls,samples,min_free_mib:samples.length?Math.min(...samples.map(x=>x.free_mib)):null},null,2));execFileSync('ollama',['stop','qwen3:1.7b'],{stdio:'ignore'});}
console.log(JSON.stringify({calls:calls.length,min_free_mib:Math.min(...samples.map(x=>x.free_mib)),elapsed_ms:calls.map(x=>x.metrics.elapsed_ms)}));
