# Resultados locales de MultiFactura y AiReception

No se declara la mision terminada ni aptitud productiva. Se alcanzo el umbral automatico de la evaluacion independiente y se validaron los flujos descritos. Siguen pendientes la revision linguistica humana, la validacion clinica/legal y las conexiones externas. Persisten vulnerabilidades heredadas.

## Implementacion

Se trabajo en una sola rama, `feature/multifactura-aireception-finish-local`, dentro de `C:\Users\luis castillo\AiReception-lab\finish-local`, a partir de V7.2 `b91ac53bb7aa35eb027eaf9727ab8cc9a713714a`. Se conservaron el login, layout, menus, permisos, facturacion, POS, Tattoo, TattooInbox y Odontologia. No se modificaron produccion ni las versiones anteriores.

La recepcion separa intencion, entidades, memoria, capacidades, ejecucion autorizada y presentacion. Las herramientas reciben valores del estado vigente. Las consultas documentales se ligan a la pregunta actual; los cambios de preferencias invalidan propuestas obsoletas. Las escrituras pasan por BookingService y sus controles de permisos, tenancy, disponibilidad, concurrencia e idempotencia. El modelo no escribe SQL.

El adaptador generico reutiliza la agenda canonica para servicios por profesional. La cuarta empresa se configura desde MultiFactura. No se habilitan reservas ficticias de habitaciones, mesas o inventario.

La repeticion final detecto un defecto real: Tattoo consultaba horarios cuando el cliente ya habia indicado cita, fecha y hora para reprogramar. Se restringieron las herramientas disponibles a la propuesta autorizada de cambio, manteniendo los controles de propiedad, disponibilidad, version y consentimiento. La regresion fallo 3 de 7 controles antes y paso los 7 despues. Se repitio el mismo E2E y la carga. Los fallos originales se conservan en CHANGE_SELECTION_REGRESSION.json y ERRORS_FIXED.md.

Tambien se corrigieron la recuperacion del tema documental actual, fechas y horas ambiguas, la retencion del modelo por canal, los limites clinicos, propuestas antiguas y la recuperacion de inferencias con respuesta perdida. No se entreno un modelo: se corrigieron arquitectura, backend y herramientas.

## Resultados ejecutados

| Prueba | Resultado | Alcance |
|---|---|---|
| J independiente | 500/500; 50/50 por cada uno de diez giros | Ollama real, estado PHP y backend de hechos ficticios |
| Integridad de J | 190 hashes sin cambios | Codigo y datos sellados antes de inferir |
| E2E Dental, Tattoo y generico | 42/42 comprobaciones por negocio | Ollama, MySQL, BookingService y outbox simulada |
| Chrome | Paneles originales; 9 controles de dashboards cargados, 5 genericos y 7 del agente real | Capturas reales revisadas |
| Cola conversacional | 102 turnos, seis conversaciones, niveles de 1/2/3 clientes | Un worker; no GPU paralela |
| Concurrencia MySQL | 2/5/10/25 competidores, una reserva fisica por nivel | 50 bloqueado por el techo de conexiones; no ejecutado |
| Recuperacion de inferencia | Dos solicitudes HTTP, una inferencia y una cuota | Resultado persistido tras perdida de respuesta y cambio de mes |
| Restauracion de bases | Cinco bases, 1.425 tablas; conteos y digests identicos | Destino nuevo y aislado, posterior a J |

J se ejecuto con Qwen3:1.7B, contexto 4096, temperatura cero y thinking desactivado. Fuente efectiva `12b8d269`, sello publicado `ec03188d` antes de inferencia y resultados publicados `67e516c5`. P50/p95/p99: 1.877,51 / 2.906,25 / 7.052,13 ms. Se conservaron I independiente 466/500 y su regresion conocida posterior 500/500; no se confundieron esos resultados.

Los 500 turnos no son 500 reservas MySQL. La presentacion usa hechos autorizados y respuestas deterministas. Los templates estan correlacionados y las etiquetas fueron preparadas por el agente; el 100% observado no garantiza esa tasa ante todos los clientes. HUMAN_REVIEW_J_100.json contiene cien muestras contextualizadas sin notas inventadas. El objetivo linguistico del 90% requiere revision independiente.

En la cola nativa, p95 fue 11,73 / 21,50 / 31,48 segundos para 1/2/3 clientes, frente a objetivos previos de 20/40/60 segundos. No hubo duplicaciones ni errores de restauracion de configuracion. No se midio primer token porque la respuesta no usa streaming. No se probaron cinco clientes ni disponibilidad 24/7.

El perfil de integracion conserva estado bloqueado por la etapa opcional de 50 competidores: necesitarian 104 conexiones frente al techo de 64. Los niveles anteriores pasaron y el limite habitual de 20 se restauro. No se presenta el perfil entero como aprobado.

## Seguridad y dependencias pendientes

El composer.lock principal no se actualizo globalmente. La auditoria real conserva 117 avisos en 23 paquetes y 15 paquetes abandonados. Los controles locales de XML, serializacion, autenticacion, aislamiento y loopback no eliminan esos avisos. Dompdf 3.1.6 se valido de forma aislada con PHP 7.4/8.3; no sustituye todos los documentos originales.

Hyn Tenancy fija dependencias antiguas y el bootstrap del monolito falla con PHP 8.3. No se declara una migracion compatible ni se expone el backend a Internet. La modernizacion general sigue sin validacion suficiente, especialmente en tenancy y documentos fiscales.

Meta, OpenAI comercial, VPS, SUNAT y pagos reales siguen desconectados. Los contratos de Meta y el worker privado se probaron localmente; no se atribuye aprobacion externa. Audio OGG/Opus se decodifico realmente y la transcripcion se simulo. Solo se utilizaron datos ficticios. La informacion clinica requiere aprobacion profesional y legal.

No se descargaron modelos mayores ni se actualizaron drivers. Se conservaron las guardas de memoria de 3,25 GiB en frio y 2,3 GiB con el modelo cargado. La suspension real de Windows y una operacion permanente 24/7 no quedaron certificadas.

## Ejecucion y evidencia

Desde el worktree: `powershell -NoProfile -File native-lab/start-finish-local.ps1 -Ollama`. El arranque verifica servicios existentes; no ejecuta migraciones ni carga. Superadministrador: `http://localhost:8883`. Empresas: `http://tattoo.localhost:8883`, `http://dental.localhost:8883`, `http://comercio.localhost:8883` y `http://cuarta.localhost:8883`.

Las credenciales permanecen en `.native-runtime/ACCESS.txt` y en el archivo privado de la cuarta empresa. RUNBOOK.md explica configuracion, perfiles de prueba y recuperacion. ACCEPTANCE.md separa estados por funcion. MATRIZ_COHERENCIA.md, VALIDATION_AFTER_CHANGE.json, NATIVE_QUEUE_REPEAT.json y SECURITY_TARGETED.md delimitan las pruebas. CHECKPOINT.md indica el siguiente paso seguro.

Los respaldos privados permanecen fuera del repositorio. RECOVERY_FINAL.json acredita cinco bases y 1.425 tablas restauradas, mas 10.224 archivos Git desde diez bundles sin alternates. Los 190 hashes de J coinciden y la regresion PHP recuperada paso 7/7. No equivale a instalar desde cero otro Windows ni a repetir 500 turnos en la copia. Las ubicaciones y los manifiestos privados no se publican. No se publican dumps, claves ni configuracion privada.

Rama: https://github.com/LuisCastilloCruz/buses/tree/feature/multifactura-aireception-finish-local . No se hizo merge ni despliegue.
