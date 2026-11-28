# Correcciones en curso

Baseline real168/196 reproducido. Clasificacion informativa antes de acciones; personal separado; consulta especifica de servicio usa coincidencia de catalogo actual. No nombres de negocios ni precios en el clasificador.

Primer test de presentacion fallo por un payload parcial de booking sin status. Causa: asumir que todo resultado incluia campos completos. Corregido: transformar solo un booking completo; preservar respuestas parciales verificadas. No se cambio la expectativa del test.

E2E generico fallo: personalizado coincidia con personal, y Profesional formaba parte del nombre. Causa: limites de palabra ausentes en tema de personal. Correccion de token completo, regresion con entidades reales ficticias y repeticion E2E. Calidad500A queda asociada a su hash anterior; nueva muestra requerida.

## Semantic state corrections after independent B
B scored480/500 (96%), but dental and Tattoo44/50 (88%); not accepted. Information about rescheduling incorrectly set reschedule intent, single-digit ISO days were ignored, and known selection changes left unrelated tools exposed. State now uses semantic topic before operation, dates normalize only after checkdate, known booking changes expose the actual next step. Greeting-only inputs expose greeting alone. Regression:54 semantic/presentation assertions,15 state assertions,13 policy assertions,2 new-request assertions passed. Real model regression remains in progress at this checkpoint.

## Fourth company local mapping
The gateway channel was added but the application's private tenant/channel map was not. Sync now persists both while preserving activation state. Native E2E and live HTTP integration must be repeated before marking verified.
