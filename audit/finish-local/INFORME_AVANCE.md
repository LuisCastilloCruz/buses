# MultiFactura + AiReception: avance verificable de finalizacion local

Estado: en ejecucion. No acredita finalizacion, calidad linguistica humana ni aptitud productiva.

## Plataforma conservada

Se trabaja exclusivamente en `finish-local`, rama `feature/multifactura-aireception-finish-local`, derivada de `b91ac53bb7aa35eb027eaf9727ab8cc9a713714a`. Se conservan el login, layout, dashboard, menus, usuarios, permisos, POS y facturacion de MultiFactura. No se modificaron la instalacion original, otras versiones, servidores ni clientes productivos. No se hizo merge.

El commit funcional actual es `8745163b9e8d005a1b6c23e12bdb0d38b8898e12`. CI [46213152542](https://github.com/LuisCastilloCruz/buses/actions/runs/46213152542) aprobada. El sello I se publico en a3601ddb antes de inferir. Las correcciones posteriores se publicaron en la misma rama; no se crearon nuevas versiones paralelas.

## Implementacion y pruebas

- Memoria conversacional estructurada y seleccion por dimensiones. Las consultas informativas no cambian preferencias; cambios ambiguos o fechas invalidas revocan propuestas y confirmaciones antiguas.
- Herramientas limitadas por capacidad y valores verificados. El modelo propone; el backend autoriza, revalida y persiste mediante BookingService. No ejecuta SQL del modelo.
- Agenda generica configurable sin depender de Tattoo/Odontologia, usando las tablas y transacciones canonicas. Alta de cuarta empresa probada mediante el administrador original.
- Catalogos, politicas y conocimiento por empresa, con aprobacion, versiones y aislamiento. No se inventan beneficios ante una pregunta de fidelizacion.
- Fechas relativas, DD/MM/YYYY y AM/PM corregidas; conservacion de servicio/profesional y rechazo de confirmaciones obsoletas comprobados en MySQL.
- Recuperacion de respuesta local persistida tras perder el acuse: una inferencia y una cuota. Las salidas inciertas posteriores al envio no se reintentan indiscriminadamente.
- Guardas de RAM activas antes de inferir. Rechazo por recursos distinguido de fallo del modelo. Politica de retencion conservada por canal y entre arranques.

Evidencia detallada y limites: [TEST_RESULTS.md](TEST_RESULTS.md), [ERRORS_FIXED.md](ERRORS_FIXED.md), [ACCEPTANCE.md](ACCEPTANCE.md).

## Coherencia real

Se preservan los resultados iniciales fallidos y todas las regresiones. H independiente obtuvo 496/500 (99,2%), con minimo 98% por giro. Los cuatro fallos administrativos se corrigieron; la repeticion conocida obtuvo 500/500, que no se presenta como generalizacion. La muestra I contiene 500 turnos nuevos y diez perfiles nuevos, con codigo y expectativas congelados antes de ejecutarla. Su resultado fue 466/500 (93,2%), no aprobado. Se conservaron los 34 fallos, se corrigieron sus causas y se esta repitiendo I como regresion conocida. J, con otros 500 turnos nuevos, esta preparada y aun no se ejecuto.

Las evaluaciones usan Qwen3 1.7B real, estado y politicas PHP reales, pero datos transaccionales sinteticos. No son 500 reservas MySQL. Las comprobaciones nativas acreditan la persistencia por separado. Las plantillas compartidas correlacionan los turnos; no constituyen una garantia poblacional.

La revision linguistica humana sigue pendiente. No hay puntuacion subjetiva inventada. [Rubrica](HUMAN_REVIEW.md).

## Reservas y rendimiento nativos

E2E real: 42 comprobaciones por cada uno de Dental, Tattoo y empresa generica, usando Ollama, gateway, BookingService, MySQL y outbox simulada. Se conservaron dos fallos intermedios por RAM antes de su correccion y repeticion.

Carga de conversaciones completas: un worker Laravel, niveles 1/2/3 clientes, seis conversaciones, 102 turnos y 701,20 segundos totales. p95 de 11,95/23,29/35,68 segundos, dentro de los objetivos previos de 20/40/60 segundos. Se verifico estado fisico de citas, mensajes duplicados, consumo y outbox. [Resultados](NATIVE_QUEUE_RESULTS.md).

No es inferencia GPU paralela, ni carga constante durante todo el periodo, ni capacidad productiva. Cinco clientes no se han ejecutado. El tiempo al primer token no se mide porque se usan respuestas estructuradas sin streaming.

## Seguridad y dependencias

Controles locales de autenticacion, aislamiento, XML, serializacion, firma no fiscal y rutas privadas aprobados en su alcance. El monolito conserva 117 avisos en 23 paquetes y 15 paquetes abandonados. No se presenta el gateway como solucion a esos avisos.

La alternativa PDF aislada con Dompdf3.1.6 paso auditoria y pruebas reales en PHP7.4/8.3 con una plantilla original ficticia. No sustituye automaticamente el renderer del sistema. La modernizacion global esta impedida por incompatibilidades comprobadas de Laravel/Hyn y requiere migracion adicional. [Seguridad](SECURITY_TARGETED.md).

## Integraciones externas y recuperacion

Meta: webhooks sinteticos firmados y outbox simulada; no conectado. OpenAI comercial: desactivado. Worker privado: contrato y ejecutable probados con TLS local, Ollama y recuperacion de acuse; no conectado a un VPS. No hay emisiones SUNAT, cobros ni pacientes reales.

Cinco bases ficticias se restauraron en una instancia aislada, con 1425 tablas y digests iguales. La cadena Git se recupero desde respaldos privados sin reutilizar objetos del repositorio activo. Falta repetir el respaldo del estado final posterior a las nuevas pruebas.

## Uso local y pendientes

[RUNBOOK.md](RUNBOOK.md) contiene comandos, URLs, perfiles de prueba y reanudacion. Las credenciales permanecen en archivos privados fuera de Git; no se copian desde produccion. Las capturas publicadas corresponden a Chrome real y datos ficticios.

Pendientes inmediatos: terminar la regresion I, ejecutar J independiente despues de congelar el codigo, repetir los flujos nativos afectados, verificar respaldo final y publicar evidencia final. Dependencias externas: revision humana de naturalidad, validacion profesional/legal del alcance clinico y sandbox autorizado de proveedores. No se declara terminado ni apto para produccion.
