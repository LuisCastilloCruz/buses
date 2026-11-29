<?php
require __DIR__.'/../.ui-harness/test-bootstrap.php';
$ids=$db->table('aireception_professionals')->where('name','like','Profesional UI %')->pluck('id');
$bookings=$db->table('aireception_bookings')->whereIn('professional_id',$ids)->get();
if(!$bookings->count())throw new RuntimeException('No UI bookings found');
$allCancelled=$bookings->every(function($b){return $b->status==='cancelled';});
if(!$allCancelled)throw new RuntimeException('UI booking did not finish cancelled');
$events=$db->table('aireception_events')->whereIn('booking_id',$bookings->pluck('id'))->select('action')->get()->groupBy('action')->map->count();
if(!isset($events['book'],$events['reschedule'],$events['cancel']))throw new RuntimeException('Missing persisted UI event');
file_put_contents(dirname(__DIR__).'/.native-runtime/ui-evidence/mysql-ui.json',json_encode(['database_port'=>13339,'tenant'=>'dental','ui_bookings'=>$bookings->count(),'all_cancelled'=>$allCancelled,'events'=>$events],JSON_PRETTY_PRINT));
echo 'PASS direct MySQL: UI bookings cancelled, creation/rescheduling/cancellation audit persisted.'.PHP_EOL;
