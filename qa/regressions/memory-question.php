<?php
require __DIR__.'/../../modules/AiReception/Native/ReceptionAct.php';
use Modules\AiReception\Native\ReceptionAct;
$n=0;foreach(['Cual era mi seleccion','Que preferencias he elegido','Como va mi solicitud','Cuales son mis servicios seleccionados'] as $text){if(ReceptionAct::kind($text)!=='summary')throw new RuntimeException('Memory inquiry not recognized');$n++;}
foreach(['Quiero cambiar mi cita','Cual es el precio del servicio seleccionado','Que politica aplica a mi solicitud'] as $text){if(ReceptionAct::kind($text)==='summary')throw new RuntimeException('Action or information masked as summary');$n++;}
echo 'PASS '.$n.' memory-question topic checks'.PHP_EOL;
