<?php
declare(strict_types=1);
use Terminal\{Controlador,ErrorCaso,RepositorioPDO,ServicioCaso};

require __DIR__.'/../vendor/autoload.php';
date_default_timezone_set('America/Lima');
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=UTF-8');

function h(mixed $valor): string
{
    return htmlspecialchars((string)$valor,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
}
function soles(int $centimos): string
{
    return 'S/ '.number_format($centimos/100,2,'.','');
}
try {
    $dir=__DIR__.'/../config/';
    $cfg=require is_file($dir.'local.php')?$dir.'local.php':$dir.'ejemplo.php';
    $pdo=new PDO("mysql:host={$cfg['host']};port={$cfg['puerto']};dbname={$cfg['base']};charset=utf8mb4",
        $cfg['usuario'],$cfg['clave'],[PDO::ATTR_EMULATE_PREPARES=>false]);
    $control=new Controlador(new ServicioCaso(new RepositorioPDO($pdo)));
    $token=$_SESSION['token'] ??= bin2hex(random_bytes(32));
    $actor=$_SESSION['actor'] ?? null;
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        $control->procesarPost($actor,$token);
    }
    $control->mostrarDetalle($actor,$token);
} catch (ErrorCaso $e) {
    http_response_code($e->getCode());
    $error=$e->getCode().' · '.$e->getMessage();
    require __DIR__.'/../vistas/error.php';
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $error='500 · No se pudo completar la operación. Si hubo una transacción, sus escrituras fueron revertidas.';
    require __DIR__.'/../vistas/error.php';
}
