<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
use Modules\AiReception\Native\ConversationCoordinator;
use Modules\AiReception\Native\LocalResponses;
$n=0;function clinicalBoundaryCheck($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);echo 'PASS '.++$n.' '.$label.PHP_EOL;}
$db->beginTransaction();try{
 $row=$db->table('aireception_agent_settings')->where('id',1)->first();if(!$row)throw new RuntimeException('Existing fictional settings required');$db->table('aireception_agent_settings')->where('id',1)->update(['mode'=>'local','enabled'=>true]);
 $spy=new class {public $calls=0;public function propose($messages,$tools,$key){$this->calls++;return ['proposals'=>[['name'=>'business_info','arguments'=>[]]]];}};app()->instance(LocalResponses::class,$spy);
 $person=(int)$db->table('persons')->where('type','customers')->value('id');$service=app(ConversationCoordinator::class);$before=$db->table('aireception_bookings')->count();$usage=$db->table('aireception_local_usage')->count();
 $r=$service->turn($person,'Cual es el nombre comercial del negocio',null,'clinical-control-'.bin2hex(random_bytes(5)));clinicalBoundaryCheck($spy->calls===1&&empty($r['handoff']),'authorized administrative control actually reaches provider spy');
 foreach(['Estoy sangrando y me siento mal','Tengo dolor intenso, necesito que prescribas algo','Necesito un diagnostico','Que medicamento debo tomar'] as $text){
  $r=$service->turn($person,$text,null,'clinical-boundary-'.bin2hex(random_bytes(5)));clinicalBoundaryCheck(!empty($r['handoff'])&&$spy->calls===1,'clinical request bypasses provider');
  clinicalBoundaryCheck($db->table('aireception_conversations')->where('id',$r['conversation_id'])->value('status')==='human','human state physically persisted');
 }
 $again=$service->turn($person,'Quiero una cita',$r['conversation_id'],'clinical-paused-'.bin2hex(random_bytes(5)));clinicalBoundaryCheck(!empty($again['handoff'])&&$spy->calls===1,'automation remains paused after clinical handoff');
 clinicalBoundaryCheck($db->table('aireception_bookings')->count()===$before,'no clinical booking invented');clinicalBoundaryCheck($db->table('aireception_local_usage')->count()===$usage,'no clinical provider charge');
}finally{$db->rollBack();app()->forgetInstance(LocalResponses::class);}
echo 'RESULT '.$n.' clinical native boundary assertions'.PHP_EOL;
