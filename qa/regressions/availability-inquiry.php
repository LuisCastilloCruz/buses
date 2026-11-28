<?php
foreach(['ReceptionAct','ReceptionTools'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
$t=new Modules\AiReception\Native\ReceptionTools();$s=['service_id'=>1,'professional_id'=>2,'day'=>'2027-01-15','start'=>'10:00'];$n=0;$fail=[];
foreach(['Que horarios disponibles puedo revisar','Todavia estoy viendo los horarios, cuales puedo elegir','Quisiera consultar la disponibilidad'] as $text){foreach([true,false] as $booking){$tools=$t->availableDefinitions($s,$text,['intent'=>'book','offered'=>['10:00']],$booking);$names=array_column($tools,'name');$want=$booking?['availability']:['human_handoff'];$n++;if($names!==$want)$fail[]=['input'=>$text,'booking'=>$booking,'expected'=>$want,'actual'=>$names];}}
$tools=$t->availableDefinitions(['service_id'=>1],'Que horarios disponibles puedo revisar',['intent'=>'book'],true);$n++;if(array_column($tools,'name')!==['clarify_selection']||in_array('time',$tools[0]['parameters']['properties']['field']['enum']??[]))$fail[]=['missing_professional_and_day'=>'must ask before time'];
echo json_encode(['checks'=>$n,'failures'=>$fail]).PHP_EOL;exit($fail?1:0);
