<?php
foreach(['ReceptionAct','ReceptionTools','DialogueState'] as $c)require __DIR__.'/../modules/AiReception/Native/'.$c.'.php';
$n=0;
foreach(['Cuanto cuesta reprogramar una cita','Hay una penalidad por cancelar','Con cuanta anticipacion se puede cambiar una cita'] as $text){
 $state=Modules\AiReception\Native\DialogueState::advance([],[],$text);
 $tools=(new Modules\AiReception\Native\ReceptionTools)->availableDefinitions([],$text,$state,true);
 if($state['intent']!=='information'||array_column($tools,'name')!==['knowledge_search'])throw new RuntimeException('Policy fee question treated as transactional intent: '.$text);$n++;
}
if(Modules\AiReception\Native\ReceptionAct::kind('Quiero cancelar mi cita')!=='change')throw new RuntimeException('Explicit cancellation lost');$n++;
echo 'PASS '.$n.' policy fee versus action checks'.PHP_EOL;
