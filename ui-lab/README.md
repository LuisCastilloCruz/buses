# AiReception: laboratorio de diseño

Este worktree conserva el backend de `f2857ee94bd3019869885fc9b499472167fc1322` y cambia solamente la presentación de AiReception.

## Abrir en la HP

Desde `C:\Users\luis castillo\AiReception-lab\ui-modern`:

```powershell
.\ui-lab\start.ps1
```

- Negocio dental: http://dental.localhost:8893/aireception/overview
- Tattoo: http://tattoo.localhost:8893/aireception/overview
- Superadministrador: http://localhost:8893/aireception-management
- Comercio de control: http://comercio.localhost:8893/dashboard

Usar exclusivamente los usuarios ficticios del archivo privado `.native-runtime/accounts.json`. No se publican sus credenciales. La configuración privada contiene la identidad del worktree y de MySQL; el bootstrap rechaza otro puerto o directorio de datos.

MySQL 13339, HTTP 8893 y gateway opcional 8911 escuchan solo en loopback. No se aplican migraciones. El inicio no restaura ni reinicializa bases existentes.

## Validación

```powershell
.\ui-lab\validate.ps1 -Profile static
.\ui-lab\validate.ps1 -Profile visual
.\ui-lab\validate.ps1 -Profile functional
.\ui-lab\validate.ps1 -Profile e2e
```

`all` ejecuta las anteriores secuencialmente. No hay carga ni estrés al arrancar. Las capturas usan Chrome real con perfil efímero propio y bloquean destinos externos. El E2E exige Ollama local, Qwen3 1.7B, configuración privada del gateway y las guardas originales de memoria. El runner espera memoria antes de inferir; no rebaja los límites.

Las pruebas funcionales crean registros **ficticios** en la copia aislada. Conservan historial y cancelan la cita creada. No ejecutarlas contra otra instalación. Las capturas y los resultados de cada intento quedan en `.native-runtime/ui-evidence` y los E2E en `.native-runtime/ui-e2e`. No subir esa carpeta: puede contener configuración, tokens efímeros y trazas.

## Reproducción desde una copia limpia

Requiere el commit base, PHP 7.4, MySQL 8.4, Node, Python y Chrome instalados localmente. `setup.py` exige un respaldo **ficticio** privado y su SHA-256 explícito:

```powershell
python ui-lab/setup.py --backup RUTA_PRIVADA_FICTICIA --sha256 HASH_VERIFICADO
```

El preparador se niega a sobrescribir `.native-runtime` y a ocupar puertos en uso. Usa dependencias existentes por junction de solo lectura; `autoload-local.php.txt` dirige las clases del proyecto al nuevo worktree. No ejecutar Composer sobre la junction. La configuración anterior se lee únicamente del laboratorio ficticio `finish-local`; no se copia `.env` ni se conecta su base.

Para un laboratorio nuevo, ejecutar `python ui-lab/configure-local-ollama.py` y después `ui-lab/start.ps1 -Gateway`. El preparador se niega a sobrescribir configuraciones existentes. La autorización privada de Ollama se genera para **este** root y puerto 8911 con claves nuevas, expiración y proveedores externos desactivados. No publicar esos archivos. El preparador no copia permisos de conexión productiva.

## Alcance de CI

El workflow UI valida aislamiento de archivos, CSS, operaciones de frontend conservadas, sintaxis y patrones de secretos. **No sustituye** las pruebas locales de navegador, MySQL u Ollama ni acredita conexión real con Meta.
