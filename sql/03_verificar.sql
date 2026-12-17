USE pasajes_gianfranco_pruebas;
SELECT ahora,plazo FROM reloj_demo;
SELECT b.codigo,v.codigo AS salida,b.asiento,b.tarifa,b.version FROM boletos b JOIN salidas v ON v.id=b.salida_id ORDER BY b.id;
SELECT a.salida_id,a.numero,b.codigo AS titular FROM asientos a
LEFT JOIN boletos b ON b.salida_id=a.salida_id AND b.asiento=a.numero
WHERE (a.salida_id=1 AND a.numero=12) OR (a.salida_id=2 AND a.numero=8) ORDER BY a.salida_id;
SELECT * FROM solicitudes ORDER BY id;
SELECT * FROM versiones WHERE boleto_id=28 ORDER BY numero;
SELECT * FROM cobros ORDER BY id;
SELECT m.solicitud_id,c.usuario,m.fecha,m.accion,m.detalle
FROM movimientos m JOIN cuentas c ON c.id=m.actor_id ORDER BY m.id;
