<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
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
 $before=$db->table('aireception_bookings')->count();
 $info=$state->begin($cid,$person,'Cual es la politica de cancelacion',$selection);ambiguityCheck($info['pending']!==null,'policy information preserves current proposal');
 $next=$state->begin($cid,$person,'Quiero cancelar mi cita',$selection);
 ambiguityCheck($next['pending']===null&&!$db->table('aireception_pending_confirmations')->where('conversation_id',$cid)->exists(),'changed intention revokes stale confirmation');
 try{$drafts->confirm($draft['confirmation_token'],true);throw new LogicException('Stale intent confirmation accepted');}catch(Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e){ambiguityCheck($e->getStatusCode()===409,'old intent token rejected by transactional backend');}
 ambiguityCheck($db->table('aireception_bookings')->count()===$before,'zero appointments after changed intention');
}finally{if(isset($cid)){$db->table('aireception_pending_confirmations')->where('conversation_id',$cid)->delete();$db->table('aireception_booking_drafts')->where('conversation_id',$cid)->whereNull('result')->update(['expires_at'=>date('Y-m-d H:i:s',time()-1)]);}}
echo 'RESULT '.$n.' pending intent MySQL assertions'.PHP_EOL;
