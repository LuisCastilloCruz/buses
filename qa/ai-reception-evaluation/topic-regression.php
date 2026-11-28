<?php
foreach(['ReceptionAct','DialogueState'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
use Modules\AiReception\Native\ReceptionAct;use Modules\AiReception\Native\DialogueState;
$n=0;$fail=[];
foreach([
 ['En que horario atienden en un negocio nuevo','information'],
 ['Que profesionales atienden en ese local','staff'],
 ['Con cuanto tiempo debo avisar una cancelacion','knowledge'],
 ['Cuanto tiempo antes puedo reprogramar','knowledge'],
 ['Quiero cancelar mi cita','change']
] as $row){$n++;$got=ReceptionAct::kind($row[0]);if($got!==$row[1])$fail[]=['input'=>$row[0],'expected'=>$row[1],'actual'=>$got];}
foreach(['Deseo una cita para un servicio','Necesito reservar una cita','Quisiera agendar un turno'] as $text){$n++;$s=DialogueState::advance(['intent'=>'cancel','booking_id'=>42,'pending'=>['token_hash'=>'old']],[],$text);if($s['intent']!=='book'||$s['booking_id']!==null||$s['pending']!==null)$fail[]=['input'=>$text,'expected'=>'new booking intent, no old identity or token','actual'=>$s];}
$n++;$s=DialogueState::advance(['intent'=>'reschedule','booking_id'=>42],['day'=>'2027-08-10'],'Mejor el 2027-08-10');if($s['intent']!=='reschedule'||$s['booking_id']!==42)$fail[]=['input'=>'date preference during reschedule','expected'=>'preserve change intent','actual'=>$s];
echo json_encode(['checks'=>$n,'failures'=>$fail],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;exit($fail?1:0);
