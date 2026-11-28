<?php
$argv[1]='cuarta';$argv[2]='1';require __DIR__.'/../../native-lab/test-bootstrap.php';
$e=json_decode(file_get_contents(__DIR__.'/../../.native-runtime/native-web-booking.json'),true);
if(!is_array($e)||!is_int($e['booking_id']??null))throw new RuntimeException('Verified browser result required');
$b=$db->table('aireception_bookings')->where('id',$e['booking_id'])->where('business_id',$business)->first();
if(!$b||$b->status!=='confirmed'||$b->day!==$e['day']||(int)$b->person_id!==(int)$e['person_id'])throw new RuntimeException('Physical booking mismatch');
$c=$db->table('aireception_conversations')->where('id',$e['conversation_id'])->where('person_id',$e['person_id'])->first();if(!$c)throw new RuntimeException('Conversation identity mismatch');
$turns=$db->table('aireception_agent_turns')->where('conversation_id',$c->id)->get();if(count($turns)<2)throw new RuntimeException('Missing real web turns');
foreach($turns as $turn){$usage=$db->table('aireception_local_usage')->where('business_id',$business)->where('request_key','conversation-turn-'.$turn->id)->first();if(!$usage||$usage->state!=='settled'||$usage->output_tokens<1)throw new RuntimeException('No settled real inference for web turn');}
if(!$db->table('aireception_events')->where('booking_id',$b->id)->where('action','confirmed_proposal')->exists())throw new RuntimeException('Missing explicit confirmation audit');
echo "PASS physical MySQL web booking, conversation identity, settled model usage and confirmation audit\n";
