from pathlib import Path
import subprocess,re,json
root=Path.cwd();tracked=subprocess.check_output(['git','diff','f2857ee94bd3019869885fc9b499472167fc1322','--name-only']).decode().splitlines();extra=[]
for folder in ['modules/AiReception/Resources/views/modern','ui-lab','audit/aireception-ui']:
 extra += [p.as_posix() for p in Path(folder).rglob('*') if p.is_file()]
extra += ['public/css/aireception-modern.css','public/js/aireception-modern.js','public/js/aireception-modern-agenda.js']
findings=[]
patterns=[r'AKIA[0-9A-Z]{16}',r'gh[pousr]_[A-Za-z0-9]{20,}',r'sk-(?:proj-)?[A-Za-z0-9_-]{24,}',r'-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----',r'(?i)(?:password|api_key|app_secret|access_token)\s*[:=]\s*[\"\'][A-Za-z0-9/+]{24,}[\"\']']
for name in sorted(set(tracked+extra)):
 p=Path(name)
 if p.suffix.lower() in ['.png','.jpg']:continue
 s=p.read_text(encoding='utf-8-sig')
 for i,pat in enumerate(patterns):
  if re.search(pat,s):findings.append({'file':name,'rule':i})
 if re.search(r'[A-Z]:[\\/][^\n]{0,150}private-backups',s):findings.append({'file':name,'rule':'private-backup-path'})
print('Files scanned:',len(set(tracked+extra)),'findings:',findings)
Path('.native-runtime/ui-evidence/secret-scan.json').write_text(json.dumps({'files':len(set(tracked+extra)),'findings':findings}),encoding='utf8')
assert not findings
