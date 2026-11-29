<?php
namespace Modules\AiReception\Native;
require_once __DIR__.'/PreferenceText.php';
/** Conservative date/time extraction shared by selection and stale-proposal validation. */
final class TemporalSelection {
 public static function extract(string $text,string $today):array {
  $text=PreferenceText::affirmative(mb_strtolower($text,'UTF-8'));$changes=[];
  $date=new \DateTimeImmutable($today);
  // A day period is not a relative date: "viernes por la manana" remains Friday.
  $calendar=strtr($text,["\xC3\xB1"=>'n',"\xC3\xA9"=>'e',"\xC3\xA1"=>'a']);
  $calendar=preg_replace('/\b(?:por|en|de|durante)\s+la\s+manana\b/u',' ',$calendar);
  if(preg_match('/\b(\d{4})-(\d{1,2})-(\d{1,2})\b/u',$calendar,$m)){
   [$y,$mo,$d]=array_map('intval',array_slice($m,1));if(checkdate($mo,$d,$y))$changes['day']=sprintf('%04d-%02d-%02d',$y,$mo,$d);
  }elseif(preg_match('/\b(\d{1,2})\/(\d{1,2})\/(\d{4})\b/u',$calendar,$m)){
   // Explicit year and Peruvian day/month order; never guess a year for 11/12.
   [$d,$mo,$y]=array_map('intval',array_slice($m,1));if(checkdate($mo,$d,$y))$changes['day']=sprintf('%04d-%02d-%02d',$y,$mo,$d);
  }elseif(preg_match('/\bhoy\b|\besta manana\b/u',$calendar))$changes['day']=$date->format('Y-m-d');
  elseif(preg_match('/\bpasado manana\b/u',$calendar))$changes['day']=$date->modify('+2 days')->format('Y-m-d');
  elseif(preg_match('/\bmanana\b/u',$calendar))$changes['day']=$date->modify('+1 day')->format('Y-m-d');
  else foreach(['lunes'=>1,'martes'=>2,'miercoles'=>3,'jueves'=>4,'viernes'=>5,'sabado'=>6,'domingo'=>7] as $word=>$day)if(preg_match('/\b'.$word.'\b/u',$calendar)){$delta=($day-(int)$date->format('N')+7)%7;$changes['day']=$date->modify('+'.$delta.' days')->format('Y-m-d');break;}
  if(preg_match('/\b(1[0-2]|0?[1-9])(?::([0-5]\d))?\s*([ap])\.?\s*m\.?(?!\pL)/u',$text,$m)){
   $hour=(int)$m[1]%12+($m[3]==='p'?12:0);$changes['start']=sprintf('%02d:%02d',$hour,isset($m[2])&&$m[2]!==''?(int)$m[2]:0);
  }elseif(!preg_match('/(?<!\pL)[ap]\.?\s*m\.?(?!\pL)/u',$text)&&preg_match('/\b([01]?\d|2[0-3]):([0-5]\d)\b/u',$text,$m))$changes['start']=str_pad($m[1],2,'0',STR_PAD_LEFT).':'.$m[2];
  return $changes;
 }
}
