<?php
namespace Terminal;

final class Controlador
{
    public function __construct(private ServicioCaso $servicio) {}

    private function campo(array $origen,string $clave): string
    {
        $valor=$origen[$clave] ?? '';
        if (!is_string($valor)) {
            throw new ErrorCaso('Entrada inválida.',400);
        }
        return trim($valor);
    }

    private function id(string $valor): int
    {
        $n=filter_var($valor,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>2147483647]]);
        if (!$n) {
            throw new ErrorCaso('Escribe un identificador válido.',400);
        }
        return $n;
    }

    private function volver(): never
    {
        header('Location: index.php',true,303);
        exit;
    }

    public function procesarPost(?array $actor,string $token): never
    {
        $accion=$this->campo($_POST,'accion');
        if (!$actor && $accion !== 'entrar') {
            $this->volver();
        }
        if (!hash_equals($token,$this->campo($_POST,'token'))) {
            throw new ErrorCaso('Formulario vencido. Vuelve a abrir el portal.',403);
        }
        if ($accion==='entrar') {
            $cuenta=$this->servicio->cuenta($this->campo($_POST,'usuario'));
            if (!$cuenta || !password_verify($this->campo($_POST,'clave'),$cuenta['clave'])) {
                throw new ErrorCaso('Usuario o clave incorrectos.',401);
            }
            unset($cuenta['clave']);
            session_regenerate_id(true);
            $_SESSION=['actor'=>$cuenta];
            $this->volver();
        }
        if ($accion==='salir') {
            $_SESSION=[];
            session_regenerate_id(true);
            $this->volver();
        }
        $id=$this->id($this->campo($_POST,'id'));
        switch ($accion) {
            case 'solicitar':
                $ref=$this->campo($_POST,'referencia');
                if ($ref!=='' && !preg_match('/\A[A-Za-z0-9-]{1,20}\z/',$ref)) {
                    throw new ErrorCaso('Referencia inválida.',400);
                }
                $opcion=$this->campo($_POST,'destino');
                if (!preg_match('/\A[0-9]+:[0-9]+\z/',$opcion)) {
                    throw new ErrorCaso('Elige una salida y asiento.',400);
                }
                [$salida,$asiento]=array_map($this->id(...),explode(':',$opcion));
                $this->servicio->solicitar($actor,$id,$salida,$asiento,$ref===''?null:$ref);
                $_SESSION['mensaje']='Solicitud Pendiente registrada. El asiento se verificará al confirmar.';
                break;
            case 'confirmar':
                $this->servicio->resolver($actor,$id,null);
                $_SESSION['mensaje']='Cambio confirmado. Consulta el boleto vigente y el historial.';
                break;
            case 'cancelar':
                $motivo=$this->campo($_POST,'motivo');
                if (!preg_match('/\A.{1,500}\z/us',$motivo)) {
                    throw new ErrorCaso('Escribe un motivo de 1 a 500 caracteres.',400);
                }
                $this->servicio->resolver($actor,$id,$motivo);
                $_SESSION['mensaje']='Solicitud cancelada. El pasaje sigue vigente.';
                break;
            default:
                throw new ErrorCaso('Acción desconocida.',400);
        }
        $this->volver();
    }

    public function mostrarDetalle(?array $actor,string $token): void
    {
        $mensaje=$_SESSION['mensaje'] ?? '';
        unset($_SESSION['mensaje']);
        $modo='';
        $datos=[];
        $reloj=null;
        if ($actor) {
            $modo=$this->campo($_GET,'vista');
            $reloj=$this->servicio->reloj();
            if (in_array($modo,['resumen','csv'],true)) {
                $a=$this->campo($_GET,'agencia');
                $agencia=$a===''||$a==='0'?0:$this->id($a);
                $dia=$this->campo($_GET,'dia');
                if ($dia!=='' && (!preg_match('/\A\d{4}-\d{2}-\d{2}\z/',$dia)
                    || !checkdate((int)substr($dia,5,2),(int)substr($dia,8,2),(int)substr($dia,0,4)))) {
                    throw new ErrorCaso('Fecha de filtro inválida.',400);
                }
                $filas=$this->servicio->reporte($actor,$agencia,$dia===''?null:$dia);
                if ($modo==='csv') {
                    (new ReporteCsv())->render($filas);
                    return;
                }
            } else {
                $datos=$this->servicio->panel($actor);
            }
        }
        require __DIR__.'/../vistas/panel.php';
    }
}
