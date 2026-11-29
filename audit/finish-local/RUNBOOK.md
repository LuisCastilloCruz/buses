# Ejecucion local segura

## Instalacion existente

Trabajar en `C:\Users\luis castillo\AiReception-lab\finish-local`, rama `feature/multifactura-aireception-finish-local`. No copiar configuracion del proyecto original ni de V6/V7. Las claves del laboratorio estan fuera de Git en `.native-runtime`; no incluirlas en capturas ni soporte publico.

Desde PowerShell:

```powershell
Set-Location 'C:\Users\luis castillo\AiReception-lab\finish-local'
.\native-lab\start-finish-local.ps1
```

El arranque verifica y reanuda servicios propios. No ejecuta migraciones, pruebas de carga ni llamadas a proveedores. URL de Superadministrador: `http://localhost:8883`. Empresas ficticias: `http://tattoo.localhost:8883`, `http://dental.localhost:8883`, `http://comercio.localhost:8883`, `http://cuarta.localhost:8883`. Consultar credenciales exclusivamente en `.native-runtime/ACCESS.txt` y el archivo privado de la cuarta empresa.

Ollama se autoriza de forma explicita y temporal:

```powershell
.\native-lab\start-finish-local.ps1 -Ollama
```

Si el puerto8901 pertenece al gateway propio registrado por PID, ejecutable y fecha de creacion, el script lo reutiliza. Ante un propietario diferente se detiene; nunca lo sustituye. La autorizacion local vence a las 24 horas. La configuracion por empresa debe tener modo Local y modelo `qwen3:1.7b`. OpenAI y Meta siguen desconectados. El indicador de modo no certifica disponibilidad: el gateway conserva las guardas y deriva si falla.

## Configuracion desde MultiFactura

1. Entrar con el login original. Superadministrador administra clientes, planes y permisos originales.
2. Habilitar AiReception solamente en la empresa elegida. Los menus no sustituyen la autorizacion del servidor.
3. En AiReception/configuracion del agente editar nombre, tono, actividad, instrucciones administrativas, FAQ y politicas. No introducir datos clinicos.
4. Para servicios de cita genericos, elegir capacidad de citas por profesional. Por defecto esta desactivada. No usarla para habitaciones, mesas ni inventario.
5. Crear servicios vinculados al catalogo original, duracion comprobada y profesionales con jornadas, descansos y excepciones. No estimar duraciones de citas heredadas.
6. El catalogo de productos es opt-in y solo expone productos publicados para tienda; no publica todo el inventario.
7. El conocimiento administrativo exige aprobacion, mantiene versiones y permite caducidad/eliminacion. Los precios y cupos siguen procediendo del backend.
8. Probar en Recepcion con un cliente ficticio existente. Elegir servicio, profesional, fecha y horario. Confirmar la propuesta vigente; cambiar una dimension invalida la confirmacion anterior.
9. Verificar la cita en el calendario compartido y su historial. Cancelar o reprogramar conserva la trazabilidad.

## Pruebas y reanudacion

```powershell
python -X utf8 native-lab/finish-validation.py --profile smoke
python -X utf8 native-lab/finish-validation.py --profile integration
python -X utf8 native-lab/finish-validation.py --profile e2e
```

Perfiles `quality`, `stress`, `load`, `soak`, `recovery` y `full` son operaciones explicitas. No correr dos suites con Ollama a la vez ni restauraciones pesadas junto a inferencia. El runner persiste etapas, hash de codigo y digest de base. `--resume FECHA-HORA` solo admite exactamente ese estado; una etapa parcial exige inspeccion y no se repite ciegamente. Los transcripts por conversacion permiten conservar intentos fallidos y retomarlos en otro intento identificado.

Tras suspension, comprobar Git, CHECKPOINT.md, puertos, propietarios y logs privados antes de reanudar. Nunca borrar marcadores de migracion para forzar un arranque.

## Recuperacion

Existe restauracion comprobada de cinco bases ficticias y 1425 tablas, con igualdad de conteos y digests. Los respaldos privados estan fuera del repositorio; consultar sus ubicaciones exclusivamente en el manifiesto privado local. Cada respaldo incluye manifiesto y hashes. Un bundle incremental requiere el commit base indicado en su manifiesto; verificarlo antes de recuperar. No restaurar sobre bases existentes: crear destino nuevo, comprobar puertos y nombres y comparar los digests.

## Limites

Este laboratorio no es un servicio 24/7. La HP puede suspenderse; los jobs privados conservan estado y no deben confirmar operaciones sin resultado persistido. El backend heredado debe permanecer en loopback. El proxy/gateway no elimina las vulnerabilidades de sus dependencias. No hay autorizacion de despliegue, cobros, SUNAT, Meta real ni conexion al VPS.

## Worker privado probado localmente

El ejecutable `gateway/run-private-worker.mjs` admite `context`2048 o4096 (predeterminado4096), con modelo permitido y guardas de RAM. La configuracion privada se referencia mediante `AR_PRIVATE_WORKER_CONFIG`, nunca se publica. La prueba opt-in `AR_LIVE_OLLAMA_TEST=1 node --test qa/recovery/private-worker-live.test.mjs` usa HTTPS localhost con certificado efimero confiado solamente por el proceso hijo, Ollama real y SQLite privado. Verifica resultado persistido, caida del enlace y acuse posterior sin nueva inferencia. No deshabilita TLS ni conecta un VPS.

## Memoria de la HP

