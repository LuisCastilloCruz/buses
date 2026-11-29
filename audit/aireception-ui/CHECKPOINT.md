# Checkpoint UI

Implementación y pruebas locales finalizadas para el alcance visual; ver `INFORME.md` y `TEST_RESULTS.json`.

- Código: `6e480cd4681d81cc6c91bdd151988a37a1537d22`.
- 248 invariantes estáticos; 41 aserciones UI; 84 E2E con Ollama real.
- Capturas finales sin desbordamientos, navbar/sidebar idénticos.
- Servicios propios: HTTP 8893, MySQL 13339, gateway 8911. PIDs/configuración privados en `.native-runtime`.
- No reinicializar ni restaurar automáticamente. `ui-lab/start.ps1` conserva los procesos y datos existentes.
- Rama UI publicada; CI estático aprobado en la revisión documentada en `PUBLICACION.md`. Próximo uso seguro: abrir el laboratorio o reanudar los runners opt-in; no requiere reconstrucción.
