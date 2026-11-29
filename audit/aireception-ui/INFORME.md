# AiReception — rediseño interior Azul profesional

Implementado en `feature/aireception-ui-modern`, desde `f2857ee94bd3019869885fc9b499472167fc1322`. Código de diseño y ajuste responsive: `6e480cd4681d81cc6c91bdd151988a37a1537d22`.

## Resultado

Las doce páginas tenant y el contenido de `/aireception-management` usan el diseño azul profesional del HTML de referencia. Se conservaron los layouts nativos, navbar, sidebar, branding, rutas, permisos, autenticación, APIs y motores. No se añadieron opciones al menú ni se modificaron controladores, modelos, migraciones, BookingService o gateway.

La agenda compartida conserva el fragmento original de Odontología y sus assets; AiReception carga su presentación independiente. La franja original de encabezado se mantiene fuera de `.ar-modern`. Toda regla CSS nueva está limitada a ese contenedor.

- [Matriz de rutas y acciones](MATRIZ_RUTAS.md)
- [Resultados estructurados](TEST_RESULTS.json)
- [Todas las páginas reales](screenshots/all-pages.png)
- [Calendario antes](screenshots/before-calendar.png) / [después](screenshots/calendar.png)
- [Recepción antes](screenshots/before-overview.png) / [después](screenshots/overview.png)
- [Bandeja](screenshots/inbox.png), [conversaciones](screenshots/conversations.png), [calendario con cita](screenshots/calendar-with-booking.png)

## Pruebas ejecutadas

- **248 invariantes estáticos**: CSS contenido, archivos autorizados, conservación exacta de la vista Odontología y de funciones de red, reservas, confirmación, validación y configuración en el frontend.
- **18 rutas en Chrome real**, perfil aislado; 13 páginas rediseñadas a 1500, 768 y 390 px. Sin errores JavaScript no controlados. Sin desbordamiento horizontal del contenedor en las comprobaciones finales.
- **18/18 navbar y sidebar idénticos** por hash de capturas. Las tres franjas de encabezado adicionales comparadas también coinciden. Odontología y Empresas coincidieron en la captura completa inicial de comparación.
- **41 aserciones UI** en tres suites finales: 21 funcionales, 18 adicionales y 2 de edición/error. Incluyen guardados reales, cambios de cita, biblioteca, identidad, respuesta humana, planes y rechazo del comercio sin módulo a las doce rutas.
- **84 aserciones E2E con Qwen3 1.7B real**: 42 en Dental y 42 en Tattoo. Gateway local, coordinador, BookingService, MySQL y outbox simulada; confirmación explícita, reintentos, propuesta obsoleta, reprogramación, cancelación y nueva reserva. No se acreditan envíos por Meta.
- **Consulta directa MySQL** adicional: las citas creadas por las pruebas UI terminaron canceladas y conservaron eventos de creación, reprogramación y cancelación.
- Escaneo de patrones de secretos sobre archivos de entrega, revisión de capturas ficticias y `git diff --check`.

El chat web se probó con la configuración guardada del laboratorio. Las pruebas de inferencia real activan temporalmente el modo local y restituyen sus valores; no activan módulos o proveedores para clientes existentes.

## Correcciones y repeticiones

1. El autoloader de la junction de dependencias resolvía inicialmente la vista base. Se corrigió únicamente el harness del laboratorio. Las primeras capturas no se usaron para acreditar el nuevo diseño.
2. El tema heredado dejaba dibujado un diálogo cerrado. Se añadió `.ar-modern dialog:not([open])` y se comprobó su invisibilidad y apertura funcional.
3. El runner utilizó una ruta de catálogo incorrecta, un selector que apuntaba al formulario de eliminación y una cadena JavaScript mal escapada. Se corrigieron las pruebas y se ejecutó la suite completa; no se cambiaron reglas del backend.
4. Una conversación histórica sin mensaje entrante verificable rechazó la respuesta manual, como corresponde. Se conservó esa protección, se probó una conversación válida y se añadió presentación de errores controlados manteniendo los contratos POST y CSRF.
5. Configuración se desbordaba a 768 px. La fila ahora permite bajar el botón. Se repitieron Configuración, Profesionales y Servicios en los tres tamaños, sin desbordamiento.
6. Ollama se detuvo inicialmente por memoria: intentos con 0, 1 y 13 aserciones, conservados en registros privados. Tras autorización del usuario se cerró Opera normalmente, liberando memoria. Las dos suites posteriores terminaron con 42/42 cada una, sin rebajar las guardas.

## Aislamiento y respaldos

Worktree: `C:\Users\luis castillo\AiReception-lab\ui-modern`. Base funcional preservada en `finish-local`; versiones anteriores y producción intactas.

HTTP 8893, MySQL 13339 y gateway 8911, todos en loopback. Se restauró un respaldo ficticio verificado en una instancia independiente, con usuarios privados nuevos. No se copiaron `.env` productivos ni se ejecutaron migraciones. Los controles del bootstrap verifican puerto, root y datadir antes de utilizar MySQL.

Se creó un respaldo privado de los 36 archivos de código UI y se extrajeron/verificaron sus hashes. Las rutas, claves, dumps, trazas privadas y tokens efímeros quedan fuera de Git. La evidencia de recuperación se conserva localmente. El bundle Git final se comprueba antes de la entrega.

## Ejecución

Ver [runbook del laboratorio](../../ui-lab/README.md). Desde el worktree:

```powershell
.\ui-lab\start.ps1
.\ui-lab\validate.ps1 -Profile static
```

Abrir [AiReception dental local](http://dental.localhost:8893/aireception/overview). Las credenciales ficticias están exclusivamente en el archivo privado `.native-runtime/accounts.json`.

Los perfiles `visual`, `functional`, `e2e` y `all` son opt-in; no se lanzan pruebas al abrir MultiFactura. Las ejecuciones guardan evidencia por intento y el arranque no reinicializa datos.

## Límites reales

- Meta no está conectado; envíos/outbox se validan en simulación. OpenAI queda desactivado.
- La vista de servicios no recibe precios del API actual; no se inventaron ni se modificó el contrato para obtenerlos.
- La biblioteca permite fijar vigencia al publicar. El listado existente no expone la fecha de caducidad; se muestra versión publicada, sin afirmar vigencia no comprobada.
- Las validaciones no son una auditoría exhaustiva de todos los módulos heredados ni una certificación de accesibilidad.
- Laravel/PHP y dependencias heredadas mantienen los riesgos anteriores. Esta rama de diseño no acredita aptitud productiva ni corrige esos componentes.
- No hubo merge, despliegue, migraciones productivas, emisión fiscal ni acceso a clientes reales.

## GitHub y CI

Rama autorizada: [feature/aireception-ui-modern](https://github.com/LuisCastilloCruz/buses/tree/feature/aireception-ui-modern).

El workflow UI ejecuta comprobaciones estáticas y de secretos. Chrome, MySQL y Ollama son pruebas locales documentadas, no se presentan como ejecutadas en GitHub Actions. El estado observado de publicación/CI se registra en `PUBLICACION.md`.