La configuracion privada local usa `ollamaKeepAlive:0`: descarga el modelo despues de cada respuesta, segun [la API oficial de Ollama](https://docs.ollama.com/api/chat). Mantiene contexto4096 y guardas3,25GiB en frio/2,3GiB cargado. No cambia configuraciones globales ni cierra otras aplicaciones. En la ventana muestreada de120s del E2E dental real se observaron54muestras, RAMlibre minima4801,8MiB yCPU maxima24,36%. El E2E aprobo39comprobaciones. Es una muestra local, no una garantia de recursos ni capacidad. La recarga aumenta latencia; el runner de calidad/estres utiliza `--low-memory` para medir esta configuracion.

## Evaluacion reanudable y retencion medida

Tras liberar carga ajena al ensayo, la sonda acotada con historial conocido midio4918,66MiB libres como minimo (4,80GiB), contexto4096 y tres llamadas reales:6339/452/752ms. El perfil quality y el estres conversacional usan retencion2minutos con las mismas guardas; la opcion `--low-memory` del runner conserva descarga por respuesta. La configuracion privada del gateway nativo sigue en0 hasta validar su cambio por separado. No se modifica Ollama global.

El evaluador guarda RUN.json con huellas de producto, datos y opciones. Un intento existente nunca se sobrescribe: usar `--resume` con el mismo intento y datos para continuar desde el ultimo turno guardado. Rechaza cambios de codigo/expectativas. Los fallos de salud/RAM/timeouts de infraestructura detienen el intento y conservan evidencia, sin contarlos como fallos linguisticos del modelo. El estres parcial exige inspeccionar su cola persistida; no se reanuda ciegamente. El runner maestro permite hasta7200s para una evaluacion larga, manteniendo limites acotados.


## Cola nativa con conversaciones completas (opt-in)

`python -X utf8 qa/performance/native-conversations.py --clients 1,2,3` utiliza Ollama real, el worker de cola de Laravel, MySQL aislado y outbox simulada. Crea una cola exclusiva por ejecucion; no drena jobs de otras pruebas. Los eventos firmados pasan por el controlador nativo, no son una carga TCP HTTP. Un worker multiplexa hasta tres conversaciones; no hay inferencias GPU paralelas.

Los checkpoints privados conservan eventos, propuestas y estados. Ante interrupcion, inspeccionar `.native-runtime/native-queue-evidence-*` y `nq-*/runner-checkpoint.private.json`; no relanzar ciegamente los eventos ni borrar jobs. El runner restaura solo los settings cuya huella coincide con la configuracion temporal aplicada; conserva cualquier cambio independiente. Las citas y conversaciones ficticias quedan como evidencia.

SLO definidos antes del ensayo:p95<=20/40/60segundos para1/2/3clientes, cero operaciones duplicadas, cero respuestas sin persistencia. Guardas:RAMfria3,25GiB/caliente2,3GiB,disco8GiB,GPU82C,CPU90%cinco muestras. No ejecutar al mismo tiempo otra inferencia, carga o restauracion. No existe medicion de primer token porque las respuestas estructuradas no son streaming.


## Evaluacion del modelo con menor consumo de RAM

La evaluacion de seleccion de herramientas utiliza fixtures y el estado PHP; no consulta MySQL. Si compite por memoria con los servicios del laboratorio, el comando siguiente verifica el puerto, datadir y esquema de finish-local, apaga ordenadamente solo MySQL13329 y lo reanuda al terminar o fallar:

```powershell
python -X utf8 qa/ai-reception-evaluation/run-low-overhead.py --manifest INDEPENDENT_500_I --facts INDEPENDENT_500_I_FACTS --attempt nombre-nuevo-de-regresion
```

Mientras corre, las paginas nativas de este laboratorio no tienen su base disponible. No iniciar E2E, Chrome, cargas, backups ni otro evaluador. Los servidores originales y otras versiones no se apagan. Las guardas de memoria del proveedor no cambian. Existe un limite de dos horas por ejecucion del evaluador; el wrapper no inicializa bases ni ejecuta migraciones.

Si Windows o la sesion interrumpen el wrapper, leer primero `.native-runtime/quality-offline-*/checkpoint.json`. Si el estado indica base pausada, ejecutar `native-lab/start-finish-local.ps1` desde este worktree para reanudar los servicios existentes. No fiarse de un PID antiguo: los controles usan puerto, datadir y esquema. El codigo fuente conserva el nombre historico resume-v6.ps1, pero su identidad obligatoria es multifactura-finish-local.

Una repeticion usa un nombre nuevo o `--resume` solo si coincide la huella de codigo, datos y opciones. Las etapas parciales no se convierten en aprobadas. El ensayo no es E2E nativo: las reservas MySQL se prueban aparte con la base en linea.


## Sello de evaluacion independiente
`python qa/ai-reception-evaluation/seal-finish.py --name J` verifica190huellas antes de la inferencia. `--create` solo se utiliza una vez, con fuentes/datos comprometidos en Git y casos sin ejecucion previa; rechaza sobreescribir evidencia. El perfil `quality` verifica el sello antes de pausar MySQL. Tras cambios de producto, J deja de representar esa nueva fuente; no editar su sello ni sus expectativas para ocultarlo.

Las capturas Chrome nuevas usan directorios por ejecucion. No reemplazan las capturas anteriores. El perfil browser incluye el flujo web con Ollama real y calendario canonico, ademas de los paneles originales.
