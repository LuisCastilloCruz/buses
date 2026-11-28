# Renderer PDF aislado: compatibilidad local

Este componente instala Dompdf 3.1.6 en `.native-runtime/pdf-modern/vendor` con un lock independiente. No actualiza el lock/vendor de MultiFactura ni cambia el renderer que usa el sistema.

## Verificacion ejecutada

Se renderizo la vista original `pdf.default.quotation_a4` mediante el wrapper Laravel existente, con datos ficticios. Se comprobaron hechos dentro del PDF generado. `verify-cli.py` ejecuto el renderer aislado bajo PHP 7.4 y PHP 8.3 y rechazo papel no autorizado, opciones adicionales, entrada excesiva y tipos invalidos. La auditoria de este lock aislado no reporto avisos; la auditoria completa del monolito sigue reportando117 avisos en23 paquetes y15 abandonados.

`verify.php modern` incluye controles positivos y negativos para PHP/JavaScript incrustados y acceso a imagenes privadas. El control positivo de imagenes del renderer heredado no paso; por tanto, su comparacion de acceso a archivos es inconclusa. No se usa como demostracion de una vulnerabilidad del renderer anterior.

## Ejecucion

Desde este directorio, instalar exclusivamente este lock con Composer `install --no-dev --no-plugins --no-scripts`. Desde la raiz del worktree, ejecutar `python compatibility/pdf-modern/verify-cli.py`. Requiere el laboratorio privado identificado como `multifactura-finish-local`. Los paths de PHP locales estan en el runner; `--php` permite un interprete explicito. En CI, `init-ci.py` crea solo la configuracion ficticia minima, sin bases ni credenciales.

`render.php` recibe JSON por stdin con `html` y `paper` (a4/a5/letter), devuelve PDF por stdout y rechaza opciones no autorizadas. El runner impone20 segundos,128MiB y desactiva funciones de red; Dompdf desactiva recursos remotos, PHP y JavaScript y limita archivos al chroot publico/de plantillas. Los PDFs y canarios se guardan solamente en el runtime privado.

## Limites

No se ha sustituido el renderer administrativo ni validado todos los comprobantes, firmas, XML, tickets o formatos fiscales. Esta es una alternativa de compatibilidad ejecutada localmente, no una migracion completa ni una certificacion de seguridad. La CI prueba el HTML ficticio capturado de la vista original; no afirma haber levantado Laravel/MySQL. No se emitieron comprobantes fiscales.
