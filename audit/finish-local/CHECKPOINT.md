# Checkpoint finish-local

Publicado: e5d5ec16c75f49980f894ae7932bf753584e480c; CI46199279662 success. Git restaurado:9977 archivos, fsck y checkout verificados.

G independiente413/500 no aprobado. Regresion G despues de corregir preferencias e intenciones:500/500, diez giros50/50; es regresion conocida, no evaluacion independiente. H500 no ejecutado; sello inicial invalidado antes de inferencia, requiere sello final separado.

LocalResponses corregido sin publicar todavia: recupera misma respuesta persistida en gateway y conserva idempotencia entre meses. Dos regresiones MySQL con rollback, veinte pruebas nativas y recuperacion Ollama real aprobadas; ledger comprobo una inferencia, una cuota y dos solicitudes HTTP tras perdida simulada de respuesta. No repetir inferencias inciertas ni envios externos.

E2E previo42/42 en tres negocios. Repeticion 183707: Dental42/42, Tattoo15 comprobaciones y fallo por derivacion inesperada al consultar disponibilidad. Se conserva fallo. Solicitud reconstruida con hash identico y replay diagnostico sin operaciones:Ollama correcto,1142 tokens de entrada,31 salida. Causa original no demostrada: gateway descartaba excepcion. Se agregaron codigos diagnosticos fijos sin texto privado;5 pruebas gateway aprobadas. No se reinicio ni borro el ledger.

Sesion activa28428: repeticion E2E completa con diagnosticos, runner185009; gateway propio reiniciado verificando PID, fecha, ejecutable, loopback y ausencia de leases. Configuracion privada retiene modelo2m; guardasRAM intactas. No iniciar inferencia paralela ni cambiar producto durante esta repeticion.

Pendientes:H500 independiente, estres conversacional1/2/3, persistencia/HTTP/Chrome afectados, snapshot y restauracion final5DB, publicacion yCI. Concurrencia2/5/10/25 aprobada;50 bloqueada por limite seguro64conexiones. Revision humana y117avisos monolito abiertos. Meta/OpenAI/VPS externos desconectados.

Servicios propios:MySQL13329,HTTP8883,gateway8901,Ollama11434. PoolsCGI detenidos. Preservar versiones y produccion. Continuar solo en sesion activa.


Actualizacion posterior:185009 reprodujo Tattoo15/42; diagnostico persistido resource_guard antes de inferencia. Se corrigio la clasificacion tipada LocalAdmissionError:estado local_deferred, cuota gateway liberada, misma clave recuperable, ninguna relajacion para timeout incierto.19 pruebas relacionadas aprobadas. GuardasRAM intactas; configuracion privada keep_alive=0 para evitar retencion bajo presion de RAM. Sesion activa11346 repite los tres E2E. Sesion28428 terminada con fallo preservado. No ejecutar H ni otra inferencia hasta terminar.


E2E185554 final aprobado:42/42 Dental,Tattoo,generico; recuperacion real perdida de acuse y cuota intermensual aprobada, ledger una inferencia. Comienza H500 independiente con codigo098e46ff y sello186archivos sin cambios. No modificar producto/evaluador/expectativas mientras corre. Modo evaluador retiene2m y descarga al completar cada conversacion25turnos; guardasRAM intactas.
