<?php
require __DIR__.'/../../vendor/autoload.php';
$config=dirname(PHP_BINARY).'/extras/ssl/openssl.cnf';$options=['private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA,'digest_alg'=>'sha256'];if(is_file($config))$options['config']=$config;
$key=openssl_pkey_new($options);if(!$key)throw new RuntimeException('Ephemeral test key unavailable');
$csr=openssl_csr_new(['commonName'=>'FICTITIOUS LOCAL TEST ONLY','countryName'=>'PE'],$key,$options);$cert=openssl_csr_sign($csr,null,$key,1,$options);if(!$cert)throw new RuntimeException('Ephemeral test certificate unavailable');
openssl_pkey_export($key,$private,null,$options);openssl_x509_export($cert,$public);
$signer=new App\CoreFacturalo\WS\Signed\XmlSigned;$signer->setCertificate($private.$public);
$xml='<Invoice xmlns:ext="urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2"><ext:UBLExtensions><ext:UBLExtension><ext:ExtensionContent/></ext:UBLExtension></ext:UBLExtensions><ID>FICTICIO-NO-FISCAL</ID></Invoice>';
$signed=$signer->signXml($xml);if(!(new App\CoreFacturalo\WS\Signed\XmlSigned)->verifyXml($signed))throw new RuntimeException('Fictional signature did not verify');
if((new App\CoreFacturalo\WS\Signed\XmlSigned)->verifyXml(str_replace('FICTICIO-NO-FISCAL','FICTICIO-ALTERADO',$signed)))throw new RuntimeException('Tampering accepted');
try{$signer->signXml('<!DOCTYPE Invoice><Invoice/>');throw new RuntimeException('DTD accepted by signing');}catch(InvalidArgumentException $e){}
unset($private,$public,$signed,$key,$cert,$csr,$signer);
echo "PASS 3 non-fiscal signature checks; ephemeral certificate, no files or external calls\n";
