"""Run the unchanged original quotation HTML through a bounded isolated renderer."""
from pathlib import Path
import subprocess,json,re,zlib,hashlib,argparse
ROOT=Path(__file__).resolve().parents[2];runtime=ROOT/'.native-runtime/pdf-modern'
php74=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe'
php83=r'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
parser=argparse.ArgumentParser();parser.add_argument('--php');args=parser.parse_args()
html=(ROOT/'compatibility/pdf-modern/fixtures/original-quotation-fictional.html').read_text(encoding='utf-8');rows=[]
def run(php,payload):return subprocess.run([php,'-d','memory_limit=128M','-d','allow_url_fopen=0','-d','disable_functions=curl_exec,curl_multi_exec,fsockopen,pfsockopen,stream_socket_client,mail','compatibility/pdf-modern/render.php'],input=json.dumps(payload).encode(),cwd=ROOT,capture_output=True,timeout=20)
versions=[(args.php,'ci-runtime')] if args.php else [(php74,'7.4'),(php83,'8.3')]
for php,version in versions:
 r=run(php,{'html':html,'paper':'a4'});assert r.returncode==0 and r.stdout.startswith(b'%PDF-'),(version,'Render failed')
 text=b''
 for m in re.finditer(rb'stream\r?\n(.*?)\r?\nendstream',r.stdout,re.S):
  try:text+=zlib.decompress(m.group(1))
  except zlib.error:text+=m.group(1)
 assert all(x in text for x in [b'Empresa FICTICIA SIN VALIDEZ FISCAL',b'Servicio FICTICIO no fiscal',b'47.00'])
 (runtime/('isolated-'+version+'.pdf')).write_bytes(r.stdout);rows.append({'php':version,'original_template_rendered':True,'verified_pdf_facts':3,'sha256':hashlib.sha256(r.stdout).hexdigest()})
for label,payload in [('unsupported-paper',{'html':html,'paper':'arbitrary'}),('forbidden-option',{'html':html,'enable_remote':True}),('oversized-input',{'html':'x'*2097153}),('invalid-html-type',{'html':{'file':'private'}})]:
 r=run(args.php or php83,payload);assert r.returncode!=0 and not r.stdout.startswith(b'%PDF-'),label;rows.append({'case':label,'rejected':True})
report={'isolated_renderer':True,'global_vendor_changed':False,'production_pdf_switched':False,'cases':rows};(ROOT/'audit/finish-local/PDF_ISOLATED_RUNTIME.json').write_text(json.dumps(report,indent=2));print('PASS',len(rows),'isolated PDF runtime and contract checks')
