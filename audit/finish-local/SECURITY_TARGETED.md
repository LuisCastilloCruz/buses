# Seguridad: correcciones y limites comprobados

## Inventario vigente

La consulta de la API publica de Packagist del 28 de noviembre de 2026 se comparo con las versiones del lock mediante Composer Semver oficial: 168 paquetes consultados, 117 avisos aplicables por version en 23 paquetes. Severidades: 10 criticos, 38 altos, 51 medios, 9 bajos y 9 sin severidad. `SECURITY_CURRENT.json` conserva fuentes, rangos y hash del lock.

Dos intentos de `composer audit` fallaron por conectividad; se conservan como fallidos. La consulta alternativa efectivamente ejecutada no debe confundirse con esos intentos. Los 15 paquetes abandonados provienen de metadatos del lock, no de una nueva consulta de mantenimiento.

## Mitigaciones ejecutadas

| Superficie | Cambio | Evidencia | Limite |
|---|---|---|---|
| Correos serializados de personas | Deserializacion sin clases, profundidad limitada y validacion de estructura | 10 regresiones, datos heredados validos conservados | No resuelve otras llamadas de deserializacion |
| XML de compras y hash UBL | Rechazo de DTD/entidades, LIBXML_NONET, restauracion del estado libxml y archivos locales | 8 pruebas, digest ficticio y recuperacion tras XML invalido | No certifica SUNAT ni toda firma digital |
| PDF local | Recursos remotos y PHP desactivados | PDF no fiscal de 1352 bytes renderizado | No elimina los avisos de dompdf |
| Autenticacion API | StrictTokenGuard y rechazo temprano de credenciales malformadas | 19 pruebas unitarias y 13 Laravel | No sustituye auditoria de todas las rutas heredadas |
| Documentacion y archivos privados | Router de laboratorio bloquea docs, depuracion, secretos y variantes codificadas | 18 controles unitarios y 6 solicitudes HTTP | Contencion solo local, no parche de LaRecipe |
| Confirmaciones | Cambios ambiguos revocan propuesta y token anteriores | 7 comprobaciones MySQL y E2E real en tres negocios | Solo operaciones mediante servicios autorizados |

LaRecipe instalado contiene evaluacion de plantillas Blade; el aviso oficial es [GHSA-jv7x-xhv2-p5v2](https://github.com/advisories/GHSA-jv7x-xhv2-p5v2). Bloquear su superficie local no elimina el aviso de dependencia.

## Compatibilidad y modernizacion

La sonda aislada de PHP 8.3 fallo al cargar Illuminate Support Collection por firmas incompatibles con ArrayAccess. No se oculto el error ni se sustituyo el PHP 7.4 del laboratorio. Hyn Tenancy 5.3.1 fija Laravel 5.6/5.7 y PHP 7; por tanto, cambiar el runtime directamente no es una actualizacion compatible. El proyecto necesita una migracion de tenancy y dependencias con regresion de facturacion, XML, firma, PDF y POS. No se ejecuto un composer update global.

El alcance probado incluye carga de paneles originales, rutas HTTP, PDF y XML no fiscales. No se ha demostrado compatibilidad de todas las plantillas fiscales ni una version modernizada completa.

## Condicion de uso

Solo loopback y datos ficticios. No exponer Laravel 5.7 ni Ollama a Internet. El gateway no corrige todos los riesgos del monolito. Meta, OpenAI externos, VPS, cobros y emisiones fiscales reales permanecen desconectados. No hay certificacion legal ni aptitud productiva. Los secretos historicos no se imprimieron ni revocaron; su rotacion requiere identificar consumidores y autorizacion separada.


## Ampliacion comprobada de lectores XML

DomCdrReader, ApiPeruDev CdrRead, XmlFormat y la entrada de XmlSigned reutilizan ahora el parser seguro. Doce comprobaciones adicionales pasaron despues de reproducir seis fallos previos. La firma se ejercito realmente con un certificado ficticio efimero: documento valido verificado, contenido alterado rechazado y DTD rechazado antes de firmar. No se guardaron claves ni se usaron certificados de clientes. Los algoritmos fiscales heredados no se cambiaron; esta regresion demuestra compatibilidad del cambio de parser, no modernidad criptografica ni aceptacion SUNAT.


## Auditoria oficial posterior e implementacion PDF aislada

Los dos intentos iniciales fallidos se conservan. Posteriormente Composer2.9.4 conPHP8.3 ejecuto audit --locked sin plugins:COMPOSER_ALL_AUDIT.json confirma117avisos/23paquetes y15abandonados; sin dependencias de desarrollo:116/22 y12abandonados. No se confunden con aprobacion de seguridad.

Se implemento y ejecuto un renderer aislado en compatibility/pdf-modern, Dompdf3.1.6. Auditoria de ese lock:0avisos; plantilla original de cotizacion ficticia renderizada y verificada enPHP7.4 y8.3; opciones no autorizadas, papel no admitido y entrada excesiva rechazados. Evidencias PDF_ISOLATED_RUNTIME yCOMPOSER_PDF_AUDIT. El renderer productivo ycomposer.lock del monolito permanecen intactos. Esto es una alternativa de compatibilidad demostrada, no modernizacion completa de facturacion ni aceptacion SUNAT.
