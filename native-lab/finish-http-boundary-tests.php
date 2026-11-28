<?php
require __DIR__.'/LocalHttpBoundary.php';$n=0;
foreach(['/docs','/docs/1.0/overview','/%64ocs/intro','/%2564ocs/intro','/_debugbar','/_ignition/execute-solution','/.env','/.git/config','/backup.sql','/private.pem'] as $path){if(!LocalHttpBoundary::blocked($path))throw new RuntimeException('Unsafe surface allowed');$n++;}
foreach(['/login','/dashboard','/documents','/pos','/aireception/calendar','/odontologia','/js/app.js','/css/style.css'] as $path){if(LocalHttpBoundary::blocked($path))throw new RuntimeException('Original application blocked');$n++;}
echo 'PASS '.$n.' local HTTP boundary checks'.PHP_EOL;
