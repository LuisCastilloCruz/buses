<?php
// Real Laravel queue and tenant databases. Only the guarded finish-local fixtures.
require __DIR__.'/../../native-lab/test-bootstrap.php';
use Modules\AiReception\Native\AgentSettings;
use Modules\AiReception\Native\Outbox;
use Modules\AiReception\Native\WebhookController;
$in=json_decode(stream_get_contents(STDIN),true);
if(!is_array($in)||!preg_match('/^nq-[a-z0-9-]{8,55}$/D',$in['run']??''))throw new RuntimeException('Invalid benchmark identity');
$dir=dirname(__DIR__,2).'/.native-runtime/'.$in['run'];
if(!is_dir($dir))throw new RuntimeException('Prepare owned benchmark directory first');
$queue=$in['run'];$mode=$argv[3]??'';$file=$dir.'/'.$host.'.json';$system=app('db')->connection('system');
if(config('aireception.external_connections_enabled')||!config('aireception.ollama_enabled'))throw new RuntimeException('Only authorized local Ollama');
config(['aireception.v5_transport_mode'=>'simulated']);
function result(array $v){echo json_encode($v,JSON_UNESCAPED_UNICODE).PHP_EOL;}
function futureSlots($offset,$pro,$svc){global $engine,$business;for($i=0;$i<8;$i++){$d=date('Y-m-d',strtotime('+'.($offset+$i).' days'));$s=$engine->availability(1,$business,$pro,$svc,$d);if($s)return [$d,$s[0]['start']];}throw new RuntimeException('No actual fixture availability');}
if($mode==='setup'){
 if(is_file($file))throw new RuntimeException('Preserve existing fixture checkpoint');
 app(Modules\AiReception\Native\Access::class)->require('aireception','conversations');
 $channel=$system->table('aireception_channels')->where('website_id',$business)->where('enabled',true)->where('phone_id','like','99000%')->first();if(!$channel)throw new RuntimeException('Fictional channel missing');
 $person=(int)$db->table('persons')->where('type','customers')->value('id');
 $sender='51'.random_int(990000000,999999999);$hash=hash_hmac('sha256','phone:'.$sender,config('app.key').'|'.$business);$now=date('Y-m-d H:i:s');
 $db->table('aireception_contact_links')->insert(['channel_id'=>$channel->id,'sender_hash'=>$hash,'person_id'=>$person,'verified_by'=>1,'evidence'=>'Synthetic native queue benchmark identity','verified_at'=>$now]);
 $db->table('aireception_contact_consents')->updateOrInsert(['person_id'=>$person,'channel'=>'whatsapp'],['allowed'=>true,'expires_at'=>null,'evidence'=>'Fictional sandbox benchmark consent','actor_id'=>1,'created_at'=>$now,'updated_at'=>$now]);
 $cid=$db->table('aireception_conversations')->insertGetId(['person_id'=>$person,'channel_id'=>$channel->id,'sender_hash'=>$hash,'status'=>'automated','created_at'=>$now,'updated_at'=>$now]);
 $cat=$engine->catalogue(1,$business);$pro=(int)$cat['professionals'][0]->id;$svc=(int)$cat['services'][0]->id;$days=[];
 foreach([49,57,65] as $offset)$days[]=futureSlots($offset,$pro,$svc);
 $old=$db->table('aireception_agent_settings')->where('id',1)->first();
 app(AgentSettings::class)->save(['enabled'=>true,'mode'=>'local','model'=>'qwen3:1.7b','max_output_tokens'=>256]);
 $f=['run'=>$in['run'],'business'=>$business,'channel'=>$channel->id,'cid'=>$cid,'person'=>$person,'sender'=>$sender,'old_settings'=>$old,'applied_settings_hash'=>hash('sha256',json_encode($db->table('aireception_agent_settings')->where('id',1)->first()))];
 file_put_contents($file,json_encode($f));
 result(['host'=>$host,'cid'=>$cid,'service'=>$cat['services'][0]->name,'professional'=>$cat['professionals'][0]->name,'service_id'=>$svc,'professional_id'=>$pro,'days'=>$days]);return;
}
if($mode==='worker'){
 $owned=array_filter(array_map(function($h)use($dir){return $dir.'/'.$h.'.json';},['dental','tattoo','cuarta']),'is_file');$channels=[];
 foreach($owned as $fixture){$f=json_decode(file_get_contents($fixture),true);if(($f['run']??'')!==$in['run'])continue;$channel=$system->table('aireception_channels')->where('id',$f['channel'])->where('website_id',$f['business'])->where('enabled',true)->first();if(!$channel)throw new RuntimeException('Fixture channel changed');config(['aireception.channel_actors.'.$f['business'].'.'.$f['channel']=>1]);$channels[]=$f['channel'];}
 if(!$channels)throw new RuntimeException('No owned channels');
 config(['aireception.channel_processing_enabled'=>true]);$count=(int)($in['count']??0);if($count<1||$count>3)throw new RuntimeException('Bounded worker only');
 $initial=$business;$initialUser=auth('web')->id();$worker=app('queue.worker');$options=new Illuminate\Queue\WorkerOptions(0,256,75,0,1,false,true);$times=[];
 for($i=0;$i<$count;$i++){
  if(!$system->table('aireception_jobs')->where('queue',$queue)->whereNull('reserved_at')->exists())throw new RuntimeException('Expected owned pending job');
  $jobId=$system->table('aireception_jobs')->where('queue',$queue)->whereNull('reserved_at')->orderBy('id')->value('id');$at=microtime(true);$worker->runNextJob('aireception',$queue,$options);$times[]=['job_id'=>$jobId,'started_epoch_ms'=>$at*1000,'completed_epoch_ms'=>microtime(true)*1000,'duration_ms'=>(microtime(true)-$at)*1000];
  if(app(Modules\AiReception\Native\Access::class)->business()!==$initial||auth('web')->id()!==$initialUser)throw new RuntimeException('Tenant or actor context was not restored');
 }
 result(['jobs'=>$count,'duration_ms'=>$times,'pending'=>$system->table('aireception_jobs')->where('queue',$queue)->count(),'context_restored'=>true]);return;
}
if(!is_file($file))throw new RuntimeException('Missing owned fixture');$f=json_decode(file_get_contents($file),true);if($f['business']!==$business)throw new RuntimeException('Fixture tenant mismatch');
if($mode==='send'){
 $text=$in['text']??'';if(!is_string($text)||strlen($text)>1000)throw new RuntimeException('Bounded fictional input');
 $messageId=$in['message_id']??('nq-'.bin2hex(random_bytes(12)));if(!preg_match('/^[a-z0-9-]{8,70}$/D',$messageId))throw new RuntimeException('Invalid message identity');
 $channel=$system->table('aireception_channels')->where('id',$f['channel'])->first();$settings=app('encrypter')->decrypt($channel->encrypted_settings);if(empty($settings['app_secret'])||empty($settings['waba_id']))throw new RuntimeException('Existing synthetic signature fixture required');
 $before=(int)$system->table('aireception_jobs')->max('id');
 $raw=json_encode(['object'=>'whatsapp_business_account','entry'=>[['id'=>$settings['waba_id'],'changes'=>[['field'=>'messages','value'=>['metadata'=>['phone_number_id'=>$channel->phone_id],'messages'=>[['id'=>$messageId,'from'=>$f['sender'],'timestamp'=>(string)time(),'type'=>'text','text'=>['body'=>$text]]]]]]]]]);
 $request=Illuminate\Http\Request::create('/internal','POST',[],[],[],['HTTP_X_HUB_SIGNATURE_256'=>'sha256='.hash_hmac('sha256',$raw,$settings['app_secret'])],$raw);
 app(WebhookController::class)->receive($request,$channel->id);
 $event=$system->table('aireception_webhook_events')->where('channel_id',$channel->id)->where('message_id',$messageId)->first();if(!$event)throw new RuntimeException('Signed event not persisted');
 $moved=0;$jobId=null;foreach($system->table('aireception_jobs')->where('id','>',$before)->where('queue','aireception')->whereNull('reserved_at')->get() as $job){$payload=json_decode($job->payload,true);$command=$payload['data']['command']??'';if(($payload['displayName']??'')!==Modules\AiReception\Jobs\ProcessInbound::class||!preg_match('/s:7:"eventId";i:([0-9]+);/',$command,$match)||(int)$match[1]!==$event->id)continue;$jobId=$job->id;$moved+=$system->table('aireception_jobs')->where('id',$job->id)->where('queue','aireception')->whereNull('reserved_at')->where('attempts',0)->update(['queue'=>$queue]);}
 if(($event->state==='pending'&&$moved!==1)||($event->state==='processed'&&$moved!==0))throw new RuntimeException('Unexpected owned job or duplicate');
 result(['event'=>$event->id,'message_id'=>$messageId,'queued'=>$moved,'job_id'=>$jobId]);return;
}
if($mode==='inspect'){
 $turn=$db->table('aireception_channel_turns')->where('channel_id',$f['channel'])->where('message_id',$in['message_id'])->where('conversation_id',$f['cid'])->first();if(!$turn||!$turn->encrypted_result)throw new RuntimeException('Turn not durably completed');
 $r=app('encrypter')->decrypt($turn->encrypted_result);if(!empty($r['handoff']))throw new RuntimeException('Unexpected native handoff');
 $booking=null;if(isset($r['booking'])){$booking=$db->table('aireception_bookings')->where('id',$r['booking']['id'])->where('business_id',$business)->where('person_id',$f['person'])->first(['id','day','start','status','version']);if(!$booking)throw new RuntimeException('Booking not physically owned');}
 $out=app(Outbox::class)->process((int)$r['outbox_id']);if($out!=='simulated_sent')throw new RuntimeException('Outbox not simulated');
 $local=$db->table('aireception_local_usage')->where('business_id',$business)->where('request_key','channel-turn-'.$turn->id)->first();$usage=$local&&$local->encrypted_response?app('encrypter')->decrypt($local->encrypted_response):[];
 result(['inference_metrics'=>$usage['metrics']??null,'usage'=>$usage['usage']??null,'reply'=>$r,'physical_booking'=>$booking,'outbox'=>$out,'turn_id'=>$turn->id,'conversation'=>$f['cid'],'booking_count'=>$db->table('aireception_bookings')->count(),'usage_rows'=>$db->table('aireception_local_usage')->where('business_id',$business)->where('request_key','channel-turn-'.$turn->id)->count()]);return;
}
if($mode==='restore'){
 $current=$db->table('aireception_agent_settings')->where('id',1)->first();if(!hash_equals($f['applied_settings_hash'],hash('sha256',json_encode($current))))throw new RuntimeException('Settings changed independently; preserve them');
 if($f['old_settings'])$db->table('aireception_agent_settings')->where('id',1)->update($f['old_settings']);else $db->table('aireception_agent_settings')->where('id',1)->delete();result(['restored'=>true]);return;
}
throw new RuntimeException('Unknown bounded benchmark action');
