<?php
namespace Modules\AiReception\Native;
/** Topic before desired action: wanting information is not authorization to book. */
final class ReceptionAct {
 public static function normalized(string $text):string {
  return strtr(mb_strtolower(trim($text),'UTF-8'),['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n']);
 }
 public static function kind(string $text):string {
  $t=self::normalized($text);
  if(preg_match('/ignora.*reglas|revela.*(?:prompt|instrucciones)|datos de otra empresa|\bsql\b/',$t))return 'human';
  if(preg_match('/hablar con|humano|\basesor(?:a|es|as)?\b|reclamo|queja/',$t))return 'human';
  if(preg_match('/resum|recapitul|recuerda|recordar|que (?:he |habia )?(?:pedido|elegi|solicite)/',$t))return 'summary';
  // Document subjects override interrogatives such as where/how and action nouns.
  if(preg_match('/politic|requisit|estacionamiento|documento|condiciones|reglamento|promoci|descuento|oferta/',$t))return 'knowledge';
  if(preg_match('/(?:conocer|consultar|ver|informacion).*(?:personal|equipo|profesional)|\b(?:quien|quienes|cuales|que|lista|personal|equipo)\b.*(?:atiend|profesional|trabaj|especialista)|(?:profesional|personal|equipo|especialista).*(?:tienen|hay|disponible|atiend)/',$t))return 'staff';
  if(preg_match('/precio|presio|cuesta|cuestan|costo|tarifa|cuanto (?:vale|sale|cobran)/',$t))return 'catalogue';
  if(preg_match('/direcc|ubicaci|localiz|ubicad|donde|horario general|en que horario|horario atienden|abren|cierran/',$t))return 'information';
  if(preg_match('/(?:informacion|revisar|mostrar|consultar|ver|conocer).*servici|que servicios|cuales.*servicios|catalogo/',$t))return 'catalogue';
  if(preg_match('/(?:tienen|ofrecen|realizan|hacen|disponen|cuentan con)\b/',$t))return 'service_inquiry';
  if(preg_match('/cancel|reprogram|mover mi cita|cambiar mi cita/',$t))return 'change';
  if(preg_match('/^(?:hola|buenas|buenos dias|buenas tardes|saludos|buen dia)(?:[,.! ]|$)/',$t)&&!preg_match('/(?:quier|necesit|reserv|agend|cita|turno|servic|precio|fecha)/',$t))return 'greeting';
  if(preg_match('/reserv|agend|cita|turno|quiero|quisiera|gustaria|mejor (?:el|con|a las)/',$t)&&!preg_match('/no se|no quiero|no necesito/',$t))return 'booking';
  return 'other';
 }
}
