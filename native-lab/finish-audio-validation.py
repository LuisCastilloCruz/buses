import hashlib,os,subprocess,sys
from pathlib import Path
root=Path(__file__).resolve().parents[1];folder=root/'.native-runtime/tools/ffmpeg-9.1'
pins={'ffmpeg':'ed8f66cb877087a96f5bbb40a2944f0e764f2ad8870d5cb647360d912e62bc07','ffprobe':'df0199f606faa88e9ad192732a7c3987acfb647663534c297772e17730611a08'}
env=dict(os.environ)
for name,digest in pins.items():
 p=folder/(name+'.exe')
 if not p.exists():print('BLOCKED: pinned local decoder absent');sys.exit(2)
 if hashlib.sha256(p.read_bytes()).hexdigest()!=digest:raise RuntimeError('Decoder binary hash mismatch')
 env['AR_TEST_'+name.upper()]=str(p)
r=subprocess.run([r'C:\Program Files\nodejs\node.exe','--test','gateway/audio-real.test.mjs','gateway/audio.test.mjs','gateway/private-worker.test.mjs','gateway/v71-recovery.test.mjs'],cwd=root,env=env,timeout=120)
sys.exit(r.returncode)
