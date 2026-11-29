# Checkpoint UI — 29 noviembre 2026

Rama: `feature/aireception-ui-modern`. Base: `f2857ee94bd3019869885fc9b499472167fc1322`.

Implementadas las 13 vistas interiores con CSS `.ar-modern`; backend, layouts globales y assets heredados sin modificaciones. Agenda de Odontología extraída sin alterar su contenido.

Verificado hasta ahora:
- 242 invariantes estáticos, incluyendo funciones transaccionales de frontend idénticas.
- 18 rutas capturadas; header/sidebar idénticos píxel a píxel en todas.
- Odontología/calendario y Empresas: captura completa idéntica.
- Chrome: crear/reprogramar/cancelar cita, editar servicio, crear profesional, conocimiento con versión nueva, configuración del agente, asignación/respuesta humana, automatizaciones y plan.
- Comercio sin módulo: acceso rechazado.

En curso: repetición final de capturas, pruebas restantes de formularios, E2E Ollama con guardas de recursos, revisión/publicación.

Fallos conservados en evidencias privadas: autoload inicialmente apuntaba a la base; corregido solo en harness. Selectores/ruta del runner corregidos. Diálogo cerrado visible por CSS heredado: regla scoped añadida. E2E real detenido por `resource_guard` tras 1 y 13 aserciones; no aprobado ni ocultado.

Laboratorio propio: HTTP 8893, MySQL 13339, gateway 8911, todos loopback. No migraciones. Configuración y PIDs privados en `.native-runtime`. Reanudar con `ui-lab/start.ps1` solo tras comprobar identidad y marcadores. No recrear ni restaurar automáticamente.
