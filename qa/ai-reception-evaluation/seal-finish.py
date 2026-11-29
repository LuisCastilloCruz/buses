"""Freeze effective local evaluation sources before inference; refuse changed hashes on verification."""
from pathlib import Path
import argparse,datetime,hashlib,json,re,subprocess
ROOT=Path(__file__).resolve().parents[2]
def digest(p):return hashlib.sha256(p.read_bytes()).hexdigest()
def main():
 p=argparse.ArgumentParser();p.add_argument('--name',required=True);p.add_argument('--create',action='store_true');a=p.parse_args()
 assert re.fullmatch('[A-Z][A-Z0-9_]*',a.name)
 out=ROOT/'audit/finish-local'/('FROZEN_500_'+a.name+'.json')
 if not a.create:
  r=json.loads(out.read_text(encoding='utf-8'));changed=[name for name,value in r['sha256'].items() if not (ROOT/name).is_file() or digest(ROOT/name)!=value]
  if changed:raise RuntimeError('Frozen evaluation changed: '+', '.join(changed))
  print(json.dumps({'seal':out.name,'verified_hashes':len(r['sha256']),'unchanged':True}));return
 assert not out.exists(),'Never overwrite an evaluation seal'
 paths=[]
 for folder in ['modules/AiReception','modules/Odontologia','gateway','qa/ai-reception-evaluation']:
  paths.extend(x for x in (ROOT/folder).rglob('*') if x.is_file() and x.suffix in ['.php','.mjs','.py','.json'] and not any(v in x.parts for v in ['node_modules','__pycache__']))
 paths.extend(ROOT/x for x in ['native-lab/v71-evaluation-state.php','native-lab/finish-validation.py'])
 paths.extend(ROOT/'audit/finish-local'/('INDEPENDENT_500_'+a.name+suffix+'.json') for suffix in ['', '_FACTS'])
 paths=sorted(set(paths));assert all(x.is_file() for x in paths)
 for x in paths:
  relative=x.relative_to(ROOT).as_posix()
  subprocess.run(['git','ls-files','--error-unmatch','--',relative],cwd=ROOT,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL,check=True)
  subprocess.run(['git','diff','--exit-code','HEAD','--',relative],cwd=ROOT,stdout=subprocess.DEVNULL,check=True)
 manifest=json.loads((ROOT/'audit/finish-local'/('INDEPENDENT_500_'+a.name+'.json')).read_text(encoding='utf-8'))
 cases=manifest['cases'];turns=sum(len(c['rows']) for c in cases);assert turns>=500
 ids={c['id'] for c in cases}
 for prior in (ROOT/'audit/finish-local').glob('conversations-*/RUN.json'):
  previous=json.loads(prior.read_text(encoding='utf-8'))
  assert not ids.intersection(previous.get('identity',{}).get('cases',{})), 'Cases already evaluated; preserve prior evidence and choose a genuinely new sample'
 r={'created_at':datetime.datetime.now(datetime.timezone.utc).isoformat(),'commit':subprocess.check_output(['git','rev-parse','HEAD'],cwd=ROOT,text=True).strip(),'created_before_independent_inference':True,'sample':{'turns':turns,'businesses':len(set(c['profile'][0] for c in cases)),'conversations':len(cases),'correlated_templates':True},'model':'qwen3:1.7b','context':4096,'temperature':0,'retention':'2m; unload between conversations','human_review':'pending','sha256':{x.relative_to(ROOT).as_posix():digest(x) for x in paths}}
 with out.open('x',encoding='utf-8') as f:json.dump(r,f,indent=2)
 print(json.dumps({'seal':out.name,'hashes':len(paths),'turns':turns}))
if __name__=='__main__':main()
