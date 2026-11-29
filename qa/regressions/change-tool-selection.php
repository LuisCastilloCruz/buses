<?php
foreach(['ReceptionAct','DialogueState','ReceptionTools'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
use Modules\AiReception\Native\DialogueState;
use Modules\AiReception\Native\ReceptionTools;
$s=['service_id'=>1,'professional_id'=>2,'day'=>'2027-01-11','start'=>'09:15'];$tools=new ReceptionTools;$fail=[];$n=0;
foreach([
 ['Quiero reprogramar cita #30 al 2027-01-11 a las 09:15','prepare_rescheduling'],
 ['Necesito cambiar mi cita #30 al 2027-01-11 a las 09:15','prepare_rescheduling'],
 ['Quiero cancelar cita #30','prepare_cancellation'],
] as [$text,$expected]){$state=DialogueState::advance([],$s,$text);$names=array_column($tools->availableDefinitions($s,$text,$state,true),'name');$n++;if($names!==[$expected])$fail[]=['input'=>$text,'actual'=>$names,'expected'=>$expected];}
$state=DialogueState::advance([],$s,'Quiero reprogramar cita #30');
foreach([['Cual es la politica de cancelacion','knowledge_search'],['Quiero hablar con una persona','human_handoff']] as [$text,$expected]){$n++;$names=array_column($tools->availableDefinitions($s,$text,$state,true),'name');if($names!==[$expected])$fail[]=['input'=>$text,'actual'=>$names];}
$n++;if(array_column($tools->availableDefinitions($s,'Quiero reprogramar cita #30',$state,false),'name')!==['human_handoff'])$fail[]='unsupported booking';
$n++;if(DialogueState::permitted($state,'prepare_rescheduling',['booking_id'=>31,'day'=>$s['day'],'start'=>$s['start']]))$fail[]='wrong booking permitted';
echo json_encode(['checks'=>$n,'failures'=>$fail],JSON_PRETTY_PRINT).PHP_EOL;exit($fail?1:0);
