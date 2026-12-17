USE pasajes_gianfranco_pruebas;
DROP TRIGGER IF EXISTS fallo_historial_demo;
DELIMITER //
CREATE TRIGGER fallo_historial_demo BEFORE INSERT ON movimientos FOR EACH ROW
BEGIN
 IF NEW.accion='Cambio confirmado' THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='P07: fallo de movimiento inducido';
 END IF;
END//
DELIMITER ;
