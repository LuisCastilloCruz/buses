from pathlib import Path
import argparse,hashlib,json,os,secrets,shutil,socket,subprocess,time
ROOT=Path(__file__).resolve().parents[1];BASE=ROOT.parent/'finish-local';R=ROOT/'.native-runtime';H=ROOT/'.ui-harness';MYSQL=Path(r'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin');PHP=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe'
assert ROOT.name=='ui-modern' and not R.exists(),'Preserve existing UI runtime; inspect before resuming'
for port in [13339,8893,8911]:
 with socket.socket() as s:assert s.connect_ex(('127.0.0.1',port))!=0,'Port already occupied'
parser=argparse.ArgumentParser();parser.add_argument('--backup',type=Path,required=True);parser.add_argument('--sha256',required=True);args=parser.parse_args()
backup=args.backup.resolve();dump=backup/'fictional-v7.sql';assert hashlib.sha256(dump.read_bytes()).hexdigest()==args.sha256,'Backup integrity mismatch'

R.mkdir();H.mkdir();
for folder in ['mysql-data','cache','storage/framework/cache/data','storage/framework/sessions','storage/framework/views','storage/logs']:(R/folder).mkdir(parents=True,exist_ok=True)
user=subprocess.check_output(['whoami'],text=True).strip();subprocess.run(['icacls',str(R),'/inheritance:r','/grant:r',user+':(OI)(CI)F','*S-1-5-18:(OI)(CI)F','*S-1-5-32-544:(OI)(CI)F'],capture_output=True,check=True)
if not (ROOT/'vendor').exists():subprocess.run(['powershell','-NoProfile','-Command',"New-Item -ItemType Junction -Path '"+str(ROOT/'vendor')+"' -Target '"+str(BASE/'vendor')+"' | Out-Null"],check=True)
for name in ['bootstrap.php','router.php','LocalHttpBoundary.php','ReservedDatabase.php','schema-bootstrap.php','test-bootstrap.php','v71-e2e-real.php']:
 s=(ROOT/'native-lab'/name).read_text(encoding='utf-8');s=s.replace("require $root . '/vendor/autoload.php';",(ROOT/'ui-lab/autoload-local.php.txt').read_text(encoding='utf8'));s=s.replace('13329','13339').replace('8883','8893').replace('8901','8911').replace('multifactura-finish-local','multifactura-ui-modern').replace('mf_finish_session','mf_ui_session');(H/name).write_text(s,encoding='utf-8')
settings=json.loads((BASE/'.native-runtime/settings.json').read_text(encoding='utf-8'));settings.update(root=ROOT.as_posix(),purpose='multifactura-ui-modern',user='mf_ui_app',password=secrets.token_hex(24));(R/'settings.json').write_text(json.dumps(settings),encoding='utf-8')
for name in ['accounts.json','fourth-account.json','provision.json']:
 s=(BASE/'.native-runtime'/name).read_text(encoding='utf-8').replace('8883','8893');(R/name).write_text(s,encoding='utf-8')
admin=secrets.token_hex(24);(R/'admin.json').write_text(json.dumps({'user':'root','password':admin}),encoding='utf-8')
with (R/'mysql-init.log').open('wb') as log:subprocess.run([str(MYSQL/'mysqld.exe'),'--no-defaults','--initialize-insecure','--basedir='+str(MYSQL.parent),'--datadir='+str(R/'mysql-data')],stdout=log,stderr=log,check=True,creationflags=subprocess.CREATE_NO_WINDOW)
log=(R/'mysql.log').open('ab');proc=subprocess.Popen([str(MYSQL/'mysqld.exe'),'--no-defaults','--basedir='+str(MYSQL.parent),'--datadir='+str(R/'mysql-data'),'--port=13339','--bind-address=127.0.0.1','--mysqlx=0','--max-connections=32','--innodb-buffer-pool-size=64M','--restrict-fk-on-non-standard-key=OFF','--console'],stdout=log,stderr=log,creationflags=subprocess.CREATE_NO_WINDOW);(R/'mysql.pid').write_text(str(proc.pid))
for _ in range(80):
 with socket.socket() as s:
  if s.connect_ex(('127.0.0.1',13339))==0:break
 time.sleep(.5)
else:raise RuntimeError('UI database startup failed')
with dump.open('rb') as f,(R/'restore.log').open('wb') as log:subprocess.run([str(MYSQL/'mysql.exe'),'--protocol=tcp','-h127.0.0.1','-P13339','-uroot','--default-character-set=utf8mb4'],stdin=f,stdout=log,stderr=log,check=True)
grant='''<?php
$r=dirname(__DIR__).'/.native-runtime';$s=json_decode(file_get_contents($r.'/settings.json'),true);$a=json_decode(file_get_contents($r.'/admin.json'),true);$p=new PDO('mysql:host=127.0.0.1;port=13339','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$m=$p->query('SELECT @@port p,@@datadir d')->fetch(PDO::FETCH_ASSOC);if((int)$m['p']!==13339||strtolower(str_replace('\\\\','/',$m['d']))!==strtolower($s['root'].'/.native-runtime/mysql-data/'))throw new RuntimeException('Wrong isolated UI database');
$p->exec("CREATE USER 'mf_ui_app'@'127.0.0.1' IDENTIFIED BY ".$p->quote($s['password']));foreach(['system','tattoo','dental','commerce','cuarta'] as $n)$p->exec("GRANT ALL ON `mf_finish_{$n}`.* TO 'mf_ui_app'@'127.0.0.1'");
foreach($p->query('SELECT id,uuid FROM mf_finish_system.websites') as $w){if(!in_array($w['uuid'],['mf_finish_tattoo','mf_finish_dental','mf_finish_commerce','mf_finish_cuarta'],true))continue;$pass=$w['uuid']==='mf_finish_cuarta'?json_decode(file_get_contents($r.'/provision.json'),true)['password']:md5($s['key'].'.'.$w['id']);$u=$w['uuid'];$p->exec("CREATE USER '$u'@'127.0.0.1' IDENTIFIED BY ".$p->quote($pass));$p->exec("GRANT ALL ON `$u`.* TO '$u'@'127.0.0.1'");}
$p->exec("ALTER USER 'root'@'localhost' IDENTIFIED BY ".$p->quote($a['password']));echo 'Isolated UI users prepared; no source database touched.';
'''
(H/'grant.php').write_text(grant,encoding='utf-8');subprocess.run([PHP,str(H/'grant.php')],cwd=ROOT,check=True)
with (R/'http.out.log').open('ab') as out,(R/'http.err.log').open('ab') as err:p=subprocess.Popen([PHP,'-S','127.0.0.1:8893','-t',str(ROOT/'public'),str(H/'router.php')],cwd=ROOT,stdout=out,stderr=err,creationflags=subprocess.CREATE_NO_WINDOW);(R/'http.pid').write_text(str(p.pid))
(R/'ui-checkpoint.json').write_text(json.dumps({'purpose':'ui-modern','base_commit':'f2857ee94bd3019869885fc9b499472167fc1322','database_port':13339,'http_port':8893,'schema_changes':False,'source_database_access':'none, restored verified fictional backup','status':'isolated'}),encoding='utf-8');print('UI laboratory: localhost:8893 / MySQL13339. No migrations or source writes.')
