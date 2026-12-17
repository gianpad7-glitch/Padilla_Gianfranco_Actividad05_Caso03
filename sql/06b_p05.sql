USE pasajes_gianfranco_pruebas;
START TRANSACTION;
UPDATE salidas SET tarifa=4500 WHERE id=2;
UPDATE solicitudes SET referencia=NULL WHERE id=1;
COMMIT;
