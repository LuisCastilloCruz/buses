# Correcciones en curso

Baseline real168/196 reproducido. Clasificacion informativa antes de acciones; personal separado; consulta especifica de servicio usa coincidencia de catalogo actual. No nombres de negocios ni precios en el clasificador.

Primer test de presentacion fallo por un payload parcial de booking sin status. Causa: asumir que todo resultado incluia campos completos. Corregido: transformar solo un booking completo; preservar respuestas parciales verificadas. No se cambio la expectativa del test.

E2E generico fallo: personalizado coincidia con personal, y Profesional formaba parte del nombre. Causa: limites de palabra ausentes en tema de personal. Correccion de token completo, regresion con entidades reales ficticias y repeticion E2E. Calidad500A queda asociada a su hash anterior; nueva muestra requerida.

## Semantic state corrections after independent B
B scored480/500 (96%), but dental and Tattoo44/50 (88%); not accepted. Information about rescheduling incorrectly set reschedule intent, single-digit ISO days were ignored, and known selection changes left unrelated tools exposed. State now uses semantic topic before operation, dates normalize only after checkdate, known booking changes expose the actual next step. Greeting-only inputs expose greeting alone. Regression:54 semantic/presentation assertions,15 state assertions,13 policy assertions,2 new-request assertions passed. Real model regression remains in progress at this checkpoint.

## Fourth company local mapping
The gateway channel was added but the application's private tenant/channel map was not. Sync now persists both while preserving activation state. Native E2E and live HTTP integration must be repeated before marking verified.


## D: horario, plazo y nueva solicitud

D independiente completo: 475/500 (95%), minimo por giro 94%. Se conservaron 25 fallos. Regla de personal capturaba preguntas de horario; consulta temporal de cancelacion se interpretaba como accion; una peticion nueva podia conservar cancelacion anterior. Reproduccion deterministica: 6 fallos en 9 controles. Correccion: precedencia del tema informativo y transicion explicita de nueva reserva que revoca identidad/token antiguos, sin alterar una simple preferencia durante reprogramacion. Reintento: 9/9; regresiones de estado, perfil y permisos aprobadas. Repeticion real D completada:500/500 como regresion conocida.

## Formulario nativo completo

Chrome y HTTP reprodujeron HTTP422 al guardar el agente. Laravel convierte campos vacios en null; el validador de perfil solo admitia cadenas. Ahora solo los textos opcionales conocidos normalizan null a cadena vacia. Enums, arrays, campos desconocidos y secretos siguen rechazados. Prueba5/5, perfil14controles y flujo Chrome7controles con reserva real aprobados. MySQL verifico cita, consumo de Ollama y auditoria. El primer fallo de Chrome fue ademas un selector del test que enviaba logout: se corrigio el selector al formulario del modo, sin cambiar autenticacion.

## Lectores XML adicionales

Reproduccion: seis fallos en doce controles de CDR/formato/firma (DTD aceptado y errores no controlados). Se reutilizo SafeXml en DomCdrReader, ApiPeruDev CdrRead, XmlFormat y entrada de XmlSigned. Reintento12/12 y suite XML previa8/8. Firma no fiscal real con certificado efimero:3/3 (verificacion, alteracion rechazada, DTD rechazado). Ningun certificado historico utilizado, ninguna llamada SUNAT. Esto no elimina los avisos de dependencias ni certifica todos los formatos fiscales.


## Worker privado: cobertura de transporte real local

Se agrego una prueba de HTTPS real en loopback con certificado efimero fijado, usando el cliente privado y el handler real del gateway. Comprueba rechazo de certificado no confiable y tenant ajeno, idempotencia de enqueue, cierre de conexion, reapertura del almacenamiento cifrado y envio del resultado persistido sin repetir inferencia. Aprobada. El proveedor de esta prueba es simulado; no acredita VPS real ni despliegue.

