<?php
require_once __DIR__.'/../../modules/AiReception/Native/ReceptionAct.php';
require_once __DIR__.'/../../modules/AiReception/Native/RequestSelection.php';
$cases=[
 ['el viernes por la manana',['day'=>'2026-12-04']],
 ['el viernes por la '."ma\xC3\xB1ana",['day'=>'2026-12-04']],
 ['por la '."ma\xC3\xB1ana",[]],
 ["ma\xC3\xB1ana",['day'=>'2026-11-29']],
 ['pasado '."ma\xC3\xB1ana",['day'=>'2026-11-30']],
 ['el 2028-04-11 por la '."ma\xC3\xB1ana",['day'=>'2028-04-11']],
 ['a las 9 a.m.',['start'=>'09:00']],
 ['a las 3 p.m.',['start'=>'15:00']],
 ['a las 12 am',['start'=>'00:00']],
 ['a las 12 pm',['start'=>'12:00']],
 ['a las 3:30 pm',['start'=>'15:30']],
 ['a las 15:30',['start'=>'15:30']],
 ['a las 13 pm',[]],
 ['a las 3',[]]
];
$cases=array_merge($cases,[
 ['manana',['day'=>'2026-11-29']],
 ['30/11/2026',['day'=>'2026-11-30']],
 ['03/04/2027',['day'=>'2027-04-03']],
 ['31/02/2027',[]],
 ['11/12',[]],
 ['el viernes en la '."ma\xC3\xB1ana",['day'=>'2026-12-04']]
]);$fail=[];
foreach($cases as [$text,$expected]){$actual=Modules\AiReception\Native\RequestSelection::extract($text,[],[],'2026-11-28');if($actual!==$expected)$fail[]=['input'=>$text,'expected'=>$expected,'actual'=>$actual];}
foreach([['31/02/2027',['day']],['11/12',['day']],['25:30',['start']],['13:30 pm',['start']],['2026-12-04',[]],['09:30',[]],['Cuanto cuesta para el 31/02/2027',[]]] as [$text,$expected]){if(Modules\AiReception\Native\ReceptionAct::clearedFields($text)!==$expected)$fail[]=['invalidation'=>$text];}
echo json_encode(['checks'=>count($cases)+7,'failed'=>count($fail),'failures'=>$fail],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;exit($fail?1:0);
