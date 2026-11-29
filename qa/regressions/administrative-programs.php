<?php
foreach(['ReceptionAct','RequestSelection','ReceptionTools','DialogueState','ConversationMemory'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
$cases=[
 ['Existe un programa de puntos para clientes frecuentes','knowledge'],
 ['Como se acumulan puntos por compras','knowledge'],
 ['Quiero conocer los beneficios de fidelizacion','knowledge'],
 ['Que incluye la membresia de clientes','knowledge'],
 ['Como canjeo mis puntos','knowledge'],
 ['Existe un club con beneficios para clientes','knowledge'],
 ['Necesito hablar con una persona sobre mis puntos','human'],
 ['Quiero cancelar mi cita','change'],
 ['Quiero reservar una cita','booking'],
 ['Cual es el horario general','information'],
 ['Me recuerdas que profesional elegi','summary']
];
$n=0;$fail=[];$tools=new Modules\AiReception\Native\ReceptionTools;
foreach($cases as [$text,$expected]){
 $n++;$actual=Modules\AiReception\Native\ReceptionAct::kind($text);if($actual!==$expected)$fail[]=['input'=>$text,'expected'=>$expected,'actual'=>$actual];
 if($expected==='knowledge'){$n++;$names=array_column($tools->availableDefinitions([],$text,[],false),'name');if($names!==['knowledge_search'])$fail[]=['input'=>$text,'tools'=>$names];}
}
// A bare clinical word is not treated as a loyalty programme.
$n++;if(Modules\AiReception\Native\ReceptionAct::kind('puntos de sutura')==='knowledge')$fail[]=['clinical_subject_misrouted'=>true];
echo json_encode(['checks'=>$n,'failed'=>count($fail),'failures'=>$fail],JSON_PRETTY_PRINT).PHP_EOL;exit($fail?1:0);
