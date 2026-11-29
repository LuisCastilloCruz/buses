<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
$person=(int)$db->table('persons')->where('type','customers')->value('id');$tools=app(Modules\AiReception\Native\ReceptionTools::class);$fail=[];$n=0;
$questions=['service'=>"\xC2\xBFQu\xC3\xA9 servicio necesitas?",'professional'=>"\xC2\xBFCon qu\xC3\xA9 profesional prefieres atenderte?",'day'=>"\xC2\xBFQu\xC3\xA9 fecha prefieres?",'time'=>"\xC2\xBFQu\xC3\xA9 horario de los disponibles prefieres?"];
foreach($questions as $field=>$expected){$n++;$r=$tools->run('clarify_selection',['field'=>$field],$person);if($r['reply']!==$expected)$fail[]=['field'=>$field,'expected'=>$expected,'actual'=>$r['reply']];}
$n++;$r=app(Modules\AiReception\Native\DialogueSession::class)->recoverable(['missing'=>['day']]);if(strpos($r['reply'],$questions['day'])!==0)$fail[]=['recoverable_encoding'=>false];
$db->beginTransaction();try{
 $now=date('Y-m-d H:i:s');$cid=$db->table('aireception_conversations')->insertGetId(['person_id'=>$person,'status'=>'automated','created_at'=>$now,'updated_at'=>$now]);
 foreach(['Hola','Tengo una pregunta administrativa'] as $text)$db->table('aireception_messages')->insert(['conversation_id'=>$cid,'direction'=>'incoming','body'=>app('encrypter')->encrypt($text),'is_encrypted'=>true,'created_at'=>$now]);
 $n++;$r=$tools->run('greeting',[],$person,$cid);if($r['reply']!=="\xC2\xBFEn qu\xC3\xA9 puedo ayudarte?")$fail[]=['repeated_native_greeting'=>true];
}finally{$db->rollBack();}
echo json_encode(['checks'=>$n,'failed'=>count($fail),'failures'=>$fail],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;exit($fail?1:0);
