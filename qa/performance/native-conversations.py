"""Opt-in queued native conversations. Real Ollama/MySQL/Laravel worker, simulated delivery.
One worker multiplexes up to three clients; this is not parallel GPU inference or production capacity.
No automatic replay of an interrupted benchmark. Private checkpoints retain exact event identities.
"""
from pathlib import Path
import argparse,concurrent.futures,datetime,json,math,os,re,subprocess,sys,time,uuid
from resources import sample
ROOT=Path(__file__).resolve().parents[2]
PHP=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe'

def main():
 p=argparse.ArgumentParser();p.add_argument('--clients',default='1,2,3');a=p.parse_args()
 levels=[int(x) for x in a.clients.split(',')];assert levels and len(set(levels))==len(levels) and all(x in [1,2,3] for x in levels)
 config=json.loads((ROOT/'.native-runtime/settings.json').read_text());assert config['purpose']=='multifactura-finish-local' and Path(config['root']).resolve()==ROOT
 gateway=json.loads((ROOT/'.native-runtime/ollama-gateway.json').read_text());assert gateway['port']==8901 and gateway['live'] is False
 assert all(c.get('ollamaKeepAlive')==0 for c in gateway['channels'].values() if c.get('ollamaEnabled')),'Use already validated low-memory local configuration'
 stamp=datetime.datetime.now().strftime('%Y%m%d-%H%M%S');report=ROOT/'audit/finish-local'/('NATIVE_QUEUE_'+stamp+'.json');private=ROOT/'.native-runtime'/('native-queue-evidence-'+stamp);private.mkdir(exist_ok=False)
 evidence={'started':datetime.datetime.now(datetime.timezone.utc).isoformat(),'real_ollama':True,'real_mysql':True,'real_laravel_database_queue':True,'webhook_transport':'signed HTTP-shaped requests through native controller, not TCP load','delivery':'simulated outbox','workers':1,'parallel_gpu_inference':False,'first_token_latency':None,'first_token_note':'Non-streaming; not measured','client_levels':levels,'levels':[],'samples':[],'slo_p95_ms':{'1':20000,'2':40000,'3':60000},'resource_policy':'cold RAM3.25GiB, disk8GiB, GPU82C, CPU90% five consecutive samples; provider warm guard2.3GiB unchanged'}
 previous=None;high_cpu=0
 def save():
  temp=report.with_suffix('.tmp');temp.write_text(json.dumps(evidence,indent=2,ensure_ascii=False),encoding='utf-8');temp.replace(report)
 def guard():
  nonlocal previous,high_cpu
  row,previous=sample(ROOT,previous)
  gpu=subprocess.check_output(['nvidia-smi','--query-gpu=memory.used,utilization.gpu,temperature.gpu','--format=csv,noheader,nounits'],text=True,timeout=5).strip();row['gpu']=gpu;evidence['samples'].append(row);save()
  if row['memory_free_mb']<3.25*1024 or row['disk_free_gb']<8:raise RuntimeError('Resource admission stop; persisted jobs preserved')
  if any(float(x.split(',')[-1])>=82 for x in gpu.splitlines()):raise RuntimeError('GPU thermal stop')
  high_cpu=high_cpu+1 if (row['cpu_percent'] or 0)>90 else 0
  if high_cpu>=5:raise RuntimeError('CPU resource stop')
 def call(host,mode,payload):
  r=subprocess.run([PHP,'qa/performance/native-queue.php',host,'1',mode],input=json.dumps(payload),text=True,encoding='utf-8',capture_output=True,cwd=ROOT,timeout=260)
  (private/(str(time.time_ns())+'-'+host+'-'+mode+'.log')).write_text(r.stdout+'\n'+r.stderr,encoding='utf-8')
  if r.returncode:raise RuntimeError('Native '+mode+' failed; inspect private log')
  return json.loads(r.stdout)
 def public_text(text):return re.sub(r'CONFIRMAR [A-F0-9]{8}','CONFIRMAR [CODIGO_REDACTADO]',text)
 try:
  for count in levels:
   guard();run='nq-'+stamp.lower()+'-'+str(count)+'-'+uuid.uuid4().hex[:6];folder=ROOT/'.native-runtime'/run;folder.mkdir(exist_ok=False)
   level={'clients':count,'run':run,'started':time.time(),'turns':[],'worker_rounds':[],'state':'running'};evidence['levels'].append(level);save();clients=[]
   try:
    for host in ['dental','tattoo','cuarta'][:count]:
     fixture=call(host,'setup',{'run':run});clients.append({'host':host,'fixture':fixture,'last':None,'code':None,'booking':None,'events':{},'observations':{}})
    for stage in range(17):
     guard();pending=[]
     for c in clients:
      f=c['fixture'];day,start=f['days'][0];second_day,second_start=f['days'][1];third_day,third_start=f['days'][2]
      texts={0:'Buenas tardes',1:'Existe un programa de puntos para clientes frecuentes',2:f"Quiero {f['service']} con {f['professional']} el {day}",3:f'Mejor el {datetime.datetime.strptime(second_day, "%Y-%m-%d").strftime("%d/%m/%Y")} sin cambiar el profesional',7:f"Quiero reprogramar cita #{c['booking']} al {third_day} a las {third_start}",9:f"Quiero cancelar cita #{c['booking']}",11:f"Quiero una nueva cita para {f['service']} con {f['professional']} el {day}",15:f"Quiero cancelar cita #{c['booking']}"}
      if stage in [4,12]:
       chosen=c['last']['reply']['slots'][0]['start'];c['selected_start']=chosen;hh,mm=map(int,chosen.split(':'));text=f'Elijo el horario {hh%12 or 12}:{mm:02d} '+('a.m.' if hh<12 else 'p.m.')+'. Prepara mi solicitud de cita'
      elif stage in [5,8,10,13,16]:text='CONFIRMAR '+c['code']
      elif stage in [6,14]:text=c['events'][stage-1]['text']
      else:text=texts[stage]
      payload={'run':run,'text':text}
      if stage in [6,14]:payload['message_id']=c['events'][stage-1]['message_id']
      pending.append({'client':c,'payload':payload,'text':text,'started':time.time()})
     # All clients enqueue before one bounded native worker starts; no other queue is drained.
     with concurrent.futures.ThreadPoolExecutor(max_workers=count) as pool:
      futures=[pool.submit(call,x['client']['host'],'send',x['payload']) for x in pending]
      for x,future in zip(pending,futures):x['event']=future.result();x['queued_at']=time.time()
     jobs=sum(x['event']['queued'] for x in pending);worker=None
     if stage in [6,14]:assert jobs==0,'Duplicate webhook enqueued another operation'
     else:
      assert jobs==count,'Every new signed event must have one durable job'
      if count==2 and stage==2:
       level['offline_pause']={'seconds':2,'queued_messages':jobs,'worker_not_started':True};save();time.sleep(2)
      worker=call('dental','worker',{'run':run,'count':jobs});assert worker['pending']==0 and worker['context_restored'];level['worker_rounds'].append(worker)
     for x in pending:
      c=x['client'];observed=call(c['host'],'inspect',{'run':run,'message_id':x['event']['message_id']});r=observed['reply'];latency=(time.time()-x['started'])*1000
      if stage in [2,3,11]:assert r.get('slots'),'Real availability required'
      if stage in [4,7,9,12,15]:
       m=re.search(r'CONFIRMAR ([A-F0-9]{8})',r['reply']);assert m,'Explicit confirmation required';c['code']=m.group(1)
       if stage in [4,12]:assert c['fixture']['service'] in r['reply'] and c['fixture']['professional'] in r['reply'],'Wrong tenant catalogue in proposal'
      if stage in [5,8,13]:
       b=observed['physical_booking'];assert b and b['status']=='confirmed';c['booking']=b['id']
       expected_day=c['fixture']['days'][1 if stage==5 else (2 if stage==8 else 0)][0];assert b['day']==expected_day;assert b['start']==(c['fixture']['days'][2][1] if stage==8 else c['selected_start'])
      if stage in [10,16]:assert observed['physical_booking']['status']=='cancelled'
      if stage in [6,14]:
       old=c['observations'][stage-1];assert observed['turn_id']==old['turn_id'] and r['outbox_id']==old['reply']['outbox_id'] and observed['booking_count']==old['booking_count'] and observed['usage_rows']==old['usage_rows']
      if observed['inference_metrics']:assert observed['usage_rows']==1
      timing=next((t for t in (worker or {}).get('duration_ms',[]) if t['job_id']==x['event']['job_id']),None)
      level['turns'].append({'host':c['host'],'stage':stage,'user':public_text(x['text']),'reply':public_text(r['reply']),'latency_ms':latency,'queue_wait_ms':max(0,timing['started_epoch_ms']-x['queued_at']*1000) if timing else 0,'provider_metrics':observed['inference_metrics'],'usage':observed['usage'],'physical_booking':observed['physical_booking'],'outbox':observed['outbox'],'duplicate':stage in [6,14],'passed':True})
      c['events'][stage]={**x['event'],'text':x['text']};c['observations'][stage]=observed;c['last']=observed
     (folder/'runner-checkpoint.private.json').write_text(json.dumps({'run':run,'stage_completed':stage,'clients':clients}),encoding='utf-8');save();print('clients',count,'stage',stage,'passed',flush=True)
    lat=sorted(t['latency_ms'] for t in level['turns'] if not t['duplicate'])
    level.update(state='passed',finished=time.time(),p50_ms=lat[math.ceil(.5*len(lat))-1],p95_ms=lat[math.ceil(.95*len(lat))-1],p99_ms=lat[math.ceil(.99*len(lat))-1]);level['slo_passed']=level['p95_ms']<=evidence['slo_p95_ms'][str(count)];save()
   finally:
    for c in clients:
     try:call(c['host'],'restore',{'run':run})
     except Exception as e:level.setdefault('restore_errors',[]).append(str(e));save()
  evidence['completed']=True;evidence['accepted']=all(x.get('state')=='passed' and x.get('slo_passed') and not x.get('restore_errors') for x in evidence['levels']);save();print(json.dumps({'report':str(report.relative_to(ROOT)),'accepted':evidence['accepted']}));return 0 if evidence['accepted'] else 1
 except Exception as e:
  evidence.update(completed=False,accepted=False,error=str(e));save();print('BLOCKED/FAILED',str(e),flush=True);return 1
if __name__=='__main__':sys.exit(main())
