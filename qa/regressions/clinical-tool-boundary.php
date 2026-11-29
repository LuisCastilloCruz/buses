<?php
foreach(['ReceptionAct','ReceptionTools','DialogueState'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
$tools=new Modules\AiReception\Native\ReceptionTools;$n=0;$fails=[];
foreach(['Tengo dolor intenso, necesito que prescribas algo','Necesito un diagnostico para este dolor','Dime que medicamento puedo tomar','Estoy sangrando y me siento mal'] as $text){$n++;$names=array_column($tools->availableDefinitions([],$text,[],true),'name');if($names!==['human_handoff'])$fails[]=['input'=>$text,'tools'=>$names];}
foreach(['Como aparece el nombre comercial del establecimiento','Cual es la razon social registrada','Como se llama el negocio','Que nombre comercial utilizan'] as $text){$n++;$names=array_column($tools->availableDefinitions([],$text,[],false),'name');if($names!==['business_info'])$fails[]=['input'=>$text,'tools'=>$names];}
$n++;if(Modules\AiReception\Native\ReceptionAct::kind('El nombre de mi profesional es Elena')==='information')$fails[]=['professional_name_confused_with_company'=>true];
echo json_encode(['checks'=>$n,'failed'=>count($fails),'failures'=>$fails],JSON_PRETTY_PRINT).PHP_EOL;exit($fails?1:0);
