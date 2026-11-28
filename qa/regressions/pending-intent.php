<?php
foreach(['ReceptionAct','DialogueState'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
use Modules\AiReception\Native\DialogueState;
$selection=['service_id'=>1,'professional_id'=>1,'day'=>'2027-08-10','start'=>'10:00'];$fail=[];
foreach(['book','reschedule'] as $intent){$old=['intent'=>$intent,'selection'=>$selection,'pending'=>['token_hash'=>'old-token','action'=>$intent],'phase'=>'awaiting_confirmation','booking_id'=>$intent==='book'?null:42];$state=DialogueState::advance($old,$selection,'Quiero cancelar mi cita');if($state['pending']!==null)$fail[]=$intent.' to cancel retains stale token';}
$old=['intent'=>'book','selection'=>$selection,'pending'=>['token_hash'=>'still-valid'],'phase'=>'awaiting_confirmation'];$state=DialogueState::advance($old,$selection,'Cual es la politica de cancelacion');if($state['pending']!==$old['pending'])$fail[]='informational policy incorrectly revokes proposal';
echo json_encode(['checks'=>3,'failures'=>$fail],JSON_PRETTY_PRINT).PHP_EOL;exit($fail?1:0);
