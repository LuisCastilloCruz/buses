from pathlib import Path
import re,subprocess,json,hashlib
root=Path.cwd();out=[]
def check(v,n):
 assert v,n
 out.append({'check':n,'passed':True})
changed=subprocess.check_output(['git','diff','f2857ee94bd3019869885fc9b499472167fc1322','--name-only']).decode().splitlines();allowed=['.gitignore','modules/AiReception/Resources/views/','public/css/aireception-modern.css','public/js/aireception-modern.js','public/js/aireception-modern-agenda.js','ui-lab/','audit/aireception-ui/','.github/workflows/aireception-ui.yml']
check(all(any(x==a or x.startswith(a) for a in allowed) for x in changed),'Tracked edits restricted to AiReception views and lab ignore')
a=Path('public/js/aireception-native.js').read_text(encoding='utf8');b=Path('public/js/aireception-modern-agenda.js').read_text(encoding='utf8')
# Keep all original transaction, confirmation, form validation and network functions exact.
names=['api','resetSlots','updateServices','openBooking','loadSlots','saveBooking','detail','bubble','openConfig','parseWindows','readPolicy','saveConfig','loadCatalog']
def functions(s):return dict(re.findall(r'^(?:async )?function (\w+)(.*?)(?=^(?:async )?function |\Z)',s,re.S|re.M))
fa,fb=functions(a),functions(b)
for name in names:check(fa[name]==fb[name],'Unchanged frontend operation: '+name)
base=subprocess.check_output(['git','show','f2857ee94bd3019869885fc9b499472167fc1322:modules/AiReception/Resources/views/agenda.blade.php']).decode('utf8').split("@section('content')\n",1)[1].split('\n@endsection',1)[0]
check(base==Path('modules/AiReception/Resources/views/modern/legacy-agenda.blade.php').read_text(encoding='utf8'),'Odontologia legacy content exact preservation')
header=re.search(r'<div class="page-header">.*?</div>',base).group(0)
check(Path('modules/AiReception/Resources/views/modern/agenda.blade.php').read_text(encoding='utf8').startswith(header),'Original page header preserved outside styled content')
s=Path('public/css/aireception-modern.css').read_text(encoding='utf-8-sig');s=re.sub(r'/\*.*?\*/','',s,flags=re.S)
for selector in re.findall(r'([^{}]+)\{',s):
 if selector.strip().startswith('@'):continue
 check(all(x.strip().startswith('.ar-modern') for x in selector.split(',')),'CSS scoped: '+selector.strip()[:75])
check(not re.search(r'localStorage|sessionStorage|innerHTML|eval\(',Path('public/js/aireception-modern.js').read_text(encoding='utf8')),'Presentation helpers never store data or inject HTML')
p=Path('.native-runtime/ui-evidence/static.json');p.parent.mkdir(parents=True,exist_ok=True);p.write_text(json.dumps(out,indent=2),encoding='utf8');print(len(out),'static invariants passed')
