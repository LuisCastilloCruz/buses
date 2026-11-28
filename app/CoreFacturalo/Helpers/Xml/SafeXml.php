<?php
namespace App\CoreFacturalo\Helpers\Xml;
/** UBL/CDR inputs do not need DTDs, external entities or remote resources. */
final class SafeXml {
 public static function document(string $xml, bool $preserveWhitespace=true): ?\DOMDocument {
  if ($xml === '' || preg_match('/<!\s*(?:DOCTYPE|ENTITY)\b/i', $xml)) return null;
  $previous=libxml_use_internal_errors(true);
  try {
   libxml_clear_errors();
   $doc=new \DOMDocument('1.0','UTF-8');
   $doc->preserveWhiteSpace=$preserveWhitespace;
   $doc->resolveExternals=false; $doc->substituteEntities=false;
   if (!$doc->loadXML($xml, LIBXML_NONET) || $doc->doctype !== null) return null;
   return $doc;
  } finally { libxml_clear_errors(); libxml_use_internal_errors($previous); }
 }
}
