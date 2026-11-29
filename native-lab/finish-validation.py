"""Explicit sequential profiles; preserved logs, fingerprint and database checkpoint. No stress on startup."""
from pathlib import Path
import argparse,datetime,hashlib,json,os,subprocess,sys,msvcrt,importlib.util
ROOT=Path(__file__).resolve().parents[1];PHP=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe';NODE=r'C:\Program Files\nodejs\node.exe'
def main():
 p=argparse.ArgumentParser();p.add_argument('--profile',choices=['smoke','integration','http','browser','e2e','quality','stress','recovery','security','audio','load','soak','native-queue','full'],default='smoke');p.add_argument('--resume');a=p.parse_args()
 s=json.loads((ROOT/'.native-runtime/settings.json').read_text());assert s['purpose']=='multifactura-finish-local' and Path(s['root']).resolve()==ROOT
 stamp=a.resume or datetime.datetime.now().strftime('%Y%m%d-%H%M%S');assert all(c.isdigit() or c=='-' for c in stamp)
 out=ROOT/'.native-runtime'/('finish-validation-'+stamp);out.mkdir(exist_ok=bool(a.resume));f=out/'checkpoint.json'
 h=hashlib.sha256()
 for folder in ['app','modules','gateway','native-lab','qa','resources','routes','config','database','.github']:
  for x in sorted((ROOT/folder).rglob('*')):
   if x.is_file() and x.suffix in ['.php','.mjs','.py','.ps1','.yml','.js','.vue']:h.update(str(x.relative_to(ROOT)).encode());h.update(x.read_bytes())
 spec=importlib.util.spec_from_file_location('native_validation',ROOT/'native-lab/run-v7-validation.py');native=importlib.util.module_from_spec(spec);spec.loader.exec_module(native)
 record=json.loads(f.read_text()) if a.resume else {'profile':a.profile,'code':h.hexdigest(),'database':native.snapshot(),'stages':[]}
 if a.resume: assert record['database']==native.snapshot(),'Database changed since checkpoint; inspect interrupted state before replay'
 assert record['profile']==a.profile and record['code']==h.hexdigest(),'Code/profile changed; use a new run'
 suites={
 'smoke':[[PHP,'qa/regressions/change-tool-selection.php'],[PHP,'qa/regressions/clinical-tool-boundary.php'],[PHP,'qa/regressions/current-question.php'],[PHP,'qa/regressions/local-channel-policy.php'],[PHP,'qa/regressions/natural-time.php'],[PHP,'qa/regressions/administrative-programs.php'],[PHP,'qa/regressions/intent-generalization.php'],[PHP,'qa/regressions/availability-inquiry.php'],[PHP,'qa/regressions/open-inquiry.php'],[PHP,'qa/regressions/verified-tool-values.php'],[PHP,'qa/regressions/pending-intent.php'],[PHP,'qa/regressions/memory-question.php'],[NODE,'--test','gateway/resource-guard.test.mjs','qa/ai-reception-evaluation/resume-state.test.mjs','qa/ai-reception-evaluation/stress-limits.test.mjs','gateway/private-worker-tls.test.mjs','qa/ai-reception-evaluation/fixture-response.test.mjs','qa/ai-reception-evaluation/argument-expectations.test.mjs'],[PHP,'qa/ai-reception-evaluation/topic-regression.php'],[PHP,'qa/ai-reception-evaluation/profile-form-regression.php'],[PHP,'native-lab/finish-intent-tests.php'],[PHP,'native-lab/finish-ambiguous-change-test.php'],[PHP,'native-lab/finish-policy-question-tests.php'],['powershell','-NoProfile','-File','native-lab/run-v72-validation.ps1','-Profile','smoke']],
 'integration':[[PHP,'qa/regressions/clinical-native-mysql.php','dental'],[PHP,'qa/regressions/presentation-encoding-mysql.php','dental'],[PHP,'qa/regressions/current-question-mysql.php','dental'],[PHP,'qa/regressions/invalid-time-mysql.php','dental'],[PHP,'qa/regressions/native-local-recovery.php','dental'],[PHP,'qa/regressions/native-local-month.php','dental'],[PHP,'qa/regressions/scoped-negation-mysql.php','dental'],[PHP,'qa/regressions/knowledge-relevance-mysql.php','dental'],[PHP,'qa/regressions/informational-memory-mysql.php','dental'],[PHP,'qa/regressions/pending-intent-mysql.php','dental'],[PHP,'native-lab/finish-native-tests.php','dental'],[PHP,'native-lab/finish-ambiguous-mysql-tests.php','dental'],[sys.executable,'-X','utf8','native-lab/run-v7-validation.py','--profile','integration']],
 'http':[[sys.executable,'-X','utf8','native-lab/run-v7-validation.py','--profile','functional']],
 'browser':[[sys.executable,'-X','utf8','native-lab/run-v7-validation.py','--profile','browser'],[NODE,'native-lab/browser-v72-conversations.mjs'],[NODE,'native-lab/browser-finish-generic.mjs'],[NODE,'qa/ai-reception-evaluation/native-ui-real.mjs']],
 'e2e':[['powershell','-NoProfile','-File','native-lab/start-finish-local.ps1','-Ollama'],[PHP,'native-lab/v71-e2e-real.php','dental','1'],[PHP,'native-lab/v71-e2e-real.php','tattoo','1'],[PHP,'native-lab/v71-e2e-real.php','cuarta','1'],[sys.executable,'qa/recovery/run-native-local-live.py']],
 'quality':[[sys.executable,'qa/ai-reception-evaluation/seal-finish.py','--name','J'],[sys.executable,'-X','utf8','qa/ai-reception-evaluation/run-low-overhead.py','--manifest','INDEPENDENT_500_J','--facts','INDEPENDENT_500_J_FACTS','--attempt','quality-'+stamp],[sys.executable,'qa/ai-reception-evaluation/summarize-finish.py','quality-'+stamp,'--require-threshold']],
 'stress':[[NODE,'qa/ai-reception-evaluation/finish-conversations.mjs','--stress','--manifest=INDEPENDENT_500_D','--attempt=stress-'+stamp]],
 'native-queue':[[sys.executable,'-X','utf8','qa/performance/native-conversations.py','--clients','1,2,3']],
 'audio':[[sys.executable,'native-lab/finish-audio-validation.py']],
 'load':[[sys.executable,'qa/performance/http-load.py','--users','1,5,10','--seconds','30']],
 'soak':[[sys.executable,'qa/performance/http-load.py','--users','1','--seconds','600','--soak']],
 'security':[[PHP,'qa/ai-reception-evaluation/xml-readers-regression.php'],[PHP,'qa/ai-reception-evaluation/signature-regression.php'],[PHP,'native-lab/finish-http-boundary-tests.php'],[PHP,'native-lab/finish-legacy-storage-tests.php'],[PHP,'native-lab/finish-xml-tests.php'],[PHP,'native-lab/token-guard-tests.php'],[PHP,'native-lab/token-guard-integration.php','dental'],[PHP,'native-lab/finish-pdf-tests.php','dental']],
 'recovery':[[sys.executable,'native-lab/backup-restore-v6.py','--offline-source']]}
 suites['full']=[cmd for name in ['smoke','security','audio','integration','http','browser','e2e','quality','native-queue','load','stress','soak','recovery'] for cmd in suites[name]]
 suites[a.profile].insert(0,[sys.executable,'qa/performance/preflight.py'])
 for i,cmd in enumerate(suites[a.profile]):
  # Stateful native suites own their resume semantics. Never silently skip/replay a partial stage.
  prior=[x for x in record['stages'] if x['stage']==i]
  if prior and prior[-1]['state']=='passed':continue
  if prior:raise RuntimeError('Partial/failed stage preserved. Inspect underlying suite checkpoint before explicit retry; no blind replay')
  row={'stage':i,'command':cmd,'state':'running','started':datetime.datetime.now(datetime.timezone.utc).isoformat()};record['stages'].append(row);f.write_text(json.dumps(record,indent=2))
  with (out/('stage-'+str(i)+'.log')).open('wb') as log:r=subprocess.run(cmd,cwd=ROOT,stdout=log,stderr=log,timeout=7500 if 'qa/ai-reception-evaluation/run-low-overhead.py' in cmd else (7200 if 'qa/ai-reception-evaluation/finish-conversations.mjs' in cmd else 3600))
  row.update(state='passed' if r.returncode==0 else ('blocked' if r.returncode==2 and 'native-lab/run-v7-validation.py' in cmd else 'failed'),exit_code=r.returncode);record['database']=native.snapshot();f.write_text(json.dumps(record,indent=2));print(a.profile,i,row['state'],flush=True)
  if r.returncode and not (a.profile=='full' and row['state']=='blocked'):return r.returncode
 record['quality_approved']=False;record['note']='Execution exit codes do not certify conversational thresholds or human quality; evaluate transcripts separately';f.write_text(json.dumps(record,indent=2));return 2 if any(x['state']=='blocked' for x in record['stages']) else 0
if __name__=='__main__':
 with (ROOT/'.native-runtime/finish-validation.lock').open('a+b') as lock:
  lock.seek(0);lock.write(b'0');lock.flush();lock.seek(0);msvcrt.locking(lock.fileno(),msvcrt.LK_NBLCK,1)
  sys.exit(main())
