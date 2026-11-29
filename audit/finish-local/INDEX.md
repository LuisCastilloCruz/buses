# Evidencias de la rama de finalizacion local

Trabajo en curso. Ningun documento de esta carpeta certifica aptitud productiva, revision clinica/legal o conexion real a Meta/VPS/OpenAI.

## Estado y ejecucion actual

- [Resultados actuales](INFORME_RESULTADOS.md): implementacion, pruebas y limites comprobados.
- [Informe previo](INFORME_AVANCE.md): estado historico, superado por los resultados actuales.
- [Panel de aceptacion](ACCEPTANCE.md): estado por funcionalidad.
- [Resultados](TEST_RESULTS.md): cada suite acredita solo su alcance.
- [Errores y correcciones](ERRORS_FIXED.md): incluye intentos fallidos.
- [Checkpoint](CHECKPOINT.md): leer antes de reanudar tras una interrupcion.
- [Recuperacion comprobada](RECOVERY_FINAL.json): resultados agregados; ubicaciones y manifiestos privados no publicados.
- [Runbook de esta HP](RUNBOOK.md): comandos, servicios, credenciales privadas y recuperacion.

## Calidad, persistencia y rendimiento

- [J independiente](QUALITY_quality-20261128-214540.json):500/500; revision humana pendiente.
- [Matriz comparativa](MATRIZ_COHERENCIA.md): conserva los fallos y distingue regresiones conocidas.
- [H independiente](QUALITY_quality-20261128-190708.json):496/500, fuente anterior.
- [I independiente](QUALITY_quality-20261128-200724.json):466/500, no aprobado; no se ocultan sus fallos.
- [Cola nativa real](NATIVE_QUEUE_RESULTS.md):Ollama, Laravel, MySQL y outbox simulada;1/2/3clientes.
- [Comparacion de rendimiento](PERFORMANCE_COMPARISON.md): distingue lecturaHTTP, inferencia y conversacion completa.
- [Rubrica humana](HUMAN_REVIEW.md) y [100muestras sin notas](HUMAN_REVIEW_H_100.json).
- [Capturas reales](screenshots/README.md): Chrome sobre el panel original y datos ficticios.
- [Seguridad y compatibilidad](SECURITY_TARGETED.md):117avisos heredados y mitigaciones delimitadas.

## Manuales conservados como referencia

Las rutas y comandos de arranque vigentes estan en el Runbook de esta carpeta. Los resultados de versiones anteriores no se cuentan como ejecutados aqui.

- [Configuracion de recepcionista](../native-v7/MANUAL_RECEPCIONISTA.md).
- [Worker privado y futura conexion VPS](../native-v7/VPS_PRIVADO.md).
- [Superadministrador](../native-v4/MANUAL_SUPERADMIN.md).
- [Negocio Tattoo](../native-v4/MANUAL_TATTOO.md).
- [Odontologia](../native-v4/MANUAL_ODONTOLOGIA.md).
- [AiReception](../native-v4/MANUAL_AIRECEPTION.md).
- [Sandbox y limites](../native-v5/SANDBOX.md).
- [Configuracion privada](../native-v5/CONFIGURATION.md).

Los manuales de proveedores describen preparacion; no autorizan activar servicios externos ni prueban que esten conectados. No se publican credenciales, respaldos ni datos reales.
