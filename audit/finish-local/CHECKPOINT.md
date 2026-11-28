# Checkpoint persistente de finalizacion local

Rama: `feature/multifactura-aireception-finish-local`. Ultimo commit: `e7a7c20e`; hay correcciones posteriores sin commit. No reconstruir laboratorios ni repetir migraciones.

## Evidencia reciente
- Regresion original: 196/196 con Ollama real tras corregir cambios ambiguos; la base reproducida fue 168/196.
- E2E nativo: 32 comprobaciones por Dental, Tattoo y empresa generica (96), con Ollama real, MySQL y outbox simulada. Incluye rechazo de confirmacion obsoleta al cambiar un profesional sin elegir otro.
- Muestra B: 480/500 inicial, incumplio el minimo por giro. Tras correcciones: 500/500 como regresion conocida, no como evaluacion independiente.
- Muestra C: primer intento detenido por guarda RAM; segundo detenido deliberadamente al encontrar un defecto adicional. Evidencias conservadas; NO es una muestra aprobada.
- Restauracion real: cinco bases ficticias, 1425 tablas, conteos y digests iguales. Respaldo privado externo finish-local-20261128-141826 corresponde al commit e7a7c20e.
- Inventario vigente: 117 avisos aplicables a versiones de 23 paquetes, incluidos 10 criticos. Contencion local no equivale a resolver las dependencias.

## En ejecucion
Evaluacion independiente D: 20 conversaciones, 500 turnos nuevos, codigo y expectativas congelados en FROZEN_500_D.json. Proceso iniciado en sesion 63644. Consultar archivos conversations-independent-500-d antes de reanudar; no alterar expectativas ni producto durante esta evaluacion.

## Recursos propios
MySQL 13329; HTTP 8883; restauracion 13330 solo durante ensayo; gateway 8901 opt-in. Todos locales. Ollama 11434 no se expone. Meta/OpenAI externos desactivados. No ejecutar otra inferencia o restauracion pesada mientras corre D.

## Proximo paso seguro
Completar D y calcular resultados; corregir si incumple y crear otra muestra independiente tras regresion. Validar conversacion HTTP/UI, estres conversacional y soak acotado. Respaldar modificaciones nuevas, escanear secretos, publicar solo esta rama. Revision linguistica humana pendiente, sin puntuacion inventada. No declarar finalizacion ni aptitud productiva.
