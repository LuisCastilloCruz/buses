# H: controles previos a cualquier inferencia

La muestra tiene500turnos nuevos,20conversaciones y10perfiles ficticios. Las etiquetas fueron redactadas por el asistente; no hay revision humana ni puntuacion linguistica.

Antes de ejecutar se corrigio el formato de las expectativas de memoria para usar `selection` (los campos sueltos no se evaluan). Se agregaron verificaciones de tema en los argumentos de busqueda documental: no basta con elegir knowledge_search. Ninguna herramienta esperada se cambio y no se observaron respuestas de H.

FROZEN_500_H.json documenta el primer sellado, anterior a este endurecimiento. Debe generarse un sello final separado despues de las correcciones pendientes de recuperacion nativa y antes de ejecutar H. No usar el sello inicial para afirmar que las expectativas actuales coinciden. Si H se utiliza para corregir el producto, se convierte en regresion conocida.
