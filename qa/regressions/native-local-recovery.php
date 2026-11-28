<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
use Modules\AiReception\Native\AgentSettings;
use Modules\AiReception\Native\LocalResponses;
class LostAckLedgerFixture {
 public $calls=0;public $inferences=0;private $ledger=[];
 public function request($method,$url,$options){
  if($url!=='ar://ollama')throw new RuntimeException('Unexpected external destination');
  $this->calls++;$key=$options['headers']['X-AR-Request-Key'];$hash=hash('sha256',json_encode($options['json']));
  if(isset($this->ledger[$key])){if($this->ledger[$key][0]!==$hash)throw new RuntimeException('Payload changed');return new GuzzleHttp\Psr7\Response(200,[],$this->ledger[$key][1]);}
  $this->inferences++;$body=json_encode(['proposals'=>[['name'=>'list_services','arguments'=>[]]],'usage'=>['input_tokens'=>20,'output_tokens'=>5]]);$this->ledger[$key]=[$hash,$body];
  throw new RuntimeException('Simulated connection loss AFTER gateway persisted result');
 }
}
$db->beginTransaction();
try{
 config(['aireception.ollama_enabled'=>true]);app(AgentSettings::class)->save(['enabled'=>true,'mode'=>'local','model'=>'qwen3:1.7b','max_output_tokens'=>256]);
 $transport=new LostAckLedgerFixture;$service=new LocalResponses($transport);$key='recover-native-'.bin2hex(random_bytes(8));$messages=[['role'=>'user','content'=>'Catalogo ficticio']];$tools=app(Modules\AiReception\Native\ReceptionTools::class)->definitions();
 try{$service->propose($messages,$tools,$key);throw new LogicException('Expected lost response');}catch(RuntimeException $e){if($e->getMessage()!=='Simulated connection loss AFTER gateway persisted result')throw $e;}
 if($db->table('aireception_local_usage')->where('request_key',$key)->value('state')!=='pending')throw new LogicException('Missing recovery record');
 $result=$service->propose($messages,$tools,$key);
 if($transport->inferences!==1||$transport->calls!==2||$db->table('aireception_local_usage')->where('request_key',$key)->count()!==1||$db->table('aireception_local_usage')->where('request_key',$key)->value('state')!=='settled')throw new LogicException('Recovery duplicated inference or budget');
 echo "PASS native response recovered from gateway ledger without duplicate inference or quota\n";
}finally{$db->rollBack();}
