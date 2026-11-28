<?php
namespace Modules\AiReception\Native;
/** Scope negative preferences to their clause; a rejection is never a positive choice. */
final class PreferenceText {
 public static function affirmative(string $text):string {
  if(preg_match('/\bno\s+solo\b/u',$text))return ''; // ambiguous contrast requires clarification
  return preg_replace('/\b(?:no|sin|excepto|ni)\b.*?(?=[,;.!?]|\b(?:pero|mejor|prefiero|en cambio)\b|$)/u',' ',$text);
 }
 public static function withoutPreservation(string $text):string {
  return preg_replace('/\bsin\s+(?:cambiar|modificar|alterar|mover|variar)\b.*?(?=[,;.!?]|\b(?:pero|mejor|prefiero|en cambio)\b|$)/u',' ',$text);
 }
}
