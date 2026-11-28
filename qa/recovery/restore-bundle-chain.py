"""Recover solely from private backup bundles into NEW private directories. No live Git objects."""
from pathlib import Path
import argparse,datetime,hashlib,json,subprocess
BASE=Path(r'C:\Users\luis castillo\MultiFactura-private-backups')
def sha(p):
 h=hashlib.sha256()
 with p.open('rb') as f:
  for b in iter(lambda:f.read(1024*1024),b''):h.update(b)
 return h.hexdigest()
def main():
 a=argparse.ArgumentParser();a.add_argument('--latest',required=True);a.add_argument('--commit',required=True);a.add_argument('--resume');v=a.parse_args()
 latest=Path(v.latest).resolve();assert latest.parent.parent==BASE.resolve() and latest.name=='v7.bundle'
 assert len(v.commit)==40 and all(c in '0123456789abcdef' for c in v.commit)
 chain=[('native-v3-20261120-final/native-code.bundle','refs/heads/feature/multifactura-native-aireception-odontologia-v3'),('native-v3-20261120-final/native-final-docs.bundle','refs/heads/feature/multifactura-native-aireception-odontologia-v3'),('native-v4-checkpoint-20261120-184621/v4-changes.bundle','HEAD'),('native-v4-checkpoint-20261120-184621/v4-final-increment.bundle','HEAD'),('native-v5-before-v6-20261127-225829/v5.bundle','HEAD'),('native-v6-20261128-003440/v6.bundle','HEAD'),('native-v7-20261128-021835/v7.bundle','HEAD'),('native-v7-1-20261128-033455/v71-final-241e4ce8.bundle','HEAD'),('native-v7-2-20261128-043413/v7.bundle','HEAD'),(str(latest),'HEAD')]
 assert all((BASE/name).is_file() for name,_ in chain)
 target=Path(v.resume).resolve() if v.resume else BASE/('finish-git-restore-'+datetime.datetime.now().strftime('%Y%m%d-%H%M%S'))
 assert target.parent==BASE.resolve() and target.name.startswith('finish-git-restore-')
 if not v.resume:target.mkdir(exist_ok=False)
 user=subprocess.check_output(['whoami'],text=True).strip();subprocess.run(['icacls',str(target),'/inheritance:r','/grant:r',user+':(OI)(CI)F','*S-1-5-18:(OI)(CI)F','*S-1-5-32-544:(OI)(CI)F'],capture_output=True,check=True)
 repo=target/'recovered.git'
 if not v.resume:subprocess.run(['git','init','--bare',str(repo)],capture_output=True,check=True)
 def git(*args):return subprocess.check_output(['git','--git-dir='+str(repo),*args],stderr=subprocess.STDOUT,text=True).strip()
 report=json.loads((target/'RECOVERY.json').read_text()) if v.resume else {'source':'private bundles only; no live repository or alternates','stages':[],'expected_commit':v.commit}
 assert report['expected_commit']==v.commit
 for i,(name,ref) in enumerate(chain):
  bundle=BASE/name
  if i<len(report['stages']):
   prior=report['stages'][i];assert prior['sha256']==sha(bundle) and prior['ref']==git('rev-parse','refs/recovery/stage'+str(i));continue
  git('bundle','verify',str(bundle));git('fetch','--no-tags',str(bundle),ref+':refs/recovery/stage'+str(i));report['stages'].append({'bundle':str(bundle),'sha256':sha(bundle),'ref':git('rev-parse','refs/recovery/stage'+str(i))});(target/'RECOVERY.json').write_text(json.dumps(report,indent=2));print('Recovered bundle',i+1,flush=True)
 actual=git('rev-parse','refs/recovery/stage9');assert actual==v.commit
 git('fsck','--full');assert not (repo/'objects/info/alternates').exists()
 checkout=target/'code';checkout.mkdir(exist_ok=False);assert not any(checkout.iterdir())
 git('--work-tree='+str(checkout),'checkout',actual,'--','.')
 names=git('ls-tree','-r','--name-only',actual).splitlines();assert all((checkout/name).is_file() or (checkout/name).is_symlink() for name in names)
 report.update(recovered_commit=actual,files=len(names),fsck_passed=True,checkout_verified=True,no_alternates=True);(target/'RECOVERY.json').write_text(json.dumps(report,indent=2));print(json.dumps({'target':str(target),'commit':actual,'files':len(names),'fsck_passed':True,'checkout_verified':True}))
if __name__=='__main__':main()
