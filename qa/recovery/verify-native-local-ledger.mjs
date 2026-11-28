import fs from 'node:fs';import path from 'node:path';import assert from 'node:assert/strict';import {DatabaseSync} from 'node:sqlite';
const root=process.cwd(),file=path.join(root,'audit/finish-local/NATIVE_RECOVERY_REAL.json'),r=JSON.parse(fs.readFileSync(file));
assert.equal(r.real_ollama,true);assert.match(r.request_key,/^live-recovery-[a-f0-9]{16}$/);
const cfg=JSON.parse(fs.readFileSync(path.join(root,'.native-runtime/ollama-gateway.json')));const database=path.resolve(root,cfg.database);
assert.ok(database.startsWith(path.join(root,'.native-runtime')+path.sep));const db=new DatabaseSync(database,{readOnly:true});
try{const rows=db.prepare('SELECT state,attempts FROM requests WHERE scope=? AND id=?').all(r.business+':'+r.channel+':ollama',r.request_key);assert.equal(rows.length,1);assert.equal(rows[0].state,'completed');assert.equal(rows[0].attempts,1);r.gateway_ledger_verification={state:rows[0].state,attempts:rows[0].attempts,rows:1,duplicate_inference:false};fs.writeFileSync(file,JSON.stringify(r,null,2));console.log('PASS actual gateway SQLite ledger: one completed inference attempt, repeated HTTP response replayed');}finally{db.close();}
