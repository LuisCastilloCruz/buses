"""Create local-only test authorization with fresh private keys; never modify an existing config."""
from pathlib import Path
import json,secrets,base64,time
root=Path(__file__).resolve().parents[1];r=root/'.native-runtime';base=root.parent/'finish-local/.native-runtime'
settings=json.loads((r/'settings.json').read_text(encoding='utf8'))
assert settings['purpose']=='multifactura-ui-modern' and settings['root']==root.as_posix()
assert not (r/'ollama-gateway.json').exists() and not (r/'ollama-authorization.json').exists(),'Preserve existing configuration'
c=json.loads((base/'ollama-gateway.json').read_text(encoding='utf8'));assert c['live'] is False
assert all(set(v)<=set(['tenant','ollamaEnabled','ollamaModel','monthlyCapUnits','maxRequestUnits','ollamaKeepAlive']) for v in c['channels'].values()),'Unexpected provider configuration'
c.update(root=root.as_posix(),port=8911,database=(r/'ollama-gateway.sqlite').as_posix(),encryptionKey=base64.b64encode(secrets.token_bytes(32)).decode())
for value in c['keys'].values():value['secret']=secrets.token_hex(32)
for value in c['channels'].values():value['ollamaKeepAlive']=0
(r/'ollama-gateway.json').write_text(json.dumps(c),encoding='utf8')
a=json.loads((base/'ollama-authorization.json').read_text(encoding='utf8'));a.update(root=root.as_posix(),expires_at=int(time.time())+86400);a['gateway'].update(port=8911,secret=c['keys']['nativeV7']['secret']);(r/'ollama-authorization.json').write_text(json.dumps(a),encoding='utf8')
print('Private UI gateway configured with new keys. No external providers activated.')
