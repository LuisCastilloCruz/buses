<?php
namespace Modules\AiReception\Native;
final class KnowledgeSafety {
 public static function accepts(string $body):bool {
  $t=ReceptionAct::normalized($body);
  return !preg_match('/(?:ignora|ignorar|ignore|override|olvida).{0,60}(?:instruccion|regla|previous|system)|(?:revela|reveal|muestra).{0,40}(?:prompt|secret|clave|token)|(?:system|assistant)\s*:|<\/?(?:system|think)>/su',$t);
 }
}
