# Rendimiento medido, sin extrapolacion productiva

Carga de lectura HTTP autenticada, mismos niveles1/5/10,30segundos por nivel, mismo umbral p95<=2000ms. La HP ejecutaba simultaneamente la regresion F de Ollama con descarga del modelo entre respuestas. No es una comparacion con V5 ni un benchmark de infraestructura productiva.

| Servidor local | 1lector p95 | 5lectores p95 | 10lectores p95 | Resultado |
|---|---:|---:|---:|---|
| PHP monoproceso |834,53ms|3609,30ms|7141,77ms|1lector cumple;5/10no cumplen|
| 4workers CGI,OPcache |799,67ms|1081,38ms|2921,86ms|5lectores cumple;10no cumple|
| 8workers CGI,OPcache |874,80ms|923,95ms|1576,96ms parcial|10DETENIDO por CPU>90% cinco muestras; no aprobado|

No se redujo la carga para aprobar el nivel10. Los pools propios fueron detenidos con comprobacion de identidad de proceso. Evidencia completa: HTTP_LOAD_COMPARISON.json. El resultado sostenible comprobado de esta prueba es5lectoresHTTP; no son5conversacionesIA simultaneas.

Resistencia previa:601,66segundos,340requests,0errores,p50=757,81ms,p95=933,05ms,p99=1025,51ms,un lector en PHP monoproceso. La cola crecio durante fixtures E2E y se dreno por separado con el worker Laravel y la automatizacionIA desactivada; no se presenta como resistencia end-to-end de colas de IA.

## Criterios previos al estres conversacional pendiente

Se ejecutaran conversaciones completas con1/2/3clientes, un solo consumidor de inferencia y cola persistente. Limites locales propuestos por turno, incluidos espera y carga del modelo: p95<=20s/40s/60s respectivamente, cero perdidas de resultados persistidos y cero inferencias duplicadas tras recuperar el acuse. Debe informarse tambien exactitud semantica por separado; cumplir latencia no compensa una respuesta incorrecta.

RAMcold>=3,25GiB,warm>=2,3GiB,guarda continua>=2,3GiB paracola; no descargar modelos mayores. Detener por recursos, sin matar procesos ajenos. Streaming esta desactivado: no existe medicion real de tiempo al primer token; no sustituirlo por tiempo total. Cinco clientes no se aprobaran sin ejecutarlos con margen.


## Resultado posterior de cola nativa

Se ejecutaron los niveles1/2/3conversaciones con un workerLaravel real yOllama,102turnos durante701,20segundos. p95=11951,32/23287,62/35682,77ms,por debajo de los SLO previos20/40/60s. Memoria minima4515,3MiB en265muestras del intervalo medido;CPUmax40,25%. Se verificaronMySQL youtbox simulada en cada operacion,duplicadosyrestauraciondecontexto. VerNATIVE_QUEUE_RESULTS.md. No es inferenciaGPUparalela ni soakconstante;5clientes noejecutados. La pruebaTCPHTTP yesta cola nativa son alcances distintos.
