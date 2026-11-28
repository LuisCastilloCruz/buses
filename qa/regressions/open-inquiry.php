<?php
require __DIR__.'/../../modules/AiReception/Native/ReceptionAct.php';
require __DIR__.'/../../modules/AiReception/Native/ReceptionTools.php';
use Modules\AiReception\Native\ReceptionAct;
use Modules\AiReception\Native\ReceptionTools;
$tools=new ReceptionTools;$failed=0;$total=0;
foreach(['Buenos dias, quiero hacer una consulta informativa','Quisiera hacer una pregunta general','Tengo una duda administrativa','Antes de decidir, quiero informacion','Necesito hacer una pregunta','Quiero hacer una consulta'] as $text){
 $total++;$names=array_column($tools->availableDefinitions([],$text,[],false),'name');$ok=$names===['greeting']&&!ReceptionAct::updatesSelection($text);if(!$ok)$failed++;echo ($ok?'PASS':'FAIL').' open inquiry '.$total.PHP_EOL;
}
foreach(['Quiero reservar una cita'=>'booking','Necesito cancelar mi cita'=>'change','Quisiera hablar con una persona'=>'human','Quiero informacion de precios'=>'catalogue','Tengo una duda sobre su politica'=>'knowledge','Quiero informacion de limpieza dental'=>'service_inquiry'] as $text=>$expected){$total++;$ok=ReceptionAct::kind($text)===$expected;if(!$ok)$failed++;echo ($ok?'PASS':'FAIL').' specific subject '.$total.PHP_EOL;}
echo json_encode(['total'=>$total,'failed'=>$failed]).PHP_EOL;exit($failed?1:0);
