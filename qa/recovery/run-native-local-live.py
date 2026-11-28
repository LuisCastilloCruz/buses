from pathlib import Path
import os,subprocess,sys,json
root=Path(__file__).resolve().parents[2]
s=json.loads((root/'.native-runtime/settings.json').read_text());assert s['purpose']=='multifactura-finish-local' and Path(s['root']).resolve()==root
php=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe';node=r'C:\Program Files\nodejs\node.exe'
r=subprocess.run([php,'qa/recovery/native-local-live.php','dental','1'],cwd=root,env=dict(os.environ,AR_LIVE_OLLAMA_TEST='1'),timeout=180)
if r.returncode:sys.exit(r.returncode)
sys.exit(subprocess.run([node,'qa/recovery/verify-native-local-ledger.mjs'],cwd=root,timeout=30).returncode)
