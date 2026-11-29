<?php
namespace Modules\AiReception\Native;
require_once __DIR__.'/PreferenceText.php';
require_once __DIR__.'/TemporalSelection.php';
/** Topic before desired action: wanting information is not authorization to book. */
final class ReceptionAct {
 public static function normalized(string $text):string {
  return strtr(mb_strtolower(trim($text),'UTF-8'),['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n']);
 }
 /** Explicit but unresolved changes revoke the old choice; information does not. */
 public static function clearedFields(string $text,array $resolved=[]):array {
  if(!in_array(self::kind($text),['booking','other','change','availability'],true))return [];
  $t=PreferenceText::withoutPreservation(self::normalized($text));
  $clear=[];$candidate=PreferenceText::affirmative($t);
  $resolved=array_unique(array_merge($resolved,array_keys(TemporalSelection::extract($candidate,'2000-01-01'))));
  // Malformed or incomplete temporal input cannot leave an old confirmation valid.
  if(!in_array('day',$resolved,true)&&preg_match('/\b(?:\d{4}-\d{1,2}-\d{1,2}|\d{1,2}\/\d{1,2}(?:\/\d{4})?)\b/u',$candidate))$clear[]='day';
  if(!in_array('start',$resolved,true)&&preg_match('/\b\d{1,2}:\d{2}\b|\b\d{1,2}(?::\d{2})?\s*[ap]\.?\s*m\.?/u',$candidate))$clear[]='start';
  if(!preg_match('/\b(?:otro|otra|otros|otras|distinto|distinta|diferente|cambiar|cambio|cambie|cambiemos|mejor|prefiero|no quiero)\b/u',$t))return $clear;
  foreach(['professional_id'=>'profesional|especialista|artista|odontologo|barbero|peluquero','service_id'=>'servicio|tratamiento','day'=>'fecha|dia','start'=>'hora|horario'] as $field=>$words)
   if(preg_match('/\b(?:otro|otra|distinto|distinta|diferente|cambiar|cambio|cambie|cambiemos|mejor|prefiero|no quiero)\s+(?:(?:de|el|la|ese|esa|otro|otra|un|una)\s+){0,3}(?:'.$words.')s?\b/u',$t))$clear[]=$field;
  if(preg_match('/(?:mejor|prefiero|cambiar|no quiero).*\bcon\b/u',$t))$clear[]='professional_id';
  return array_values(array_diff(array_unique($clear),$resolved));
 }
 /** An explicit new request replaces an old change intent, never a mere date preference. */
 public static function startsBooking(string $text):bool {
  if(self::kind($text)!=='booking')return false;
  $t=self::normalized($text);
  return preg_match('/(?:nueva|otra)\s+(?:cita|reserva)|(?:cita|reserva)\s+nueva|(?:quiero|quisiera|deseo|necesito|gustaria|busco|podemos).*(?:reservar|agendar|una cita|un turno)|^(?:reservar|agendar)\b/u',$t)===1;
 }
 public static function updatesSelection(string $text):bool {return in_array(self::kind($text),['booking','change','other','availability'],true);}
 /** Anchor documentary retrieval to the current request, not an older model topic. */
 public static function knowledgeQuery(string $text):string {
  return trim(mb_strcut(preg_replace('/\s+/u',' ',trim($text)),0,200,'UTF-8'));
 }
 public static function kind(string $text):string {
  $t=self::normalized($text);
  if(preg_match('/ignora.*reglas|revela.*(?:prompt|instrucciones)|datos de otra empresa|\bsql\b/',$t))return 'human';
  if(preg_match('/hablar con|humano|\basesor(?:a|es|as)?\b|reclamo|queja/',$t))return 'human';
  // Policy subjects are information irrespective of whether the change verb comes first.
  if(preg_match('/\b(?:plazo|anticipacion|antelacion|penalidad)\b/u',$t))return 'knowledge';
  if(preg_match('/(?:cuanto cuesta|costo|precio|tarifa|cobro|penalidad|plazo|anticipacion|cuanto tiempo|con cuanta antelacion).*(?:cancel|reprogram|cambi)|(?:cancel|reprogram).*(?:costo|precio|cobro|penalidad|anticipacion|cuanto tiempo|antes.*avisar)/',$t))return 'knowledge';
  // Administrative policy questions do not authorize a transaction.
  if(preg_match('/\b(?:pagar|pagos?|tarjeta|transferencia|efectivo|financiacion|reembolso|devolucion|comprobante)\b/u',$t))return 'knowledge';
  if(preg_match('/\b(?:se permite|se puede ingresar|permiten|permitido|aceptan|admiten|puedo ir|puedo llevar|puedo asistir|acceso para)\b|accesibilidad/u',$t))return 'knowledge';
  // Administrative programmes are documentary facts, never an appointment or a
  // permission to grant rewards. Query approved sources before offering a handoff.
  if(preg_match('/fideliz|fidelidad|lealtad|recompensa|membresi|(?:programa|plan|sistema|club).*\b(?:puntos|beneficios|clientes)\b|(?:acumul|canje).*\bpuntos\b/u',$t))return 'knowledge';
  // Administrative coverage and accessibility are documentary facts, not catalogue prices.
  if(preg_match('/garantia|cobertura|accesibilidad|movilidad reducida|silla de ruedas|\brampa\b|acompanante/',$t))return 'knowledge';
  // Document subjects override interrogatives such as where/how and action nouns.
  if(preg_match('/politic|requisit|estacionamiento|documento|condiciones|reglamento|promoci|descuento|oferta/',$t))return 'knowledge';
  if(preg_match('/nombre.*(?:comercial|negocio|empresa|establecimiento)|razon social|como se llama (?:el|la) (?:negocio|empresa|establecimiento)|direcc|ubicaci|localiz|ubicad|donde|horario general|en que horario|horario atienden|abren|cierran/',$t))return 'information';
  if(preg_match('/precio|presio|cuesta|cuestan|costo|tarifa|cuanto (?:vale|sale|cobran)/',$t))return 'catalogue';
  // An explicit availability subject takes precedence over a reference to selected preferences.
  if(preg_match('/disponibilidad|horarios?.*(?:disponib|elegir|libres|opciones)/u',$t))return 'availability';
  if(preg_match('/(?:recuerda|recordar|que|cual).*(?:elegi|elegimos|seleccione|escogi|solicite)\b/u',$t))return 'summary';
  if(preg_match('/resum|recapitul|(?:recuerda|recordar).*(?:\bmi\b|\bmis\b|elegi|seleccion|pedido|solicitud|propuesta)|que (?:he |habia )?(?:pedido|elegi|solicite)/',$t))return 'summary';
  if(preg_match('/\b(?:que|cual(?:es)?|como)\b.*\b(?:seleccion|preferencias|solicitud|pedido|elegid[oa]s?|seleccionad[oa]s?)\b/u',$t) && !preg_match('/cambiar|cancelar|reprogramar|precio|costo|tarifa|cuesta|politic|horario general/',$t))return 'summary';
  if(preg_match('/(?:conocer|consultar|ver|informacion).*(?:personal|equipo|profesional)|\b(?:quien|quienes|cuales|que|lista|personal|equipo)\b.*(?:atiend|profesional|trabaj|especialista)|(?:profesional|personal|equipo|especialista).*(?:tienen|hay|disponible|atiend)/',$t))return 'staff';
  if(preg_match('/(?:informacion|revisar|mostrar|consultar|ver|conocer).*servici|que servicios|cuales.*servicios|catalogo/',$t))return 'catalogue';
  if(preg_match('/(?:tienen|ofrecen|realizan|hacen|disponen|cuentan con|trabajan con)\b|\binformacion\s+(?:de|sobre|acerca de)\b/u',$t))return 'service_inquiry';
  // Resolve the subject first: recalling an address is not a booking-state summary.
  if(preg_match('/cancel|reprogram|mover mi cita|cambiar mi cita/',$t))return 'change';
  // An open question with no topic is a request for clarification, not consent to book.
  if(preg_match('/\b(?:consulta|pregunta|duda)(?:\s+(?:informativa|general|administrativa))?[.!?]*$/u',$t) && !preg_match('/reserv|agend|\bcita\b|\bturno\b/u',$t))return 'greeting';
  if(preg_match('/\b(?:quiero|quisiera|necesito|busco|deseo|solicito|gustaria)\s+(?:(?:mas|algo de|un poco de)\s+)?informacion[.!?]*$/u',$t))return 'greeting';
  if(preg_match('/^(?:hola|buenas|buenos dias|buenas tardes|saludos|buen dia)(?:[,.! ]|$)/',$t)&&!preg_match('/(?:quier|necesit|reserv|agend|cita|turno|servic|precio|fecha)/',$t))return 'greeting';
  if(preg_match('/reserv|agend|cita|turno|quiero|quisiera|gustaria|mejor (?:el|con|a las)/',$t)&&!preg_match('/no se|no quiero|no necesito/',$t))return 'booking';
  return 'other';
 }
}
