<?php
namespace App\CoreFacturalo\Helpers\Xml;

class XmlFormat
{
    public static function format($xml, $formatOutput = TRUE, $declaration = TRUE)
    {
        $content = ($xml instanceof \SimpleXMLElement) ? $xml->asXML() : (string) $xml;
        $domDocument = SafeXml::document($content, false);
        if (!$domDocument) { throw new \InvalidArgumentException('Invalid or unsafe formatting XML.'); }
        $domDocument->formatOutput = (bool) $formatOutput;

        return (bool)$declaration ? $domDocument->saveXML() : $domDocument->saveXML($domDocument->documentElement);
    }
}