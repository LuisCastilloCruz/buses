<?php
require 'phar://C:/laragon/bin/composer/composer.phar/vendor/autoload.php';
$root=dirname(__DIR__);$lock=json_decode(file_get_contents($root.'/composer.lock'),true);$raw=json_decode(file_get_contents($root.'/.native-runtime/current-advisories.json'),true);$out=[];
foreach(array_merge($lock['packages'],$lock['packages-dev']??[]) as $p)foreach($raw['advisories'][$p['name']]??[] as $a){
 if(Composer\Semver\Semver::satisfies($p['version'],$a['affectedVersions']))$out[]=['package'=>$p['name'],'locked_version'=>$p['version'],'id'=>$a['advisoryId'],'title'=>$a['title'],'severity'=>$a['severity']??'unknown','affected'=>$a['affectedVersions'],'url'=>$a['link'],'reported'=>$a['reportedAt']];
}
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES);
