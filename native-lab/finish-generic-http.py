from pathlib import Path
import importlib,json,subprocess,copy
m=importlib.import_module('http-smoke'); accounts=json.loads((m.root/'.native-runtime/accounts.json').read_text());c=m.Client(accounts['cuarta']);a=m.Client(accounts['system']);n=0
def check(ok,label):
 global n
 if not ok:raise AssertionError(label)
 n+=1;print('PASS',n,label,flush=True)
php=r'C:\laragon\bin\php\php-7.4.33-Win32-vc15-x64\php.exe'
fixture=json.loads(subprocess.check_output([php,'native-lab/finish-generic-fixtures.php','cuarta'],cwd=m.root,text=True))
profile={'business_name':'Peluqueria Rio FICTICIA','receptionist_name':'Lucia','activity':'Peluqueria','tone':'cordial','locale':'es-PE','hours':'Lunes a sabado de09:00 a18:00','policies':'Cambios administrativos con anticipacion.','appointment_mode':'professional'}
code,body=c.request('/aireception/agent-settings',{'enabled':False,'mode':'simulated','model':'qwen3:1.7b','max_output_tokens':512,'profile':profile});check(code==200,'new business profile configured through native HTTP')
code,body=c.request('/aireception/api/bootstrap');check(code==200,'new business catalogue available');cat=json.loads(body)
svc=next((x for x in cat['services'] if x['name']=='Corte personalizado ficticio'),None)
if not svc:
 code,body=c.request('/aireception/api/configure/service',{'item_id':fixture['item_id'],'name':'Corte personalizado ficticio','active':True,'duration_minutes':35,'buffer_minutes':10});check(code==200,'service configured from original commercial item');svc=json.loads(body)
policy={'weekdays':{str(i):[{'start':'09:00','end':'13:00'},{'start':'14:00','end':'18:00'}] for i in range(1,7)},'exceptions':{},'min_notice_minutes':0,'slot_minutes':15,'max_days_ahead':90}
for name in ['Elena Profesional','Marco Profesional']:
 if not any(x['name']==name for x in cat['professionals']):
  code,body=c.request('/aireception/api/configure/professional',{'name':name,'active':True,'service_ids':[svc['id']],'policy':policy});check(code==200,'generic professional configured through native HTTP')
code,body=a.request('/clients/tables');apps=json.loads(body)['apps'];odonto=next(x['id'] for x in apps if x['description']=='Odontologia')
code,body=a.request('/clients/record/4');check(code==200,'new company managed by same superadmin');payload=json.loads(body)['data'];payload.update(socket=False,temp_path=None,production=False,port=None);payload['apps']=[x for x in payload['apps'] if x!=odonto]
code,body=a.request('/clients/update',payload);check(code==200 and json.loads(body).get('success') is True,'specialized dental module disabled on generic company')
c=m.Client(accounts['cuarta']);check(c.request('/odontologia')[0]==403,'generic company cannot access dental module');check(c.request('/aireception/api/bootstrap')[0]==200,'generic company retains shared agenda');check(c.request('/documents')[0]==200 and c.request('/pos')[0]==200,'original commercial modules preserved')
print('RESULT',n,'generic native HTTP checks')
