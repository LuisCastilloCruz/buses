<?php
foreach(['ReceptionAct','ReceptionTools','DialogueState'] as $c)require __DIR__.'/../../modules/AiReception/Native/'.$c.'.php';
use Modules\AiReception\Native\ReceptionAct;
use Modules\AiReception\Native\ReceptionTools;
use Modules\AiReception\Native\DialogueState;
$selection=['service_id'=>1,'professional_id'=>2,'day'=>'2027-02-10'];$state=['intent'=>'book','selection'=>$selection,'offered'=>['09:00'],'missing'=>['start']];$tools=new ReceptionTools;$fail=[];$n=0;
$cases=[
 ['Existe garantia sobre lo que contrate','knowledge'],['Existe cobertura de garantia para el servicio','knowledge'],['Que beneficios ofrece su club de fidelidad','knowledge'],['Que facilidades hay para personas con movilidad reducida','knowledge'],
 ['Hay condiciones de garantia por escrito','knowledge'],['Necesito informacion de su programa de lealtad','knowledge'],['El local tiene rampa para una silla de ruedas','knowledge'],['Puedo entrar con mi acompanante','knowledge'],
 ['Que horarios disponibles tienes para esa seleccion','availability'],['Necesito consultar la disponibilidad de mis preferencias','availability'],['Me recuerdas que seleccione','summary'],['Quiero hablar con una persona por la garantia','human'],['Quiero cancelar mi cita','change']];
foreach($cases as [$text,$expected]){$n++;$kind=ReceptionAct::kind($text);if($kind!==$expected)$fail[]=['input'=>$text,'expected'=>$expected,'actual'=>$kind];if(in_array($expected,['knowledge','availability'],true)){$n++;$names=array_column($tools->availableDefinitions($selection,$text,$state,true),'name');$wanted=$expected==='knowledge'?'knowledge_search':'availability';if($names!==[$wanted])$fail[]=['input'=>$text,'expected_tool'=>$wanted,'actual'=>$names];}}
$text='Puedo asistir con alguien de mi familia';$next=DialogueState::advance($state,$selection,$text,[]);$definitions=$tools->availableDefinitions($selection,$text,$next,true);$query=$definitions[0]['parameters']['properties']['query']??[];
$n++;if(($query['enum']??null)!==[$text])$fail[]=['query_not_anchored'=>true];
$n++;if(DialogueState::permitted($next,'knowledge_search',['query'=>'Canjeo de puntos acumulados']))$fail[]=['stale_topic_allowed'=>true];
$n++;if(!DialogueState::permitted($next,'knowledge_search',['query'=>$text]))$fail[]=['current_question_rejected'=>true];
$n++;if($next['selection']!==$selection)$fail[]=['informational_question_changed_booking'=>true];
foreach(['  Pregunta   actual  ',"\xC2\xBFQue politica aplica? ",str_repeat("\xC3\xA1",150)] as $input){
 $q=ReceptionAct::knowledgeQuery($input);$n++;if(strlen($q)>200||!mb_check_encoding($q,'UTF-8'))$fail[]=['invalid_query_boundary'=>true];
}
$n++;if(DialogueState::permitted([],'knowledge_search',['query'=>'otra pregunta']))$fail[]=['missing_request_context_allowed'=>true];
echo json_encode(['checks'=>$n,'failed'=>count($fail),'failures'=>$fail],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;exit($fail?1:0);
