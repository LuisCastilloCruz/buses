"""Reports measured tool correctness; never fabricates a linguistic score or database E2E."""
import argparse,json,math,statistics
from pathlib import Path
p=argparse.ArgumentParser();p.add_argument('attempt');p.add_argument('--require-threshold',action='store_true');a=p.parse_args()
assert all(x.isalnum() or x=='-' for x in a.attempt)
root=Path(__file__).resolve().parents[2]/'audit/finish-local';folder=root/('conversations-'+a.attempt)
rows=[];business={};failures=[];observed={};complete=True
for f in sorted(folder.glob('*.json')):
 d=json.loads(f.read_text(encoding='utf-8'))
 if 'rows' not in d:continue
 if d['id'] in observed or f.stem!=d['id']:raise ValueError('Duplicate or mismatched conversation evidence')
 observed[d['id']]=len(d['rows']);complete=complete and d['complete']
 name=d['profile'][0];b=business.setdefault(name,{'passed':0,'total':0,'complete_conversations':0})
 b['complete_conversations']+=int(d['complete'])
 for i,r in enumerate(d['rows']):
  rows.append(r);b['total']+=1;b['passed']+=int(r['passed'])
  if not r['passed']:failures.append({'conversation':d['id'],'turn':i,'input':r['user'],'expected':r['expected'],'proposal':r.get('proposal'),'error':r.get('error')})
for b in business.values():b['percentage']=round(100*b['passed']/b['total'],3)
metadata=folder/'RUN.json'
if metadata.exists():complete=complete and observed==json.loads(metadata.read_text(encoding='utf-8'))['identity']['cases']
passed=sum(r['passed'] for r in rows);rate=100*passed/len(rows) if rows else 0
lat=sorted(r['timing']['total_ms'] for r in rows if 'total_ms' in r.get('timing',{}))
def percentile(p):return round(lat[min(len(lat)-1,math.ceil(p*len(lat))-1)],2) if lat else None
report={'turns':len(rows),'passed':passed,'percentage':round(rate,3),'businesses':business,'complete_sample':complete,'threshold_passed':complete and len(rows)>=500 and len(business)==10 and rate>=95 and all(b['percentage']>=90 for b in business.values()),'p50_ms':percentile(.5),'p95_ms':percentile(.95),'p99_ms':percentile(.99),'failures':failures,'linguistic_review':'PENDING_HUMAN_REVIEW','scope':'Real Ollama tool selection with production PHP state/policy and synthetic fact backend. Native database E2E is a separate suite. Templated turns are correlated; rates are not population guarantees.'}
(root/('QUALITY_'+a.attempt+'.json')).write_text(json.dumps(report,ensure_ascii=False,indent=2),encoding='utf-8');print(json.dumps({k:v for k,v in report.items() if k!='failures'},ensure_ascii=False))
if a.require_threshold and not report['threshold_passed']:raise SystemExit(1)
