# Resultados ejecutados en finish-local

No se atribuyen a esta rama pruebas de versiones anteriores sin repetirlas. Esta tabla no certifica despliegue, calidad humana ni conexion externa.

| Suite | Ejecucion y alcance | Resultado |
|---|---|---|
| Regresion semantica inicial |196 turnos reales, conjunto conocido|196/196 despues de correcciones|
| Independiente B|500 turnos reales|480/500; Dental yTattoo88%, no aprobado por giro|
| B como regresion|Mismos casos tras correccion|500/500; no independiente|
| Independiente D|500 turnos reales|475/500; minimo94% por giro|
| D como regresion|Mismos casos tras correccion|500/500; no independiente|
| Independiente E|510 turnos reales|505/510; minimo98,039%; cinco fallos de resumen conservados|
| Independiente F|137 turnos del reintento conservados|127/137; interrumpido al reproducir un defecto de memoria. Regresion completa posterior495/500; no independiente|
| Independiente G|500 turnos congelados|413/500; no aprobado. Regresion posterior500/500|
| Independiente H|500 turnos nuevos, codigo098e46ff sellado|496/500(99,2%), minimo98% por giro. Regresion posterior500/500|
| Independiente I|500 turnos nuevos, codigo ba2900ab sellado|466/500(93,2%), no aprobado; 181 hashes verificados intactos|
| Regresion I posterior|Mismos 500 casos tras correccion|En ejecucion; no es muestra independiente|
| E2E nativo ampliado|Ollama real, gateway, BookingService, MySQL y outbox simulada|39/39 Dental,39/39 Tattoo,39/39 generico; Dental repetido tras activar guarda real de recursos|
| Confirmacion obsoleta|3unidad+4MySQL; cambio de operacion invalida token|Aprobado; cero citas durante rechazo|
| Estado y topicos|15estado,54semantica,7preguntas de memoria|Aprobado|
| Smoke maestro actual|17etapas, preflight, contratosTLS y fixtures, PHP y gateway|17aprobadas en finish-validation-20261128-200455|
| Chrome conversacion nativa|Login original, formulario completo, propuesta, confirmacion y calendario|7aprobadas; persistencia MySQL adicional verificada|
| MySQL concurrencia|7escenarios; generico2/5/10competidores|Una cita fisica por horario; conflictos controlados|
| Laravel/persistencia|13controles nativos,20persistencia;12suites profundas|Exit0; alcance detallado en logs privados|
| Flujos simulados|Tattoo yDental33cada uno; HTTP3etapas,10webhooks firmados|Aprobado; no Meta real|
| Audio|FFmpeg real OGG/Opus,5comprobaciones|Aprobado decoder; transcripcionproveedor simulada|
| Worker privado|EjecutableCLI real, HTTPSlocal yOllama; corte yreanudacion deacuse|Aprobado sin repetir inferencia;4regresiones protocolo adicionales|
| Resistencia HTTP|601,66s,340requests,1lector,PHPmonoproceso; carga mixta local|0errores,p50757,81ms,p95933,05ms,p991025,51ms|
| Drenaje cola|177jobs sinteticos persistidos,workerLaravel real|177procesados,0pendientes,0fallidos; automatizacionIA desactivada en este drenaje|
| Seguridad dirigida|XML8+12, firma efimera nofiscal3, serializacion10,TokenGuard19+13,fronteraHTTP18+6,PDF local|Aprobado alcance probado;117avisos de dependencias siguen abiertos|
| Restauracion bases|5DB,1425tablas,instancia aislada13330|Conteos ydigests coinciden|
| Restauracion Git|10bundles privados,9838archivos,commit3e30c5ba|fsck ycheckout aprobados sinobjetos delrepositorioactivo|

Los tiempos de evaluacion miden propuesta estructurada, no tiempo al primer token. Las conversaciones de evaluacion usan hechos sinteticos y politica PHP real; no equivalen a500reservas MySQL. Los E2E nativos acreditan por separado la persistencia. Las plantillas compartidas correlacionan muestras: no representan garantia poblacional.

Revision linguistica independiente: PENDIENTE. No existe puntuacion humana90%. Meta, OpenAIcomercial, VPS ySUNAT no conectados. Ningun resultado declara aptitud productiva.

Carga HTTP adicional:4workers CGI,1/5/10lectores: p95=799,67/1081,38/2921,86ms. Umbral2000ms:5lectores aprobados;10fallan. Con8workers el nivel10 se detuvo por CPU mayor90% durante5muestras; no se declara aprobado. Pools propios detenidos. Evidencia HTTP_LOAD_COMPARISON.json.

PDFaislado: cotizacion original ficticia,PHP7.4/8.3,6controles de runtime/contrato; auditoria aislada sinavisos. El monolito conserva117avisos/23paquetes/15abandonados en auditoria completa oficial. No se sustituyo su renderer.

Actualizacion posterior: F completo como regresion495/500 (99%,minimo98%); cinco fallos de consulta abierta. Corregidos y repetidos exactamente dentro de20aperturas de los diez negocios:20/20. RAG8/8, persistencia20/20, nativo13/13, smoke12etapas. Reanudacion real25/25 en dos procesos sin repetir los3primeros turnos. G500 permanece sin ejecutar al congelar este cambio.


Actualizacion posterior a H:regresion temporal27/27, invalidacion de fecha y token obsoleto MySQL7/7, programa administrativo18/18, configuracion privada6/6 ygateway14/14. CI de ba2900ab:46209642646 success. Cola nativa real1/2/3clientes:102turnos,6conversaciones,701,20segundos totales; p95=11951/23288/35683ms, SLO20/40/60s aprobados. No es un soak a carga constante ni una medida de capacidad productiva. Ver NATIVE_QUEUE_RESULTS.md.


Regresion I final i-after-topic-safety:500/500,50/50 por giro,p50=1846,46ms,p95=2727,22ms,p99=7234,97ms. Es conjunto conocido, no acredita nueva generalizacion. Wrapper reanudoMySQLcorrectamente. Limite clinico nativo:12/12 conproveedor espia yMySQLreal,fixtures revertidos;presentacionUTF8/repeticion de saludo6/6. Helper de expectativas:14tests relacionados,1000veredictosH/I anteriores sin cambios. J aun noejecutada.


## Repeticion posterior a la correccion de cambios de cita

- E2E real: Dental, Tattoo y generico 42/42 cada uno; recuperacion con Ollama real aprobada.
- Smoke: 20 etapas aprobadas; regresion nueva 7/7 tras reproducir 3 fallos.
- Chrome: paneles originales y etapas posteriores aprobadas; 9 controles de dashboards cargados, 5 genericos y 7 del agente real.
- Integracion: 13 etapas directas aprobadas; persistencia y flujos anidados aprobados. Concurrencia 2/5/10/25 aprobada; 50 bloqueado por techo de conexiones. El perfil conserva exit2.
- Cola: 102 turnos, niveles 1/2/3, objetivos de latencia aprobados; ninguna duplicacion observada.
- J independiente: 500/500; 50/50 por giro; 190 hashes intactos. Revision humana pendiente.
- Restauracion: cinco bases, 1.425 tablas, diez bundles y 10.224 archivos; hashes exactos y prueba PHP recuperada 7/7.

Ver INFORME_RESULTADOS.md, VALIDATION_AFTER_CHANGE.json, NATIVE_QUEUE_REPEAT.json, MATRIZ_COHERENCIA.md y RECOVERY_FINAL.json. Ninguna prueba externa se atribuye como aprobada.
