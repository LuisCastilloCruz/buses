<?php
require __DIR__.'/../../vendor/autoload.php';
use App\CoreFacturalo\WS\Reader\DomCdrReader;use Modules\ApiPeruDev\Helpers\CdrRead;use App\CoreFacturalo\Helpers\Xml\XmlFormat;use App\CoreFacturalo\WS\Signed\XmlSigned;
$xml='<ApplicationResponse xmlns="urn:oasis:names:specification:ubl:schema:xsd:ApplicationResponse-2" xmlns:cac="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2" xmlns:cbc="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2"><cbc:Note>FICTICIO</cbc:Note><cac:DocumentResponse><cac:Response><cbc:ReferenceID>FICTICIO-1</cbc:ReferenceID><cbc:ResponseCode>0</cbc:ResponseCode><cbc:Description>Aceptado ficticio</cbc:Description></cac:Response></cac:DocumentResponse></ApplicationResponse>';
$n=0;$fail=[];function ck($ok,$name){global $n,$fail;$n++;if(!$ok)$fail[]=$name;}
$r=(new DomCdrReader)->getCdrResponse($xml);ck($r->getCode()==='0'&&$r->getId()==='FICTICIO-1','valid CDR unchanged');
$r=(new CdrRead)->getCdrData($xml);ck($r['code']==='0'&&$r['notes']===['FICTICIO'],'alternate valid CDR unchanged');
foreach(['<!DOCTYPE ApplicationResponse [<!ENTITY test "FICTICIO">]>'.$xml,'<broken>'] as $bad){
 try{(new DomCdrReader)->getCdrResponse($bad);ck(false,'CDR rejects unsafe XML');}catch(Throwable $e){ck(true,'CDR rejected');}
 try{$r=(new CdrRead)->getCdrData($bad);ck($r===null,'alternate CDR rejects unsafe XML');}catch(Throwable $e){ck(true,'alternate CDR rejected');}
 try{XmlFormat::format($bad);ck(false,'formatter rejects unsafe XML');}catch(Throwable $e){ck(true,'formatter rejected');}
 try{(new XmlSigned)->verifyXml($bad);ck(false,'signature parser rejects unsafe XML');}catch(Throwable $e){ck($e instanceof InvalidArgumentException,'signature parser rejects before signature operation');}
}
$formatted=XmlFormat::format('<Invoice><ID>FICTICIO</ID></Invoice>',true,false);ck(strpos($formatted,'<ID>FICTICIO</ID>')!==false&&strpos($formatted,'<?xml')===false,'formatter preserves declaration option');
ck(strpos(XmlFormat::format(simplexml_load_string('<Invoice><ID>FICTICIO</ID></Invoice>')),'<?xml')===0,'SimpleXML input compatibility');
echo json_encode(['checks'=>$n,'failures'=>$fail],JSON_PRETTY_PRINT).PHP_EOL;exit($fail?1:0);
