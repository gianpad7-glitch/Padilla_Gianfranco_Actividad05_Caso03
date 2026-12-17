-- Restaura únicamente el conjunto ficticio de práctica de esta base dedicada.
USE pasajes_gianfranco_pruebas;
DROP TRIGGER IF EXISTS fallo_historial_demo;
START TRANSACTION;
DELETE FROM movimientos;
DELETE FROM solicitudes;
DELETE FROM cobros;
DELETE FROM versiones;
DELETE FROM boletos;
DELETE FROM asientos;
DELETE FROM salidas;
DELETE FROM cuentas;
DELETE FROM agencias;
DELETE FROM reloj_demo;
INSERT INTO agencias VALUES (1,'Ilo'),(2,'Moquegua');
INSERT INTO cuentas VALUES
(1,'agente_ilo','$2y$10$5kDYL2jl1KOdL3ercLkSo.NVRjZQ0.eXP0S.7fGKy/wH7/ala6qIK',1,'agente'),
(2,'supervisor_ilo','$2y$10$5kDYL2jl1KOdL3ercLkSo.NVRjZQ0.eXP0S.7fGKy/wH7/ala6qIK',1,'supervisor'),
(3,'supervisor_moquegua','$2y$10$5kDYL2jl1KOdL3ercLkSo.NVRjZQ0.eXP0S.7fGKy/wH7/ala6qIK',2,'supervisor'),
(4,'auditoria_ilo','$2y$10$5kDYL2jl1KOdL3ercLkSo.NVRjZQ0.eXP0S.7fGKy/wH7/ala6qIK',1,'auditoria');
INSERT INTO salidas VALUES
(1,'V1','Ilo → Arequipa','2026-12-16 15:00:00',4500),
(2,'V2','Ilo → Arequipa','2026-12-16 18:30:00',5300),
(3,'V3','Ilo → Arequipa','2026-12-16 20:00:00',4500);
INSERT INTO asientos VALUES (1,8),(1,9),(1,12),(2,8),(2,9),(2,12),(3,8),(3,9),(3,12);
INSERT INTO boletos VALUES (28,'B-28','Elena Torres',1,1,12,4500,1),
(29,'B-29','Luis Paredes',2,2,9,5300,1);
INSERT INTO versiones SELECT id,version,salida_id,asiento,tarifa FROM boletos;
INSERT INTO cobros VALUES (90,'C-90',28,800,1,0);
INSERT INTO solicitudes (id,boleto_id,version_origen,destino,asiento,referencia)
VALUES (1,28,1,2,8,'C-90');
INSERT INTO reloj_demo VALUES (1,'2026-12-16 14:00:00',60);
INSERT INTO movimientos (solicitud_id,actor_id,fecha,accion)
VALUES (1,1,'2026-12-16 13:55:00','Solicitud creada');
COMMIT;