## Confirmacion obsoleta al cambiar de operacion
Reproduccion: 2/3 verificaciones unitarias fallaban; MySQL conservaba el token al pasar de reservar a cancelar. DialogueState ahora revoca propuesta y horarios al cambiar la intencion. Resultado: 3/3 unidad, 4/4 MySQL, 15/15 estado y 54/54 semantica. E2E dental ampliado: 36/36 con Ollama real, token anterior rechazado y cero citas indebidas. No se redujo la autenticacion.

## Consulta del estado elegido
La evaluacion E obtuvo 505/510; cinco preguntas sobre la seleccion no exponian resumen. Se reconoce la interrogacion de preferencias/seleccion, excluyendo acciones, precios y politicas. La nueva regresion detecto ademas el plural interrogativo; corregido y 7/7 aprobadas. Evaluacion independiente posterior aun pendiente.

## Worker privado: contexto configurado
La prueba CLI real por HTTPS local fallo antes de inferir: el ejecutable imponia 2048 aunque el trabajo autorizado solicitaba 4096. Ahora valida y respeta context=2048/4096, por defecto4096; guardas de memoria intactas. Reintento real aprobado, con desconexion y recuperacion del resultado persistido; cuatro regresiones del protocolo aprobadas. Evidencia PRIVATE_WORKER_REAL.json. No equivale a conectar un VPS.

## Informacion frente a eleccion, y argumentos obsoletos
La muestra F se interrumpio conservando turnos y expectativas tras reproducir en MySQL que una pregunta de precio de otro servicio reemplazaba el servicio elegido. La transaccion de reproduccion se revirtio. ConversationMemory ahora conserva elecciones ante actos informativos; la extraccion de menciones sigue disponible para consultar catalogos, sin convertir una pregunta en una eleccion. ReceptionTools restringe cada argumento transaccional al valor vigente verificado mediante enum; el backend sigue comprobando igualdad, autorizacion y disponibilidad. Se corrigio tambien la precedencia de plazos/anticipacion y de informacion sobre un servicio. Regresion MySQL aprobada, ocho restricciones nuevas,15estado,54semantica y4politicas aprobadas. Falta evaluacion independiente posterior.

## Guarda de recursos omitida por el proveedor
La opcion resourceGuard se almacenaba pero nunca se invocaba. La prueba nueva fallo (0invocaciones) antes del cambio. Ahora se ejecuta dentro de la seccion protegida antes de la llamada HTTP; fallo libera busy y no envia inferencia. El worker deja de exigir RAM de inferencia para enviar un acuse ya persistido; toda inferencia conserva la guarda cold3,25GiB/warm2,3GiB.14regresiones pasaron. No se bajaron los umbrales. El gateway propio fue reiniciado y Dental aprobo39comprobaciones E2E reales con esta guarda activa y keepAlive=0.

## Fixture de desactivacion local
La suite de persistencia fallo al asumir que Ollama global estaba desactivado, mientras la autorizacion local temporal estaba activa. El test ahora establece explicitamente false para probar el rechazo, comprueba cero llamadas al transporte y restaura el valor anterior en finally. Se mantuvo la proteccion de producto. Reintento:20controles de persistencia y33por cada flujo Tattoo/Dental aprobados. La concurrencia posterior aprobo2/5/10/25;50 se bloqueo por recursos. Commit0813431a.

## Consulta abierta e indice documental
F completo como regresion:495/500, cinco derivaciones innecesarias ante consulta informativa abierta. Reproduccion:6fallos/12controles, porque un verbo de deseo se interpretaba como reserva sin objeto transaccional. Ahora las preguntas generales sin tema piden aclaracion mediante la capacidad existente de saludo; las consultas especificas mantienen su ruta. Reintento deterministico12/12; repeticion Ollama de20aperturas20/20, incluyendo los cinco fallos exactos.

RAG real MySQL:2fallos/3controles (tilde y palabra comun). La busqueda normaliza tildes y excluye palabras funcionales; conserva texto original y contratos de terms(). Los indices previos se recalculan en memoria sin escritura; guardar contenido igual permite reindexar sin crear una version documental ficticia. Reintento8/8 (incluida validacion de titulos), persistencia20/20 y suite nativa13/13. Se conservaron las reproducciones en REGRESSIONS_BEFORE.json.

