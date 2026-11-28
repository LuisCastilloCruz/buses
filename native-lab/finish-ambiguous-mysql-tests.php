<?php
require __DIR__.'/test-bootstrap.php';
use Modules\AiReception\Native\ConversationMemory;
use Modules\AiReception\Native\DialogueSession;
use Modules\AiReception\Native\BookingProposals;
use Modules\AiReception\Native\ReceptionTools;
$n=0;function ambiguityCheck($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);echo 'PASS '.++$n.' '.$label.PHP_EOL;}
// BookingProposals owns its transactions; retain only fictional evidence rows.
try{
 $person=(int)$db->table('persons')->where('type','customers')->value('id');$now=date('Y-m-d H:i:s');$cid=$db->table('aireception_conversations')->insertGetId(['person_id'=>$person,'status'=>'automated','created_at'=>$now,'updated_at'=>$now]);
 $cat=$engine->catalogue(1,$business);$pro=$cat['professionals'][0];$svc=$cat['services'][0];$day=date('Y-m-d',strtotime('+76 days'));if(date('N',strtotime($day))==7)$day=date('Y-m-d',strtotime($day.' +1 day'));$slots=$engine->availability(1,$business,$pro->id,$svc->id,$day);if(!$slots)throw new RuntimeException('No test slots');
 $selection=['service_id'=>(int)$svc->id,'professional_id'=>(int)$pro->id,'day'=>$day,'start'=>$slots[0]['start']];$memory=app(ConversationMemory::class);$state=app(DialogueSession::class);$drafts=app(BookingProposals::class);
 $memory->record($cid,$person,'availability',$selection);$state->begin($cid,$person,'Quiero una nueva cita',$selection);$draft=$drafts->prepare($selection+['person_id'=>$person]);$state->result($cid,$person,'prepare_booking',['proposal'=>$draft]);
 $db->table('aireception_pending_confirmations')->insert(['conversation_id'=>$cid,'actor_id'=>1,'encrypted_token'=>app('encrypter')->encrypt($draft['confirmation_token']),'code'=>'ABCD9876','expires_at'=>$draft['expires_at']]);
 $before=$db->table('aireception_bookings')->count();$text='Mejor otro profesional, aun no se cual';$memory->rememberRequest($cid,$person,$text);$current=$memory->load($cid,$person);$next=$state->begin($cid,$person,$text,$current);
 ambiguityCheck(!isset($current['professional_id'],$current['start'])&&$current['service_id']===$selection['service_id']&&$current['day']===$day,'only uncertain professional and obsolete time cleared in persisted memory');
 ambiguityCheck($next['pending']===null&&!$db->table('aireception_pending_confirmations')->where('conversation_id',$cid)->exists(),'stale confirmation row removed');
 $tools=(new ReceptionTools)->availableDefinitions($current,$text,$next,true);ambiguityCheck(array_column($tools,'name')===['clarify_selection']&&$tools[0]['parameters']['properties']['field']['enum']===['professional'],'asks only changed missing professional');
 try{$drafts->confirm($draft['confirmation_token'],true);throw new LogicException('Stale confirmation accepted');}catch(Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e){ambiguityCheck($e->getStatusCode()===409,'old confirmation token rejected by transactional backend');}
 ambiguityCheck($db->table('aireception_bookings')->count()===$before,'zero appointments from stale confirmation');
 $text='Prefiero con '.$pro->name;$memory->rememberRequest($cid,$person,$text);$current=$memory->load($cid,$person);$next=$state->begin($cid,$person,$text,$current);ambiguityCheck($next['clarification_fields']===[],'explicit verified professional resolves uncertainty even when previously selected');
 ambiguityCheck(array_column((new ReceptionTools)->availableDefinitions($current,$text,$next,true),'name')===['availability'],'availability revalidated after clarification');
}finally{/* No business booking is written by this rejection test. */}
echo 'RESULT '.$n.' ambiguous change MySQL assertions'.PHP_EOL;
