"""Read-only bounded HP sampling; no inference or process termination."""
from pathlib import Path
import argparse,json,subprocess,time,datetime
from resources import sample
ROOT=Path(__file__).resolve().parents[2]
p=argparse.ArgumentParser();p.add_argument('--seconds',type=int,default=120);p.add_argument('--label',required=True);a=p.parse_args()
assert 10<=a.seconds<=900 and all(x.isalnum() or x=='-' for x in a.label)
s=json.loads((ROOT/'.native-runtime/settings.json').read_text());assert s['purpose']=='multifactura-finish-local' and Path(s['root']).resolve()==ROOT
out=ROOT/'audit/finish-local'/('RESOURCES_'+a.label+'.json');assert not out.exists()
rows=[];prev=None;until=time.monotonic()+a.seconds
while time.monotonic()<until:
 row,prev=sample(ROOT,prev)
 try:row['gpu']=subprocess.check_output(['nvidia-smi','--query-gpu=memory.used,utilization.gpu','--format=csv,noheader,nounits'],text=True,timeout=5).strip()
 except Exception as e:row['gpu_error']=type(e).__name__
 rows.append(row);temp=out.with_suffix('.tmp');temp.write_text(json.dumps({'sampling_only':True,'interval_seconds':2,'rows':rows},indent=2));temp.replace(out);time.sleep(2)
print(json.dumps({'samples':len(rows),'min_free_mib':min(x['memory_free_mb'] for x in rows),'max_cpu_percent':max(x['cpu_percent'] or 0 for x in rows),'file':out.name}))
