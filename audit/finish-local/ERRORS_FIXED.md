# Correcciones en curso

Baseline real168/196 reproducido. Clasificacion informativa antes de acciones; personal separado; consulta especifica de servicio usa coincidencia de catalogo actual. No nombres de negocios ni precios en el clasificador.

Primer test de presentacion fallo por un payload parcial de booking sin status. Causa: asumir que todo resultado incluia campos completos. Corregido: transformar solo un booking completo; preservar respuestas parciales verificadas. No se cambio la expectativa del test.

E2E generico fallo: personalizado coincidia con personal, y Profesional formaba parte del nombre. Causa: limites de palabra ausentes en tema de personal. Correccion de token completo, regresion con entidades reales ficticias y repeticion E2E. Calidad500A queda asociada a su hash anterior; nueva muestra requerida.
