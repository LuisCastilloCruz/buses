<?php
require dirname(__DIR__).'/vendor/autoload.php';
class StoredObjectProbe { public static $woke = false; public function __wakeup(){self::$woke=true;} }
$n=0;
$valid=[['email'=>'fixture@example.invalid','name'=>'Ficticio','id'=>9]];
foreach ([null,'', 'broken', serialize(false),serialize('text'),serialize(new StoredObjectProbe),serialize([['email'=>new StoredObjectProbe]]),serialize([['email'=>'fixture@example.invalid','extra'=>new StoredObjectProbe]]),serialize([['other'=>'x']])] as $raw) {
 $person=new App\Models\Tenant\Person; $person->setOptionalEmail($raw);
 if($person->getOptionalEmailArray()!==[] || StoredObjectProbe::$woke)throw new RuntimeException('Unsafe stored email accepted'); $n++;
}
$person=new App\Models\Tenant\Person; $person->setOptionalEmailArray($valid);
if($person->getOptionalEmailArray()!==$valid)throw new RuntimeException('Legacy array changed');$n++;
echo 'PASS '.$n.' legacy storage checks; no object instantiated'.PHP_EOL;