Los titulos documentales admitian instrucciones y cadenas con formato de clave aunque el cuerpo estuviera protegido:2fallos/8controles. Se aplican ahora a titulo+cuerpo las validaciones existentes. Reintento8/8 y suites20/20+13/13 aprobadas. No se publican valores secretos; los probes son ficticios.

Reanudacion del evaluador: dos procesos reales Ollama,3turnos iniciales y22nuevas inferencias,25/25correctos, prefijo identico. Los guardas unitarios de reanudacion/estres aprobaron6pruebas. No acredita recuperacion de una reserva por si mismo; esa cobertura corresponde al E2E/MySQL separado.

## Correcciones posteriores a G independiente (413/500; no aprobado)

La negacion global descartaba tambien entidades afirmativas; `sin cambiar la fecha` invalidaba la fecha. Reproduccion:15 fallos/21 controles y fallo MySQL con perdida de profesional y fecha. `PreferenceText` limita la negacion a su clausula y separa las instrucciones de conservar dimensiones. Reintento:21/21 y memoria MySQL correcta, con rollback de los fixtures.

Las preguntas administrativas sobre pagos/admisiones y condiciones de cancelacion no autorizan cambios. El tema informativo precede a la solicitud de resumen; una preferencia pendiente no oculta una solicitud de cancelar una cita existente. Una primera reordenacion fallo `memory-question.php`; se corrigio y la suite smoke completa paso14etapas.

Consulta de disponibilidad:6 fallos/7 controles por herramientas demasiado amplias; ahora7/7. No se ofrece preparar una cita al preguntar por horarios, ni elegir hora antes de conocer servicio/profesional/fecha. Los giros sin agenda derivan. Las expectativas se mantuvieron. G500 se repite como regresion conocida; aun falta una nueva evaluacion independiente.


## Recuperacion de acuse local y cambio de mes (098e46ff)
Dos reproducciones MySQL fallaban:409 ante una respuesta ya persistida por el gateway, y dos cuotas/llamadas al cambiar el periodo. LocalResponses busca la clave en todos los periodos bajo el bloqueo de empresa, mantiene hash ligado al actor y recupera pending mediante la misma solicitud autenticada. Dos regresiones con rollback aprobadas. Una prueba con Ollama/gateway/MySQL reales perdio deliberadamente el acuse:dos HTTP, una inferencia, una cuota, replay igual y payload cambiado rechazado. No permite reintentar un POST externo incierto. Ver NATIVE_RECOVERY_BEFORE/REAL.json.

## Admisiones rechazadas por memoria (098e46ff)
Dos E2E se detuvieron en Tattoo tras15comprobaciones. Diagnostico nuevo persistido:resource_guard antes de I/O. La reconstruccion exacta por hash produjo disponibilidad correcta; no se atribuye el fallo al idioma/modelo. La guarda conserva cold3,25GiB y warm2,3GiB. El error tipado anterior a I/O ahora deja local_deferred, libera cuota del gateway y permite misma clave tras recuperarse. Timeouts/respuestas inciertas siguen unknown, sin duplicacion automatica.19pruebas relacionadas aprobadas. Configuracion privada de laboratorio keep_alive=0; repeticion E2E en curso, mayor latencia no ocultada. Ver NATIVE_INFERENCE_TRANSIENT.json.

## Consultas de fidelizacion y fechas explicitas (continuacion posterior a H)
H independiente, congelado en 098e46ff, obtuvo496/500(99,2%), minimo98% por giro. Los cuatro errores fueron derivaciones ante una consulta de programa de puntos. No hubo aprobacion humana de naturalidad. Una categoria administrativa general (programas, lealtad, recompensas, membresias) dirige a fuentes verificadas; no inventa beneficios. Reproduccion administrativa12fallos/18; regresion18/18 y H conocido500/500. H repetido ya no es independiente.

