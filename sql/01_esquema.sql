CREATE DATABASE IF NOT EXISTS pasajes_gianfranco_pruebas CHARACTER SET utf8mb4;
USE pasajes_gianfranco_pruebas;
CREATE TABLE IF NOT EXISTS agencias (
 id INT PRIMARY KEY, nombre VARCHAR(40) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS cuentas (
 id INT PRIMARY KEY, usuario VARCHAR(40) NOT NULL UNIQUE, clave VARCHAR(255) NOT NULL,
 agencia_id INT NOT NULL, rol ENUM('agente','supervisor','auditoria') NOT NULL,
 FOREIGN KEY (agencia_id) REFERENCES agencias(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS salidas (
 id INT PRIMARY KEY, codigo VARCHAR(10) NOT NULL UNIQUE, ruta VARCHAR(80) NOT NULL,
 partida DATETIME NOT NULL, tarifa INT UNSIGNED NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS asientos (
 salida_id INT NOT NULL, numero INT NOT NULL, PRIMARY KEY (salida_id,numero),
 FOREIGN KEY (salida_id) REFERENCES salidas(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS boletos (
 id INT PRIMARY KEY, codigo VARCHAR(16) NOT NULL UNIQUE, pasajero VARCHAR(100) NOT NULL,
 agencia_id INT NOT NULL, salida_id INT NOT NULL, asiento INT NOT NULL,
 tarifa INT UNSIGNED NOT NULL, version INT NOT NULL DEFAULT 1,
 CONSTRAINT ocupacion_unica UNIQUE (salida_id,asiento),
 FOREIGN KEY (agencia_id) REFERENCES agencias(id),
 FOREIGN KEY (salida_id,asiento) REFERENCES asientos(salida_id,numero)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS versiones (
 boleto_id INT NOT NULL, numero INT NOT NULL, salida_id INT NOT NULL, asiento INT NOT NULL,
 tarifa INT UNSIGNED NOT NULL, PRIMARY KEY (boleto_id,numero),
 FOREIGN KEY (boleto_id) REFERENCES boletos(id),
 FOREIGN KEY (salida_id,asiento) REFERENCES asientos(salida_id,numero)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS cobros (
 id INT PRIMARY KEY, referencia VARCHAR(20) NOT NULL UNIQUE, boleto_id INT NOT NULL,
 importe INT UNSIGNED NOT NULL, pagado BOOLEAN NOT NULL, utilizado BOOLEAN NOT NULL,
 FOREIGN KEY (boleto_id) REFERENCES boletos(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS solicitudes (
 id INT AUTO_INCREMENT PRIMARY KEY, boleto_id INT NOT NULL, version_origen INT NOT NULL,
 destino INT NOT NULL, asiento INT NOT NULL, referencia VARCHAR(20) NULL,
 estado ENUM('Pendiente','Confirmada','Cancelada') NOT NULL DEFAULT 'Pendiente',
 motivo VARCHAR(500) NULL, cobro_id INT NULL UNIQUE, cobrado INT UNSIGNED NOT NULL DEFAULT 0,
 resuelta_en DATETIME NULL,
 FOREIGN KEY (boleto_id,version_origen) REFERENCES versiones(boleto_id,numero),
 FOREIGN KEY (destino,asiento) REFERENCES asientos(salida_id,numero),
 FOREIGN KEY (cobro_id) REFERENCES cobros(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS movimientos (
 id INT AUTO_INCREMENT PRIMARY KEY, solicitud_id INT NOT NULL, actor_id INT NOT NULL,
 fecha DATETIME NOT NULL, accion VARCHAR(40) NOT NULL, detalle VARCHAR(500) NULL,
 FOREIGN KEY (solicitud_id) REFERENCES solicitudes(id),
 FOREIGN KEY (actor_id) REFERENCES cuentas(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reloj_demo (
 id INT PRIMARY KEY, ahora DATETIME NOT NULL, plazo INT NOT NULL CHECK(plazo>0)
) ENGINE=InnoDB;
DROP PROCEDURE IF EXISTS resumen_cambios;
DELIMITER //
CREATE PROCEDURE resumen_cambios(IN p_actor INT, IN p_agencia INT, IN p_dia DATE)
SQL SECURITY INVOKER READS SQL DATA
BEGIN
 SELECT a.nombre AS agencia, DATE(s.resuelta_en) AS dia, COUNT(*) AS cambios,
        CAST(SUM(s.cobrado)/100 AS DECIMAL(12,2)) AS total_soles
 FROM solicitudes s JOIN boletos b ON b.id=s.boleto_id
 JOIN agencias a ON a.id=b.agencia_id
 JOIN cuentas c ON c.id=p_actor AND c.rol='auditoria' AND c.agencia_id=a.id
 WHERE s.estado='Confirmada' AND (p_agencia=0 OR a.id=p_agencia)
 AND (p_dia IS NULL OR DATE(s.resuelta_en)=p_dia)
 GROUP BY a.id,a.nombre,DATE(s.resuelta_en) ORDER BY DATE(s.resuelta_en),a.nombre;
END//
DELIMITER ;
