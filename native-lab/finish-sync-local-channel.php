<?php
require __DIR__.'/test-bootstrap.php';
require_once __DIR__.'/LocalChannelConfiguration.php';
if($host!=='cuarta')throw new RuntimeException('Fourth fixture only');
$root=str_replace('\\','/',realpath(__DIR__.'/..'));$runtime=$root.'/.native-runtime';$p=$runtime.'/ollama-gateway.json';$cfg=json_decode(file_get_contents($p),true);
if($cfg['root']!==$root||$cfg['port']!==8901||$cfg['live']!==false)throw new RuntimeException('Wrong private gateway');
$c=app('db')->connection('system')->table('aireception_channels')->where('website_id',$business)->where('enabled',true)->first();if(!$c)throw new RuntimeException('Prepare verified channel first');
if(!in_array($business,$cfg['keys']['nativeV7']['tenants'],true))$cfg['keys']['nativeV7']['tenants'][]=$business;
$cfg['channels'][(string)$c->id]=NativeLocalChannelConfiguration::merge($cfg['channels'][(string)$c->id]??[],$business);
file_put_contents($p.'.tmp',json_encode($cfg));rename($p.'.tmp',$p);echo "PASS fourth verified local gateway channel configured, external live remains false\n";

$aPath=$runtime.'/ollama-authorization.json';$a=json_decode(file_get_contents($aPath),true);
if($a['root']!==$root||$a['purpose']!=='multifactura-v7-local-ollama')throw new RuntimeException('Wrong local authorization');
$a['gateway_channels'][(string)$business]=(int)$c->id;
file_put_contents($aPath.'.tmp',json_encode($a));rename($aPath.'.tmp',$aPath);
echo "PASS fourth local application mapping persisted; activation state unchanged\n";
