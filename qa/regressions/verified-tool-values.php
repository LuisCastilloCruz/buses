<?php
foreach(['ReceptionAct','DialogueState','ReceptionTools'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
use Modules\AiReception\Native\ReceptionTools;
use Modules\AiReception\Native\DialogueState;
$t=new ReceptionTools();$s=['service_id'=>7,'professional_id'=>9,'day'=>'2027-12-01','start'=>'10:00'];$state=['intent'=>'book','selection'=>$s,'offered'=>['10:00'],'explicit_fields'=>['start']];$n=0;
foreach($t->availableDefinitions($s,'Elijo las 10:00',$state) as $tool){if($tool['name']!=='prepare_booking')throw new RuntimeException('Unexpected operation');foreach($s as $k=>$v){if($tool['parameters']['properties'][$k]['enum']!==[$v])throw new RuntimeException('Unbounded verified argument');$n++;}}
if(DialogueState::permitted($state,'prepare_booking',array_replace($s,['professional_id'=>8])))throw new RuntimeException('Stale identity allowed');$n++;
foreach($t->availableDefinitions($s,'Recapitula mi seleccion',$state) as $tool){if($tool['name']!=='request_summary')throw new RuntimeException('Summary exposes transaction tool');$n++;}
foreach(['Si cambio la fecha, cual es el plazo de anticipacion','Cuanto tiempo tengo para cambiar mi cita'] as $q){if(Modules\AiReception\Native\ReceptionAct::kind($q)!=='knowledge')throw new RuntimeException('Notice question mutates workflow');$n++;}
echo 'PASS '.$n.' verified argument and topic constraints'.PHP_EOL;
