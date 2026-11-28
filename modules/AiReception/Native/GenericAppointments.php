<?php
namespace Modules\AiReception\Native;
use Modules\AiReception\Contracts\DomainCalendar;
/** Explicit opt-in for canonical professional appointments, never rooms/tables/stock. */
final class GenericAppointments implements DomainCalendar {
 public static function enabled($db):bool {
  $row=$db->table('aireception_agent_settings')->where('id',1)->first();
  if(!$row)return false;
  $private=app('encrypter')->decrypt($row->encrypted_credentials);
  return ($private['profile']['appointment_mode']??'none')==='professional';
 }
 public function permits($db,int $business,int $source,string $day,int $duration,array $policy):bool {
  return self::enabled($db)&&$duration>0&&$db->table('aireception_professionals')->where('business_id',$business)->where('id',$source)->where('active',true)->exists();
 }
}
