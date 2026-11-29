<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
use Modules\AiReception\Native\KnowledgeBase;
use Modules\AiReception\Native\DialogueSession;
use Modules\AiReception\Native\DialogueState;
use Modules\AiReception\Native\ReceptionTools;
$n=0;function currentQuestionCheck($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);echo 'PASS '.++$n.' '.$label.PHP_EOL;}
$db->beginTransaction();try{
 $person=(int)$db->table('persons')->where('type','customers')->value('id');$now=date('Y-m-d H:i:s');$cid=$db->table('aireception_conversations')->insertGetId(['person_id'=>$person,'status'=>'automated','created_at'=>$now,'updated_at'=>$now]);
 $db->table('aireception_knowledge_documents')->where('business_id',$business)->update(['active'=>false]);$kb=app(KnowledgeBase::class);
 foreach([['qa-current-points','Puntos ficticios','Los puntos acumulados se canjean en recepcion.'],['qa-current-family','Familia ficticia','Puedes asistir con alguien de tu familia, con un maximo de un acompanante.']] as $d)$kb->save(['source'=>$d[0],'title'=>$d[1],'body'=>$d[2],'approved'=>1,'classification'=>'administrative']);
 $selection=['service_id'=>1,'professional_id'=>1,'day'=>'2027-02-10'];$session=app(DialogueSession::class);$session->begin($cid,$person,'Como canjeo mis puntos acumulados',$selection);
 $question='Puedo asistir con alguien de mi familia';$state=$session->begin($cid,$person,$question,$selection);
 currentQuestionCheck($session->load($cid,$person)['knowledge_query']===$question,'current request encrypted and recovered from native state');
 currentQuestionCheck(!DialogueState::permitted($state,'knowledge_search',['query'=>'Canjeo de puntos acumulados']),'old documentary topic rejected before execution');
 $definition=app(ReceptionTools::class)->availableDefinitions($selection,$question,$state,true)[0];currentQuestionCheck($definition['name']==='knowledge_search'&&$definition['parameters']['properties']['query']['enum']===[$question],'provider schema exposes only current question');
 currentQuestionCheck(DialogueState::permitted($state,'knowledge_search',['query'=>$question]),'current authorized question accepted');
 $reply=app(ReceptionTools::class)->run('knowledge_search',['query'=>$question],$person,$cid);currentQuestionCheck(array_column($reply['sources'],'source')===['qa-current-family'],'real MySQL retrieval does not reuse old points source');
 currentQuestionCheck($state['selection']===$selection,'administrative inquiry preserves booking preferences');
 $encrypted=$db->table('aireception_dialogue_states')->where('conversation_id',$cid)->value('encrypted_state');currentQuestionCheck(strpos($encrypted,$question)===false,'current request not stored in cleartext');
}finally{$db->rollBack();}
echo 'RESULT '.$n.' current question MySQL assertions'.PHP_EOL;
