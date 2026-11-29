from pathlib import Path
import subprocess,json,time,sys
root=Path(__file__).resolve().parents[1];runtime=root/'.native-runtime';php=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe'
assert json.loads((runtime/'settings.json').read_text(encoding='utf8'))['purpose']=='multifactura-ui-modern'
s=(root/'.ui-harness/v71-e2e-real.php').read_text(encoding='utf8')
s=s.replace("function askReal($text){global $service,$transcript;",'''function askReal($text){global $service,$transcript;
 $cmd='"C:/Program Files/nodejs/node.exe" '.escapeshellarg(dirname(__DIR__).'/ui-lab/wait-headroom.mjs');passthru($cmd,$guardCode);if($guardCode!==0)throw new RuntimeException('Resource guard: no inference attempted');''')
s=s.replace("'/audit/finish-local'","'/.native-runtime/ui-e2e'")
p=root/'.ui-harness/ui-e2e.php';p.write_text(s,encoding='utf8')
failed=False
for tenant in ['dental','tattoo']:
 logfile=runtime/('ui-e2e-'+tenant+'-'+str(int(time.time()))+'.log')
 with logfile.open('wb') as f:result=subprocess.run([php,str(p),tenant,'1'],cwd=root,stdout=f,stderr=subprocess.STDOUT)
 print(tenant,'E2E exit',result.returncode,flush=True)
 if result.returncode:failed=True;print('Inspect private log; no suite marked passed.',flush=True)

sys.exit(1 if failed else 0)
