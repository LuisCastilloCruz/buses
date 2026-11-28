<?php
/** Local containment only. Does not patch the installed vulnerable packages. */
final class LocalHttpBoundary {
 public static function blocked(string $path):bool {
  for($i=0;$i<4;$i++){ $decoded=rawurldecode($path);if($decoded===$path)break;$path=$decoded; }
  $path=str_replace('\\','/',$path);
  if(strpos($path,"\0")!==false)return true;
  if(preg_match('#^/(?:docs|_debugbar|_ignition)(?:/|$)#i',$path))return true;
  if(preg_match('#(?:^|/)(?:\.env(?:\.[^/]*)?|\.git|\.native-runtime)(?:/|$)#i',$path))return true;
  return preg_match('/\.(?:pem|key|sql|sqlite|ini|log|phps|phtml)$/i',$path)===1;
 }
}
