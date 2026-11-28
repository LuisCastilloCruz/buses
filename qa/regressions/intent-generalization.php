<?php
foreach(['ReceptionAct','RequestSelection','ReceptionTools','DialogueState','ConversationMemory'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
use Modules\AiReception\Native\ReceptionAct as Act;
use Modules\AiReception\Native\RequestSelection as Selection;
$n=0;$fail=[];
function test($ok,$label){global $n,$fail;$n++;if(!$ok)$fail[]=$label;echo ($ok?'PASS ':'FAIL ').$label.PHP_EOL;}
$topics=[
 'Aceptan pagos por transferencia'=>'knowledge',
 'Puedo pagar con tarjeta de debito'=>'knowledge',
 'Se permite ingresar con un familiar'=>'knowledge',
 'Cuentan con acceso para silla de ruedas'=>'knowledge',
 'Si necesito cancelar, cuanto tiempo antes debo avisar'=>'knowledge',
 'Para reprogramar, que plazo tengo'=>'knowledge',
 'Me recuerdas donde queda el local'=>'information',
 'Recuerdame cuanto cuesta el servicio'=>'catalogue',
 'Me recuerdas que profesional elegi'=>'summary',
 'Trabajan con reparacion de radares marinos'=>'service_inquiry',
 'Quiero cancelar mi cita'=>'change',
 'Quiero reservar una cita'=>'booking'
];
foreach($topics as $text=>$expected)test(Act::kind($text)===$expected,$text.' expected '.$expected.' got '.Act::kind($text));
$pros=[['id'=>1,'name'=>'Ana Diaz'],['id'=>2,'name'=>'Bruno Paz']];$services=[['id'=>10,'name'=>'corte clasico']];
foreach([
 ['Mejor con Bruno Paz sin cambiar la fecha',['professional_id'=>2]],
 ['Sin modificar el servicio, prefiero el 2028-02-15',['day'=>'2028-02-15']],
 ['No con Ana Diaz, mejor con Bruno Paz',['professional_id'=>2]],
 ['Con Ana Diaz, no con Bruno Paz',['professional_id'=>1]],
 ['No quiero con Bruno Paz',[]],
 ['Con Bruno Paz excepto el 2028-02-15',['professional_id'=>2]],
 ['Sin corte clasico, con Ana Diaz',['professional_id'=>1]],
 ['No el 2028-02-15, mejor el 2028-02-16',['day'=>'2028-02-16']],
 ['Con Ana o Bruno',[]]
] as $case){$actual=Selection::extract($case[0],$services,$pros,'2028-01-01');test($actual===$case[1],$case[0].' expected '.json_encode($case[1]).' got '.json_encode($actual));}
echo json_encode(['checks'=>$n,'failed'=>count($fail),'failures'=>$fail]).PHP_EOL;exit($fail?1:0);
