USE pasajes_gianfranco_pruebas;
START TRANSACTION;
INSERT INTO boletos VALUES (30,'B-30','Venta de ventanilla',2,2,8,5300,1);
INSERT INTO versiones SELECT id,version,salida_id,asiento,tarifa FROM boletos WHERE id=30;
COMMIT;
