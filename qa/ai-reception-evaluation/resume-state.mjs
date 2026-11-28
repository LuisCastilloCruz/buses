import fs from 'node:fs';
import path from 'node:path';
import {createHash} from 'node:crypto';
import {isDeepStrictEqual} from 'node:util';
export function fingerprint(paths) {
 const files=[];
 function collect(p){if(fs.statSync(p).isDirectory())for(const n of fs.readdirSync(p).sort())collect(path.join(p,n));else if(/\.(php|mjs)$/.test(p))files.push(p);}
 for(const p of paths)collect(p);
 const h=createHash('sha256');for(const p of files.sort()){h.update(p.replaceAll('\\','/'));h.update(fs.readFileSync(p));}return h.digest('hex');
}
export function openRun(folder,identity,{resume=false,stress=false}={}) {
 const meta=path.join(folder,'RUN.json');
 if(resume){
  if(stress)throw Error('Stress recovery requires explicit inspection of its persistent worker; use a new attempt');
  if(!fs.existsSync(meta)||!isDeepStrictEqual(JSON.parse(fs.readFileSync(meta)).identity,identity))throw Error('Resume code, data or options changed');
  return;
 }
 if(fs.existsSync(folder)&&fs.readdirSync(folder).length)throw Error('Existing evidence preserved; explicit resume or new attempt required');
 fs.mkdirSync(folder,{recursive:true});fs.writeFileSync(meta,JSON.stringify({created:new Date().toISOString(),identity},null,2),{flag:'wx'});
}
export function restoreCase(spec,saved) {
 const fresh={...spec,index:0,state:{},history:[],results:[]};if(!saved)return fresh;
 if(saved.id!==spec.id||!isDeepStrictEqual(saved.profile,spec.profile)||!Array.isArray(saved.rows)||saved.rows.length>spec.rows.length)throw Error('Conversation identity mismatch');
 for(let i=0;i<saved.rows.length;i++){
  const r=saved.rows[i],source=spec.rows[i];
  if(r.user!==source[0]||!isDeepStrictEqual(r.expected,source[1])||!isDeepStrictEqual(r.expectations||{},source[2]||{})||typeof r.reply!=='string'||typeof r.passed!=='boolean'||!r.state||Array.isArray(r.state))throw Error('Conversation checkpoint mismatch');
 }
 if(saved.complete!==(saved.rows.length===spec.rows.length))throw Error('Conversation completeness mismatch');
 return {...fresh,index:saved.rows.length,state:structuredClone(saved.rows.at(-1)?.state||{}),history:saved.rows.flatMap(r=>[{role:'user',content:r.user},{role:'assistant',content:r.reply}]),results:structuredClone(saved.rows)};
}
