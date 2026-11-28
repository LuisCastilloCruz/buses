# Checkpoint persistente de finalizacion local

Rama unica `feature/multifactura-aireception-finish-local`; ultimo commit `57066054`. Hay correcciones posteriores sin commit: precedencia de temas, nueva intencion de reserva y campos opcionales del formulario nativo. No tocar otras versiones ni repetir migraciones.

## Ultima evidencia
- D independiente: 475/500, 95% global, 94-96% por giro. Codigo congelado sin cambios durante la muestra. Cumple numericamente, conserva 25 errores de pertinencia.
- Causas reproducidas: horario confundido con personal, plazo de cancelacion confundido con accion, intencion anterior retenida. 9 comprobaciones de regresion pasan tras corregir.
- Formulario original completo devolvia HTTP422 por vacios convertidos a null. Corregido solo para textos opcionales conocidos; 5 pruebas estrictas y 14 de perfil/memoria pasan.
- Chrome real: 7 comprobaciones de configuracion y reserva con Ollama desde el panel original. MySQL confirma cita, conversacion, consumo real y auditoria. Capturas 51 y52. Primer intento de la prueba cerro sesion por selector equivocado: corregido el test; no se relajo autenticacion.
- E2E anterior: 32 comprobaciones por Tattoo, Dental y generico. Regresion196/196. Restauracion5bases/1425tablas previamente comprobada.

## En curso
Sesion64523: repeticion completa D, intento independent-d-regression. Es regresion conocida, NO una muestra independiente nueva. No ejecutar otra inferencia simultanea.

## Preparado, aun no ejecutado
INDEPENDENT_510_E.json:30conversaciones/510turnos, perfiles nuevos y expectativas manuales adicionales sobre argumentos y memoria. No modificar sus expectativas ni usarlo para ajustar el producto antes de evaluarlo. El hash figura en el archivo congelado y se registrara junto al codigo antes de ejecutar.

## Servicios
MySQL13329,HTTP8883,gateway8901 activos solo en loopback; autorizacion local24horas. Meta/OpenAI externos desactivados. Ollama11434 privado. No detener procesos ajenos.

## Siguiente paso
Completar D-regresion, E2E actual y congelar codigo para E. Luego estres conversacional1/2/3, carga ysoak acotado, recuperacionfinal, escaneo/publicacion/CI. Naturalidad humana, sandboxexterno ymodernizacion siguen sin aprobacion. No declarar producto terminado.
