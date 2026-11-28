"""Explicit sequential profiles; preserved logs, fingerprint and database checkpoint. No stress on startup."""
from pathlib import Path
import argparse,datetime,hashlib,json,os,subprocess,sys
ROOT=Path(__file__).resolve().parents[1];PHP=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe';NODE=r'C:\Program Files\nodejs\node.exe'
def main():
 p=argparse.ArgumentParser();p.add_argument('--profile',choices=['smoke','integration','http','browser','e2e','quality','stress','recovery'],default='smoke');p.add_argument('--resume');a=p.parse_args()
 s=json.loads((ROOT/'.native-runtime/settings.json').read_text());assert s['purpose']=='multifactura-finish-local' and Path(s['root']).resolve()==ROOT
 stamp=a.resume or datetime.datetime.now().strftime('%Y%m%d-%H%M%S');assert all(c.isdigit() or c=='-' for c in stamp)
 out=ROOT/'.native-runtime'/('finish-validation-'+stamp);out.mkdir(exist_ok=bool(a.resume));f=out/'checkpoint.json'
 h=hashlib.sha256()
 for folder in ['modules/AiReception','modules/Odontologia','gateway','native-lab','qa']:
  for x in sorted((ROOT/folder).rglob('*')):
   if x.is_file() and x.suffix in ['.php','.mjs','.py','.ps1']:h.update(str(x.relative_to(ROOT)).encode());h.update(x.read_bytes())
 record=json.loads(f.read_text()) if a.resume else {'profile':a.profile,'code':h.hexdigest(),'stages':[]}
 assert record['profile']==a.profile and record['code']==h.hexdigest(),'Code/profile changed; use a new run'
 suites={
 'smoke':[[PHP,'native-lab/finish-intent-tests.php'],['powershell','-NoProfile','-File','native-lab/run-v72-validation.ps1','-Profile','smoke']],
 'integration':[[PHP,'native-lab/finish-native-tests.php','dental'],[sys.executable,'-X','utf8','native-lab/run-v7-validation.py','--profile','integration']],
 'http':[[sys.executable,'-X','utf8','native-lab/run-v7-validation.py','--profile','functional']],
 'browser':[[sys.executable,'-X','utf8','native-lab/run-v7-validation.py','--profile','browser'],[NODE,'native-lab/browser-v72-conversations.mjs']],
 'e2e':[['powershell','-NoProfile','-File','native-lab/run-v72-validation.ps1','-Profile','e2e'],['powershell','-NoProfile','-File','native-lab/finish-generic-e2e.ps1']],
 'quality':[[NODE,'qa/ai-reception-evaluation/finish-conversations.mjs','--manifest=INDEPENDENT_500_A','--attempt=quality-'+stamp]],
 'stress':[[NODE,'qa/ai-reception-evaluation/finish-conversations.mjs','--stress','--manifest=V72_REGRESSION_MANIFEST','--attempt=stress-'+stamp]],
 'recovery':[[sys.executable,'native-lab/backup-restore-v6.py','--offline-source']]}
 for i,cmd in enumerate(suites[a.profile]):
  # Stateful native suites own their resume semantics. Never silently skip/replay a partial stage.
  if a.resume and any(x['stage']==i for x in record['stages']):raise RuntimeError('Inspect persisted stage before replay; use underlying suite resume or new explicit run')
  row={'stage':i,'command':cmd,'state':'running','started':datetime.datetime.now(datetime.timezone.utc).isoformat()};record['stages'].append(row);f.write_text(json.dumps(record,indent=2))
  with (out/('stage-'+str(i)+'.log')).open('wb') as log:r=subprocess.run(cmd,cwd=ROOT,stdout=log,stderr=log,timeout=3600)
  row.update(state='passed' if r.returncode==0 else 'failed',exit_code=r.returncode);f.write_text(json.dumps(record,indent=2));print(a.profile,i,row['state'],flush=True)
  if r.returncode:return r.returncode
 record['quality_approved']=False;record['note']='Execution exit codes do not certify conversational thresholds or human quality; evaluate transcripts separately';f.write_text(json.dumps(record,indent=2));return 0
if __name__=='__main__':sys.exit(main())
