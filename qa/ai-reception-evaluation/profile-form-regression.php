<?php
require __DIR__.'/../../modules/AiReception/Native/ReceptionProfile.php';
use Modules\AiReception\Native\ReceptionProfile;
$p=ReceptionProfile::validate(['greeting'=>null,'faq'=>null,'policies'=>null,'appointment_mode'=>'professional']);
if($p['greeting']!==''||$p['faq']!==''||$p['policies']!=='')throw new RuntimeException('Empty form values not normalized');
$n=1;foreach([['unknown'=>null],['faq'=>[]],['tone'=>null],['appointment_mode'=>null]] as $bad){try{ReceptionProfile::validate($bad);throw new RuntimeException('Invalid profile accepted');}catch(InvalidArgumentException $e){$n++;}}
echo 'PASS '.$n.' native optional-field and strict-profile checks'.PHP_EOL;
