<?php
foreach(['ReceptionAct','DialogueState'] as $c)require __DIR__.'/../modules/AiReception/Native/'.$c.'.php';
$old=['intent'=>'book','phase'=>'awaiting_confirmation','selection'=>['service_id'=>1,'professional_id'=>2,'day'=>'2027-05-17','start'=>'10:00'],'offered'=>['10:00'],'pending'=>['token_hash'=>'fictional-token']];
$next=Modules\AiReception\Native\DialogueState::advance($old,$old['selection'],'Mejor otro profesional, aun no se cual');
if($next['pending']!==null)throw new RuntimeException('Ambiguous professional change retained stale confirmation');
echo 'PASS ambiguous change invalidates stale confirmation'.PHP_EOL;

foreach(['Mejor otro servicio'=>'service_id','Prefiero otra fecha'=>'day','Quiero cambiar el horario'=>'start','No quiero con ese profesional'=>'professional_id'] as $text=>$field){
 $next=Modules\AiReception\Native\DialogueState::advance($old,$old['selection'],$text);
 if(isset($next['selection'][$field])||$next['pending']!==null)throw new RuntimeException('Unresolved dimension retained');
}
$next=Modules\AiReception\Native\DialogueState::advance($old,$old['selection'],'Cuales son las politicas para cambiar de profesional');
if($next['pending']===null)throw new RuntimeException('Information wrongly revokes a proposal');
echo 'PASS four unresolved dimensions and informational policy distinction'.PHP_EOL;
