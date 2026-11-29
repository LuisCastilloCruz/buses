<?php
require __DIR__.'/../../native-lab/LocalChannelConfiguration.php';
$n=0;function checkPolicy($ok){global $n;$n++;if(!$ok)throw new RuntimeException('Local policy regression');}
$existing=['tenant'=>4,'ollamaEnabled'=>false,'ollamaModel'=>'qwen3:4b','ollamaKeepAlive'=>'2m','monthlyCapUnits'=>700,'maxRequestUnits'=>2,'private_marker'=>'fixture-only'];
checkPolicy(NativeLocalChannelConfiguration::merge($existing,4)===$existing);
checkPolicy(NativeLocalChannelConfiguration::merge([],4)['ollamaKeepAlive']===0);
checkPolicy(NativeLocalChannelConfiguration::merge(['tenant'=>4,'ollamaKeepAlive'=>0],4)['ollamaKeepAlive']===0);
foreach([['tenant'=>9],['ollamaKeepAlive'=>99],['monthlyCapUnits'=>-1]] as $bad){try{NativeLocalChannelConfiguration::merge($bad,4);throw new LogicException('Invalid policy accepted');}catch(RuntimeException $e){checkPolicy(true);}}
echo 'PASS '.$n.' preserved local channel policy assertions'.PHP_EOL;
