<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
class MonthLedgerFixture {
 public $calls=0;
 public function request($method,$url,$options){$this->calls++;return new GuzzleHttp\Psr7\Response(200,[],json_encode(['proposals'=>[['name'=>'list_services','arguments'=>[]]],'usage'=>['input_tokens'=>20,'output_tokens'=>5]]));}
}
$db->beginTransaction();try{
 config(['aireception.ollama_enabled'=>true]);app(Modules\AiReception\Native\AgentSettings::class)->save(['enabled'=>true,'mode'=>'local','model'=>'qwen3:1.7b','max_output_tokens'=>256]);
 $transport=new MonthLedgerFixture;$s=new Modules\AiReception\Native\LocalResponses($transport);$key='month-native-'.bin2hex(random_bytes(8));$messages=[['role'=>'user','content'=>'Catalogo ficticio']];$tools=app(Modules\AiReception\Native\ReceptionTools::class)->definitions();
 $a=$s->propose($messages,$tools,$key);$db->table('aireception_local_usage')->where('request_key',$key)->update(['period'=>'2000-01']);$b=$s->propose($messages,$tools,$key);$rows=$db->table('aireception_local_usage')->where('request_key',$key)->count();
 echo json_encode(['inferences'=>$transport->calls,'quota_rows'=>$rows,'same_response'=>$a===$b]).PHP_EOL;
 if($transport->calls!==1||$rows!==1)throw new RuntimeException('Cross-month retry duplicated inference and quota ledger');
 echo "PASS idempotency survives billing month boundary\n";
}finally{$db->rollBack();}
