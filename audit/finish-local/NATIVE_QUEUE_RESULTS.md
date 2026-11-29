# Conversaciones nativas en cola: medicion ejecutada

Ollama real, Laravel database queue real, MySQL aislado y outbox simulada. Se conservaron17etapas por cliente,6conversaciones y102turnos. Un worker; eventos firmados por controlador nativo, no carga TCP HTTP.

| Clientes | Turnos | p50 ms | p95 ms | p99 ms | SLO p95 ms | Resultado |
|---|---:|---:|---:|---:|---:|---|
| 1 | 17 | 9134.23 | 11951.32 | 11951.32 | 20000 | aprobado |
| 2 | 34 | 18294.06 | 23287.62 | 23878.07 | 40000 | aprobado |
| 3 | 51 | 26619.78 | 35682.77 | 36441.53 | 60000 | aprobado |

Muestreo independiente: 265 muestras, RAM libre minima 4515.3 MiB, CPU maxima 40.25%. El muestreo no abarca necesariamente todo el ensayo. Guardas intactas. Medicion de primer token no disponible (respuesta no streaming).

Cada flujo comprobo disponibilidad real, fecha DD/MM/YYYY, hora AM/PM, consentimiento explicito, reserva fisica, reprogramacion, cancelacion, nueva reserva y deduplicacion sin repetir uso/outbox. Se reinicia el proceso de worker entre rondas y se restaura contexto tenant/actor; en nivel2 se dejo la cola pendiente2segundos y se recupero. Esto no equivale a suspension real de Windows ni a disponibilidad24/7. Settings temporales restaurados sin conflictos.

Limites:3clientes verificados, no5; una cola serial, no inferencia GPU paralela. Las latencias incluyen procesamiento y comprobacion nativa. No se extrapola a capacidad productiva. Otros jobs previos no se drenaron.

Intentos previos:fixture inicial a200dias fuera de horizonte90 fue rechazado; ajustado a49/57/65dias sin cambiar reglas. Otro preflight detecto perdida de politica de retencion; se corrigieron sincronizador/cache y regresiones, no se debilito la guarda.

Evidencias: NATIVE_QUEUE_20261128-195221.json, RESOURCES_native-queue-real.json. Logs/checkpoints completos privados en .native-runtime.


## Repeticion posterior a correccion de reprogramacion
Fuente funcional `fa898532`; `NATIVE_QUEUE_20261128-212558.json`,102turnos aprobados. Una cola con un worker, mismas guardas y objetivos.

| Clientes | p50 ms | p95 ms | p99 ms | Cambio p95 |
|---|---:|---:|---:|---:|
| 1 | 9978.23 | 11734.1 | 11734.1 | -1.82% |
| 2 | 19190.78 | 21502.86 | 22212.65 | -7.66% |
| 3 | 27556.91 | 31478.63 | 32005.11 | -11.78% |

Comparacion observada, no experimento causal: CPU/caches/carga del equipo pueden variar. Evidencia estructurada: NATIVE_QUEUE_REPEAT.json y NATIVE_QUEUE_COMPARISON.csv. TTFT no medido; cinco clientes no ejecutados.
