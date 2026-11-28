<?php
namespace Modules\AiReception\Native;
/** Only canonical active services and explicitly public commercial products. Never cost or stock promises. */
final class VerifiedCatalog {
 public function lines():array {
  $a=app(Access::class);$a->require('aireception','conversations');$db=app('db')->connection('tenant');$lines=[];
  $services=$db->table('aireception_services as s')->leftJoin('items as i','i.id','=','s.item_id')->where('s.business_id',$a->business())->where('s.active',true)->select('s.name','s.duration_minutes','i.sale_unit_price','i.currency_type_id')->limit(20)->get();
  foreach($services as $s)$lines[]=$s->name.' ('.$s->duration_minutes.' min)'.($s->sale_unit_price!==null?': '.number_format((float)$s->sale_unit_price,2).' '.$s->currency_type_id:': precio por confirmar');
  $profile=app(AgentSettings::class)->privateConfiguration()['profile']??[];
  if(($profile['catalog_products']??'none')==='public'){
   $q=$db->table('items')->where('item_type_id','01')->where('apply_store',true);
   if($db->getSchemaBuilder()->hasColumn('items','deleted_at'))$q->whereNull('deleted_at');
   foreach($q->select('description','sale_unit_price','currency_type_id')->orderBy('id')->limit(20)->get() as $p)$lines[]=$p->description.': '.number_format((float)$p->sale_unit_price,2).' '.$p->currency_type_id;
  }
  return $lines;
 }
}
