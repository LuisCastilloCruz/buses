<?php
require __DIR__.'/../../native-lab/test-bootstrap.php';
use Modules\AiReception\Native\AgentSettings;
use Modules\AiReception\Native\LocalResponses;
if(getenv('AR_LIVE_OLLAMA_TEST')!=='1')throw new RuntimeException('Explicit local inference test flag required');
if(config('aireception.external_connections_enabled'))throw new RuntimeException('External providers must remain disabled');
$root=dirname(__DIR__,2);$cfg=json_decode(file_get_contents($root.'/.native-runtime/ollama-gateway.json'),true);$channelId=null;
foreach($cfg['channels'] as $id=>$channel)if((int)$channel['tenant']===$business&&!empty($channel['ollamaEnabled'])){$channelId=(int)$id;break;}
if(!$channelId)throw new RuntimeException('No authorized local channel');
config(['aireception.ollama_enabled'=>true,'aireception.gateway_authorized'=>true,'aireception.gateway'=>['client'=>'nativeV7','secret'=>$cfg['keys']['nativeV7']['secret'],'port'=>8901,'node_binary'=>'C:/Program Files/nodejs/node.exe'],'aireception.gateway_channels.'.$business=>$channelId]);
class RealGatewayLostAck {
 public $calls=0;public $hashes=[];
 public function request($method,$url,$options){
  $this->calls++;$r=(new Modules\AiReception\ProvidersApi\GatewayTransport())->request($method,$url,$options);
  if($r->getStatusCode()!==200)throw new RuntimeException('Actual gateway did not complete inference');
  $this->hashes[]=hash('sha256',(string)$r->getBody());
  if($this->calls===1)throw new RuntimeException('Synthetic lost acknowledgement AFTER real gateway response');
  return $r;
 }
}
$db->beginTransaction();try{
 app(AgentSettings::class)->save(['enabled'=>true,'mode'=>'local','model'=>'qwen3:1.7b','max_output_tokens'=>256]);
 $transport=new RealGatewayLostAck;$service=new LocalResponses($transport);$key='live-recovery-'.bin2hex(random_bytes(8));$messages=[['role'=>'user','content'=>'Muestrame el catalogo administrativo ficticio']];$tools=array_values(array_filter(app(Modules\AiReception\Native\ReceptionTools::class)->definitions(),function($t){return $t['name']==='list_services';}));
 try{$service->propose($messages,$tools,$key);throw new LogicException('Loss was not injected');}catch(RuntimeException $e){if($e->getMessage()!=='Synthetic lost acknowledgement AFTER real gateway response')throw $e;}
 if($db->table('aireception_local_usage')->where('request_key',$key)->value('state')!=='pending')throw new LogicException('No persistent pending usage');
 $reply=$service->propose($messages,$tools,$key);$entry=$db->table('aireception_local_usage')->where('request_key',$key)->first();
 if($transport->calls!==2||count(array_unique($transport->hashes))!==1||$entry->state!=='settled'||$entry->input_tokens<1||$reply['proposals'][0]['name']!=='list_services')throw new LogicException('Actual replay mismatch');
 $db->table('aireception_local_usage')->where('id',$entry->id)->update(['period'=>'2000-01']);$repeat=$service->propose($messages,$tools,$key);
 if($repeat!==$reply||$transport->calls!==2||$db->table('aireception_local_usage')->where('request_key',$key)->count()!==1)throw new LogicException('Month boundary created duplicate usage');
 try{$service->propose([['role'=>'user','content'=>'Changed payload']],$tools,$key);throw new LogicException('Payload mismatch accepted');}catch(Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e){if($e->getStatusCode()!==409)throw $e;}
 $report=['real_ollama'=>true,'real_authenticated_gateway'=>true,'real_mysql'=>true,'loss_injected_after_gateway_response'=>true,'same_result_hash'=>true,'gateway_http_requests'=>$transport->calls,'native_quota_rows'=>1,'cross_month_replay'=>true,'changed_payload_rejected'=>true,'gateway_ledger_verification'=>'pending','request_key'=>$key,'business'=>$business,'channel'=>$channelId,'usage'=>$reply['usage'],'metrics'=>$reply['metrics']??null,'booking_writes'=>false,'mysql_fixture_rolled_back'=>true];
 file_put_contents($root.'/audit/finish-local/NATIVE_RECOVERY_REAL.json',json_encode($report,JSON_PRETTY_PRINT));
 echo "PASS native lost acknowledgement recovered through actual Ollama gateway, one native quota row across month; payload conflict rejected\n";
}finally{$db->rollBack();}