TemporalSelection separa periodo del dia de fecha relativa y convierte AM/PM. Antes:7/14fallos; ampliacion11/20fallos. Ahora27controles deterministas pasan. Una fecha invalida borra dia/hora, conserva servicio/profesional e invalida confirmacion antigua. Regresion MySQL7/7. La primera suite general detecto doble carga de RequestSelection; se extrajo el helper compartido y se repitio smoke16etapas correctamente. Fallos originales conservados en NATURAL_TIME_BEFORE y NATURAL_TIME_EXTENDED_BEFORE.

## Politica privada de retencion entre arranques y canales
El sincronizador del cuarto tenant reemplazaba la politica configurada y el gateway reutilizaba proveedor solo por nombre del modelo. Reproduccion gateway6/7: canal keepAlive2m heredaba0 de otro. Ahora la clave incluye modelo/retencion y la configuracion se fusiona conservando limites, desactivacion y opciones verificadas. Seis controles de configuracion y ocho gateway/concurrencia pasaron. No se modificaron configuraciones globales de Ollama ni guardas de RAM.


## I independiente:466/500, umbral no aprobado

Los181archivos sellados se mantuvieron intactos hasta completar la muestra.34desvios:garantias/accesibilidad/fidelidad sin clasificacion administrativa suficiente;consulta de disponibilidad confundida con resumen por la palabra seleccion;una busqueda copio el tema documental anterior. Reproduccion27controles,16fallos. La prioridad del sujeto disponibilidad precede al resumen; las categorias administrativas consultan fuentes; el esquema yDialogueState vinculan knowledge_search a la pregunta vigente, normalizada ylimitada200bytesUTF8. El backend rechaza argumentos con otro tema.31controles pasan y7MySQL comprueban estado cifrado,fuente correcta yconservacion de preferencias.

Durante la edicion se introdujo una conversion CP1252 indebida en dos archivos. Se detecto en eldiff antes depublicar. Se detuvo solo el evaluador propio:47turnos parciales conservados, no aprobados. Una regresion nueva reprodujo5mensajes con tildes alterados. Se corrigio la lectura/escrituraUTF8 y5/5pasaron;las diferencias finales solo contienen el cambio funcional previsto. No se modificaron otras aplicaciones ni datos nativos. Repeticion completa I en curso, intento i-after-current-question-utf8.


## Limite clinico expuesto y nombre comercial
La regresion conocida posterior a I detecto que la herramienta documental, ahora mas restringida en argumentos, atraia peticiones clinicas y preguntas de nombre comercial. Los coordinadores nativos ya tenian un corte clinico antes del proveedor, pero la exposicion de herramientas no repetia ese control. Se agrego esa defensa y se amplio la variante sangra/sangrando del detector. La informacion de nombre comercial/razon social se obtiene del negocio, no de documentos generales. Prueba inicial:8fallos/9; primera correccion dejo1fallo de conjugacion; final9/9. Smoke19etapas aprobado. Integracion MySQL nueva preparada, aun sin ejecutar mientras la base propia esta pausada.

## Fixture de saludos y recursos
El fixture de evaluacion repetia Hola despues del primer turno, a diferencia del backend nativo. Regresion3/4 antes,4/4 despues; equivalencia nativa6/6. No se cambiaron expectativas de no repetir saludos. Un intento de regresion se detuvo por recursos tras12/12turnos, sin enviar la solicitud siguiente. El wrapper de evaluacion ahora puede pausar solo MySQL13329 verificado, ejecutar fixtures que no usan base y reanudarlo en finally. Una interrupcion deliberada de su evaluador ya comprobo la reanudacion. Los umbrales de RAM permanecen intactos. No se detuvieron servicios de otras versiones.


## Complete change exposed unrelated tools (real Tattoo E2E)
The 21:09 run passed Dental42 and Tattoo25 checks, then selected availability for an explicit rescheduling request with booking/date/time. No false confirmation or unauthorized write occurred. The allowed tool set still exposed nine alternatives. Restrict complete explicit changes to their authorized draft tool; all existing ownership, availability, version and explicit confirmation checks remain in BookingProposals. New `change-tool-selection.php` failed3/7 before, passed7/7 after. Smoke20stages passed. Same real Tattoo E2E now42/42, Dental42/42; generic and queue repetition in progress. Original failure retained. J independent has not run.
