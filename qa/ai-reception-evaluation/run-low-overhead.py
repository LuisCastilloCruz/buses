"""Opt-in low-overhead fixture evaluation. Temporarily pause only verified finish-local MySQL.
Always resume existing services; no migrations, no other process termination, no reduced RAM guards.
Native E2E must run with MySQL online in a separate profile.
"""
from pathlib import Path
import argparse,datetime,json,os,re,subprocess,sys,time
ROOT=Path(__file__).resolve().parents[2];PHP=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe';NODE=r'C:\Program Files\nodejs\node.exe';MYSQL=r'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqladmin.exe'
sys.path.insert(0,str(ROOT/'qa/performance'))
from resources import sample

def main():
 p=argparse.ArgumentParser();p.add_argument('--attempt',required=True);p.add_argument('--manifest',required=True);p.add_argument('--facts',required=True);p.add_argument('--resume',action='store_true');p.add_argument('--low-memory',action='store_true');a=p.parse_args()
 assert re.fullmatch('[a-z0-9-]+',a.attempt) and all(re.fullmatch('[A-Z0-9_]+',v) for v in [a.manifest,a.facts])
 s=json.loads((ROOT/'.native-runtime/settings.json').read_text(encoding='utf-8'));assert s['purpose']=='multifactura-finish-local' and Path(s['root']).resolve()==ROOT
 # schema-bootstrap verifies exact port, datadir and allowlisted schema. Never trust stale PID files.
 probe=subprocess.run([PHP,'qa/performance/db-metrics.php'],cwd=ROOT,capture_output=True,text=True,encoding='utf-8',timeout=30);assert probe.returncode==0,'Native database identity probe failed'
 db=json.loads(probe.stdout);assert db['port']==13329 and db['database']=='mf_finish_system'
 now=datetime.datetime.now().strftime('%Y%m%d-%H%M%S');private=ROOT/'.native-runtime'/('quality-offline-'+now);private.mkdir(exist_ok=False);record={'attempt':a.attempt,'started':now,'native_database':db,'before_resources':sample(ROOT,None)[0],'guard_policy':'unchanged cold3.25GiB/warm2.3GiB','state':'verified'}
 checkpoint=private/'checkpoint.json'
 def save():checkpoint.write_text(json.dumps(record,indent=2),encoding='utf-8')
 save();secret=json.loads((ROOT/'.native-runtime/admin.json').read_text(encoding='utf-8'))['password'];assert re.fullmatch('[a-f0-9]+',secret)
 option=private/'mysql-private.cnf';option.write_text('[client]\nhost=127.0.0.1\nport=13329\nuser=root\npassword='+secret+'\nprotocol=tcp\n',encoding='utf-8')
 paused=False;code=1
 try:
  subprocess.run([MYSQL,'--defaults-extra-file='+str(option),'shutdown'],capture_output=True,check=True,timeout=30);paused=True;record['state']='database_paused';save();time.sleep(2);record['paused_resources']=sample(ROOT,None)[0];save()
  cmd=[NODE,'qa/ai-reception-evaluation/finish-conversations.mjs','--manifest='+a.manifest,'--facts='+a.facts,'--attempt='+a.attempt]+(['--resume'] if a.resume else [])+(['--low-memory'] if a.low_memory else [])
  proc=subprocess.Popen(cmd,cwd=ROOT);record.update(state='evaluating',evaluator_pid=proc.pid);save();
  try:code=proc.wait(timeout=7200)
  except subprocess.TimeoutExpired:
   proc.terminate();proc.wait(timeout=20);code=124;record['bounded_timeout']=True
  record['evaluation_exit_code']=code;save()
 finally:
  if paused:
   with (private/'resume.log').open('wb') as log:restored=subprocess.run(['powershell','-NoProfile','-File','native-lab/resume-v6.ps1'],cwd=ROOT,stdout=log,stderr=log,timeout=120)
   record['database_resumed']=restored.returncode==0;record['state']='resumed' if record['database_resumed'] else 'resume_failed';save()
   if not record['database_resumed']:raise RuntimeError('Owned database resume failed; inspect private checkpoint, do not migrate')
  public={k:v for k,v in record.items() if k not in ['evaluator_pid']};(ROOT/'audit/finish-local'/('LOW_OVERHEAD_'+now+'.json')).write_text(json.dumps(public,indent=2),encoding='utf-8')
 print(json.dumps({'evaluation_exit_code':code,'database_resumed':record.get('database_resumed'),'private_checkpoint':str(checkpoint.relative_to(ROOT))}));return code
if __name__=='__main__':sys.exit(main())
