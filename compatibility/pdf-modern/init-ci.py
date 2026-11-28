from pathlib import Path
import os,json
assert os.environ.get('GITHUB_ACTIONS')=='true','Only explicit ephemeral GitHub Actions fixture'
root=Path(__file__).resolve().parents[2];runtime=root/'.native-runtime';runtime.mkdir(exist_ok=True)
with (runtime/'settings.json').open('x') as f:json.dump({'purpose':'multifactura-finish-local','root':str(root)},f)
(runtime/'pdf-modern').mkdir(exist_ok=True);(root/'audit/finish-local').mkdir(parents=True,exist_ok=True)
