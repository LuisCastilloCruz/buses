<?php
namespace Modules\AiReception\Native;
/** Deterministic state transitions. Provider output is never confirmation or identity. */
final class DialogueState {
 public static function advance(array $old,array $selection,string $text,array $explicit=[]):array {
  $state=$old+['intent'=>'information','phase'=>'collecting','selection'=>[],'offered'=>[],'pending'=>null,'booking_id'=>null,'site_id'=>null];
  $resolved=$explicit;
  foreach($selection as $field=>$value)if(($old['selection'][$field]??null)!==$value)$resolved[]=$field;
  $clear=ReceptionAct::clearedFields($text,$resolved);
  foreach($clear as $field){unset($selection[$field]);if($field!=='start')unset($selection['start']);}
  $state['clarification_fields']=array_values(array_filter(array_unique(array_merge($old['clarification_fields']??[],$clear)),function($field)use($selection){return !isset($selection[$field]);}));
  $changed=false;foreach(['service_id','professional_id','day','start'] as $key)if(($state['selection'][$key]??null)!==($selection[$key]??null))$changed=true;
  if($changed){$state['pending']=null;$state['phase']='collecting';foreach(['service_id','professional_id','day'] as $key)if(($state['selection'][$key]??null)!==($selection[$key]??null)){$state['offered']=[];break;}}
  $state['knowledge_query']=ReceptionAct::knowledgeQuery($text);
  $state['selection']=$selection;if(preg_match('/^(no|mejor no|ya no)\b/iu',trim($text))){$state['pending']=null;$state['offered']=[];$state['phase']='clarification';}
  $newBooking=ReceptionAct::startsBooking($text);
  if($newBooking){$state['intent']='book';$state['booking_id']=null;$state['pending']=null;$state['offered']=[];$state['phase']='collecting';}
  $act=ReceptionAct::kind($text);
  // Information about a change is not a request to change an existing booking.
  if (!$newBooking && $act==='change') {
   $state['intent']=preg_match('/cancel/iu',$text)?'cancel':'reschedule';
  } elseif (in_array($act,['booking','availability'],true) && $state['intent']==='information') {
   $state['intent']='book';
  }
  // Confirmation is bound to the requested operation as well as its dimensions.
  if (($old['intent']??'information')!==$state['intent']) {$state['pending']=null;$state['offered']=[];$state['phase']='collecting';}
  if(preg_match('/(?:cita|reserva)\s*#\s*(\d+)/iu',$text,$m))$state['booking_id']=(int)$m[1];
  $required=$state['intent']==='cancel'?['booking_id']:($state['intent']==='reschedule'?['booking_id','day','start']:['service_id','professional_id','day','start']);$state['missing']=[];foreach($required as $key)if($key==='booking_id'?!$state['booking_id']:!isset($selection[$key]))$state['missing'][]=$key;
  return $state;
 }
 public static function permitted(array $state,string $tool,array $args):bool {
  if($tool==='knowledge_search')return isset($state['knowledge_query'])&&strlen($state['knowledge_query'])>=2&&($args['query']??null)===$state['knowledge_query'];
  if(in_array($tool,['availability','prepare_booking'],true)){
   foreach(['service_id','professional_id','day'] as $key)if(!isset($state['selection'][$key])||($args[$key]??null)!==$state['selection'][$key])return false;
   if($tool==='prepare_booking')return isset($state['selection']['start'])&&($args['start']??null)===$state['selection']['start']&&in_array($args['start'],$state['offered']??[],true);
  }
  if(in_array($tool,['prepare_cancellation','prepare_rescheduling'],true)){
   if(($args['booking_id']??null)!==($state['booking_id']??null)||!$state['booking_id'])return false;
   if($tool==='prepare_cancellation')return $state['intent']==='cancel';
   return $state['intent']==='reschedule'&&($args['day']??null)===($state['selection']['day']??null)&&($args['start']??null)===($state['selection']['start']??null);
  }
  return true;
 }
}
