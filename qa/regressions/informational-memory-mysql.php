<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
use Modules\AiReception\Native\ConversationMemory;
$db->beginTransaction();
try {
 $person=(int)$db->table('persons')->where('type','customers')->value('id');$now=date('Y-m-d H:i:s');
 $cid=$db->table('aireception_conversations')->insertGetId(['person_id'=>$person,'status'=>'automated','created_at'=>$now,'updated_at'=>$now]);
 $services=$db->table('aireception_services')->where('business_id',$business)->where('active',true)->get();
 if(count($services)<2)throw new RuntimeException('Fixture needs two real configured services');
 $m=app(ConversationMemory::class);$m->record($cid,$person,'availability',['service_id'=>(int)$services[0]->id]);
 $m->rememberRequest($cid,$person,'Cuanto cuesta '.$services[1]->name);
 if($m->load($cid,$person)['service_id']!==(int)$services[0]->id)throw new RuntimeException('Informational price inquiry replaced booking preference');
 echo "PASS informational price inquiry preserves existing selected service\n";
}finally{$db->rollBack();}
