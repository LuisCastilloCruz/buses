"""Seal safety checks on disposable files, never on live evaluation evidence."""
import contextlib,hashlib,importlib.util,io,json,sys,tempfile,unittest
from pathlib import Path
spec=importlib.util.spec_from_file_location('seal_finish',Path(__file__).with_name('seal-finish.py'));seal=importlib.util.module_from_spec(spec);spec.loader.exec_module(seal)
class SealSafety(unittest.TestCase):
 def setUp(self):
  self.tmp=tempfile.TemporaryDirectory();self.old=seal.ROOT;seal.ROOT=Path(self.tmp.name);folder=seal.ROOT/'audit/finish-local';folder.mkdir(parents=True);self.source=seal.ROOT/'effective.php';self.source.write_text('original',encoding='utf-8');self.file=folder/'FROZEN_500_TEST.json';self.file.write_text(json.dumps({'sha256':{'effective.php':seal.digest(self.source)}}),encoding='utf-8');self.argv=sys.argv
 def tearDown(self):sys.argv=self.argv;seal.ROOT=self.old;self.tmp.cleanup()
 def runSeal(self,*args):
  sys.argv=['seal','--name','TEST',*args]
  with contextlib.redirect_stdout(io.StringIO()):seal.main()
 def test_unchanged(self):self.runSeal()
 def test_changed_source_rejected(self):
  self.source.write_text('modified',encoding='utf-8')
  with self.assertRaises(RuntimeError):self.runSeal()
 def test_missing_source_rejected(self):
  self.source.unlink()
  with self.assertRaises(RuntimeError):self.runSeal()
 def test_existing_seal_never_overwritten(self):
  before=self.file.read_bytes()
  with self.assertRaises(AssertionError):self.runSeal('--create')
  self.assertEqual(before,self.file.read_bytes())
if __name__=='__main__':unittest.main()
