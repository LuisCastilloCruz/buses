# MultiFactura nativo: laboratorio finish-local

Este worktree ejecuta la aplicacion Laravel original. No contiene otro login, dashboard ni administrador de empresas. Las pantallas nuevas usan `tenant.layouts.app`. V5,V6,V7,V7.1,V7.2 y produccion permanecen fuera de este laboratorio.

## Arranque de la instalacion existente en la HP

```powershell
Set-Location 'C:\Users\luis castillo\AiReception-lab\finish-local'
.\native-lab\start-finish-local.ps1
# Opt-in local y temporal, sin Meta/OpenAI:
.\native-lab\start-finish-local.ps1 -Ollama
```

El arranque de continuacion verifica identidad, puertos y marcadores, y reutiliza servicios propios. No ejecuta migraciones ni fixtures. No borres marcadores ante un fallo; consulta los logs privados y `audit/finish-local/CHECKPOINT.md`.

- Superadministrador: http://localhost:8883
- Tattoo: http://tattoo.localhost:8883
- Odontologia: http://dental.localhost:8883
- Comercio tradicional: http://comercio.localhost:8883
- Cuarta empresa, agenda generica: http://cuarta.localhost:8883

Las cuentas aleatorias estan en `.native-runtime/ACCESS.txt` y el archivo privado de la cuarta empresa. No copiarlas a informes ni Git. Cada negocio usa su dominio, login y permisos originales. MySQL propio escucha127.0.0.1:13329 y gateway127.0.0.1:8901. Ollama11434 no debe exponerse a Internet. La autorizacion local caduca24horas despues de habilitarla; cada empresa requiere ademas agente habilitado, modoLocal, modelo permitido y cuota.

## Configurar una empresa

Superadministrador > Clientes permite crear/editar empresas y seleccionar modulos y niveles. El giro solo sugiere combinaciones. La cuarta empresa se aprovisiono mediante el controlador original, con base y usuario limitados reservados para el laboratorio; no es un aprovisionador productivo universal.

En AiReception > Configuracion del agente: editar nombre, actividad, personalidad, sedes, horario informativo, politicas y FAQ. El modo de agenda profesional permite negocios genericos basados en citas sin instalar Odontologia. Crear servicios con duracion explicita y profesionales con horarios antes de ofrecer citas. Las reglas de habitaciones, mesas e inventario no se representan como agendas de profesionales.

Conocimiento administrativo admite fuentes autorizadas, versiones y caducidad. El catalogo comercial y la disponibilidad se consultan directamente; los documentos no sustituyen esos datos. Nunca introducir pacientes reales o credenciales en fuentes de conocimiento.

En Calendario > Recepcion, elegir cliente ficticio, conversar, seleccionar un horario ofrecido y confirmar explicitamente la propuesta vigente. La confirmacion guarda por BookingService y se refleja en la misma agenda. Tattoo y Odontologia conservan sus pantallas y comparten las reglas transaccionales; no se crean calendarios contradictorios. Outbox y recordatorios locales simulan entregas.

## Pruebas reproducibles

```powershell
python -X utf8 native-lab/finish-validation.py --profile smoke
python -X utf8 native-lab/finish-validation.py --profile security
python -X utf8 native-lab/finish-validation.py --profile integration
python -X utf8 native-lab/finish-validation.py --profile http
python -X utf8 native-lab/finish-validation.py --profile browser
python -X utf8 native-lab/finish-validation.py --profile e2e
```

Los perfiles quality,stress,load,soak,recovery yfull son opt-in. No ejecutar dos suites con inferencia a la vez. Las guardas de RAM y CPU pueden bloquear un nivel; eso no equivale a aprobado. El runner conserva logs, hash y estado de bases. Una etapa parcial requiere inspeccion antes de reanudar. Los resultados y limites reales estan en `audit/finish-local/TEST_RESULTS.md` y `ACCEPTANCE.md`.

## Reconstruccion aislada

Prerequisitos comprobados: PHP7.4.33,MySQL8.4.3,Node26.7 para gateway,Python3.13,Chrome y OllamaQwen3:1.7b. Laravel5.7/Hyn5.3 siguen siendo heredados. Se utilizo vendor verificado del laboratorio anterior, sin copiar .env, credenciales ni almacenamiento de clientes.

`native-lab/start.ps1` es el instalador del laboratorio vacio: crea un datadir nuevo, claves aleatorias, cuatro bases ficticias, migraciones con marcadores y fixtures. Usarlo solo en un checkout de reconstruccion vacio, tras comprobar que13329/8883 no pertenecen a otro proceso. No ejecutarlo para reanudar esta instalacion existente. Cada instalador comprueba datadir/puerto/lista de bases; no usar artisan migrate contra la instalacion original.

Para la cuarta empresa, `reserve-fourth.php` reserva una base vacia y usuario limitado, y `fourth-company-test.py` ejerce el alta original. Leer sus precondiciones y checkpoints; no repetir altas a ciegas. La restauracion verificada usa una instancia separada13330 y compara conteos/digests de5bases y1425tablas. Los bundles incrementales requieren su cadena base. Las rutas privadas y hashes estan en sus manifiestos fuera de Git.

Assets originales: `webpack.native.js` conserva entradas/Sass/aliases. Node-sass4.14.1 necesita el Node14.21.3 portable y bindingwin32-x64-83 del entorno aislado para compilar; no cambiar Node global ni ejecutar instaladores heredados sobre produccion. `build-assets.py` usa herramientas privadas. La compilacion no habilita proveedores ni emision fiscal.

El renderer alternativo `compatibility/pdf-modern` tiene lock independiente y pruebas reales PHP7.4/8.3. No sustituye aun los PDFs del monolito. La auditoria completa conserva117avisos en23paquetes y15abandonados. No se declara acceso publico seguro, aptitud clinica/legal ni conexion real con Meta,VPS,OpenAI oSUNAT.
