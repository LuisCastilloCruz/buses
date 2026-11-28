"""Public Packagist inventory, official Composer Semver filtering. No dependency mutations."""
from pathlib import Path
import json,urllib.request,urllib.parse,subprocess,datetime,hashlib,collections
root=Path(__file__).resolve().parents[1];lock=json.loads((root/'composer.lock').read_text());packages=lock['packages']+lock.get('packages-dev',[]);names=sorted({x['name'] for x in packages});combined={}
for i in range(0,len(names),20):
 url='https://packagist.org/api/security-advisories/?'+urllib.parse.urlencode([('packages[]',name) for name in names[i:i+20]])
 with urllib.request.urlopen(url,timeout=30) as response:data=json.load(response)
 if not isinstance(data.get('advisories'),dict):raise RuntimeError('Invalid advisory response')
 combined.update(data['advisories'])
raw={'queried_at':datetime.datetime.now(datetime.timezone.utc).isoformat(),'advisories':combined};(root/'.native-runtime/current-advisories.json').write_text(json.dumps(raw),encoding='utf-8')
r=subprocess.run([r'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe','native-lab/finish-advisory-filter.php'],cwd=root,capture_output=True,check=True);findings=json.loads(r.stdout)
report={'queried_at':raw['queried_at'],'source':'https://packagist.org/api/security-advisories/','method':'Official Composer Semver against exact composer.lock versions; package ranges, not exploitability certification','composer_lock_sha256':hashlib.sha256((root/'composer.lock').read_bytes()).hexdigest(),'packages_queried':len(names),'advisories':len(findings),'affected_packages':len({x['package'] for x in findings}),'severity':dict(collections.Counter(x['severity'] for x in findings)),'abandoned_status':'not refreshed by this endpoint; prior count must remain labelled historical','findings':findings}
(root/'audit/finish-local/SECURITY_CURRENT.json').write_text(json.dumps(report,ensure_ascii=False,indent=2),encoding='utf-8');print(json.dumps({k:v for k,v in report.items() if k!='findings'}))
