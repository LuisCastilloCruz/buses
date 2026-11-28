<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
use Modules\AiReception\Native\ConversationMemory;
$db->beginTransaction();
try {
 $person=(int)$db->table('persons')->where('type','customers')->value('id');$now=date('Y-m-d H:i:s');
 $cid=$db->table('aireception_conversations')->insertGetId(['person_id'=>$person,'status'=>'automated','created_at'=>$now,'updated_at'=>$now]);
 $pros=$db->table('aireception_professionals')->where('business_id',$business)->where('active',true)->orderBy('id')->limit(2)->get();
 $service=(int)$db->table('aireception_services')->where('business_id',$business)->where('active',true)->value('id');
 if(count($pros)!==2)throw new RuntimeException('Requires two fictitious professionals');
 $old=['professional_id'=>(int)$pros[0]->id,'service_id'=>$service,'day'=>'2027-02-15','start'=>'10:00'];
 $memory=app(ConversationMemory::class);$memory->record($cid,$person,'availability',$old);
 $memory->rememberRequest($cid,$person,'Mejor con '.$pros[1]->name.' sin cambiar la fecha');
 $new=$memory->load($cid,$person);
 $wanted=['professional_id'=>(int)$pros[1]->id,'service_id'=>$service,'day'=>'2027-02-15'];
 $ok=($new==$wanted);echo json_encode(['passed'=>$ok,'old'=>$old,'expected'=>$wanted,'actual'=>$new]).PHP_EOL;
 if(!$ok)throw new RuntimeException('Scoped negation discarded affirmative professional in persisted memory');
}finally{$db->rollBack();}
