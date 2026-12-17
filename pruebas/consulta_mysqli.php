<?php
declare(strict_types=1);
if (PHP_SAPI!=='cli') { http_response_code(404); exit; }
$dir=__DIR__.'/../config/';
$c=require is_file($dir.'local.php')?$dir.'local.php':$dir.'ejemplo.php';
mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
try {
    $db=new mysqli($c['host'],$c['usuario'],$c['clave'],$c['base'],$c['puerto']);
    $db->set_charset('utf8mb4');
    $db->query('START TRANSACTION READ ONLY');
    $codigo=$argv[1] ?? 'B-28';
    $salida=['esquema'=>$db->query('SELECT DATABASE()')->fetch_row()[0]];
    foreach ([
        'vigente'=>'SELECT b.codigo,s.codigo AS salida,b.asiento,b.tarifa,b.version FROM boletos b JOIN salidas s ON s.id=b.salida_id WHERE b.codigo=?',
        'versiones'=>'SELECT v.numero,s.codigo AS salida,v.asiento,v.tarifa FROM versiones v JOIN boletos b ON b.id=v.boleto_id JOIN salidas s ON s.id=v.salida_id WHERE b.codigo=? ORDER BY v.numero',
        'solicitudes'=>'SELECT q.id,q.estado,q.cobrado,q.cobro_id,q.resuelta_en FROM solicitudes q JOIN boletos b ON b.id=q.boleto_id WHERE b.codigo=? ORDER BY q.id',
        'cobros'=>'SELECT p.referencia,p.importe,p.pagado,p.utilizado FROM cobros p JOIN boletos b ON b.id=p.boleto_id WHERE b.codigo=?',
        'movimientos'=>'SELECT m.accion,m.fecha,c.usuario,m.detalle FROM movimientos m JOIN cuentas c ON c.id=m.actor_id JOIN solicitudes q ON q.id=m.solicitud_id JOIN boletos b ON b.id=q.boleto_id WHERE b.codigo=? ORDER BY m.id',
    ] as $seccion=>$sql) {
        $q=$db->prepare($sql);
        $q->bind_param('s',$codigo);
        $q->execute();
        $salida[$seccion]=$q->get_result()->fetch_all(MYSQLI_ASSOC);
        $q->close();
    }
    $db->rollback();
    echo json_encode($salida,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),PHP_EOL;
} catch (mysqli_sql_exception $e) {
    fwrite(STDERR,"No se pudo consultar la base de pruebas.\n");
    exit(1);
}
