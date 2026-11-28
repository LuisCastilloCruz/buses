<?php
require dirname(__DIR__).'/vendor/autoload.php';
use App\CoreFacturalo\Helpers\Xml\SafeXml;
use App\CoreFacturalo\Helpers\Xml\XmlHash;
$n=0;
foreach (['','<broken>', '<!DOCTYPE x [<!ENTITY e SYSTEM "file:///nonexistent-fixture">]><x>&e;</x>', '<!DOCTYPE x SYSTEM "http://127.0.0.1:9/fixture"><x/>'] as $xml) {
 if(SafeXml::document($xml)!==null)throw new RuntimeException('Unsafe XML accepted');$n++;
}
$xml='<Invoice xmlns:ext="'.XmlHash::EXT_NAMESPACE.'" xmlns:ds="'.XmlHash::DS_NAMESPACE.'"><ext:UBLExtensions><ext:UBLExtension><ext:ExtensionContent><ds:Signature><ds:SignedInfo><ds:Reference><ds:DigestValue>FICTIONAL_DIGEST</ds:DigestValue></ds:Reference></ds:SignedInfo></ds:Signature></ext:ExtensionContent></ext:UBLExtension></ext:UBLExtensions></Invoice>';
$h=new XmlHash;if($h->getHashSign($xml)!=='FICTIONAL_DIGEST')throw new RuntimeException('UBL digest regression');$n++;
if($h->getHashSignFromFile('http://127.0.0.1:9/fixture')!=='')throw new RuntimeException('URL file accepted');$n++;
$before=libxml_use_internal_errors();SafeXml::document('<bad>');if(!SafeXml::document('<Invoice><ID>FICTICIO</ID></Invoice>')||libxml_use_internal_errors()!==$before)throw new RuntimeException('Parser state leaked');$n++;
$c=new App\Http\Controllers\Tenant\PurchaseController;
if($c->XMLtoArray('<bad>')!==[] || !$c->XMLtoArray('<Invoice><ID>FICTICIO</ID></Invoice>'))throw new RuntimeException('Purchase parser regression');$n++;
echo 'PASS '.$n.' non-fiscal XML security and compatibility checks'.PHP_EOL;
