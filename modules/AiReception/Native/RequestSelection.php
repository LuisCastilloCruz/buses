<?php
namespace Modules\AiReception\Native;
require_once __DIR__.'/PreferenceText.php';
require_once __DIR__.'/TemporalSelection.php';
/** Conservative extraction of explicit preferences from tenant-owned catalogues. No booking authority. */
final class RequestSelection {
 public static function extract(string $text,array $services,array $professionals,string $today):array {
  $text=PreferenceText::affirmative(mb_strtolower($text,'UTF-8'));$changes=[];
  foreach(['service_id'=>$services,'professional_id'=>$professionals] as $field=>$rows){$matched=[];$exact=[];foreach($rows as $row){$row=(array)$row;$name=mb_strtolower($row['name'],'UTF-8');if(preg_match('/(?<!\pL)'.preg_quote($name,'/').'(?!\pL)/u',$text))$exact[]=(int)$row['id'];elseif($field==='professional_id'){preg_match_all('/\pL{3,}/u',$name,$parts);foreach($parts[0] as $part){if(in_array($part,['dra','doctor','doctora','licenciado','licenciada'],true))continue;if(preg_match('/(?<!\pL)'.preg_quote($part,'/').'(?!\pL)/u',$text)){$matched[]=(int)$row['id'];break;}}}}$matched=$exact?:$matched;if(count($matched)===1)$changes[$field]=$matched[0];}
  return array_merge($changes,TemporalSelection::extract($text,$today));
 }
}
