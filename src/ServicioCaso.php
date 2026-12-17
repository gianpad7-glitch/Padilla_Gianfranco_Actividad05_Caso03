<?php
namespace Terminal;

use DateTimeImmutable;
use PDOException;

final class ServicioCaso
{
    public function __construct(private RepositorioCaso $r) {}

    public function cuenta(string $usuario): array
    {
        return $this->r->filas('SELECT * FROM cuentas WHERE usuario=?', [$usuario])[0] ?? [];
    }

    public function reloj(): array
    {
        return $this->r->filas('SELECT ahora,plazo FROM reloj_demo WHERE id=1')[0];
    }

    private function autorizar(array $actor, array $boleto, string $rol): void
    {
        if ($actor['rol'] !== $rol || (int)$actor['agencia_id'] !== (int)$boleto['agencia_id']) {
            throw new ErrorCaso('Tu cuenta no tiene permiso en la agencia emisora de este boleto.',403);
        }
    }

    private function boleto(int $id, bool $bloqueo = false): array
    {
        return $this->r->filas('SELECT * FROM boletos WHERE id=?'.($bloqueo?' FOR UPDATE':''),[$id])[0]
            ?? throw new ErrorCaso('Boleto inexistente.',404);
    }

    private function solicitud(int $id, bool $bloqueo = false): array
    {
        return $this->r->filas('SELECT * FROM solicitudes WHERE id=?'.($bloqueo?' FOR UPDATE':''),[$id])[0]
            ?? throw new ErrorCaso('Solicitud inexistente.',404);
    }

    private function destino(array $b, int $salida, int $asiento): array
    {
        $salidas = array_column($this->r->filas(
            'SELECT * FROM salidas WHERE id IN (?,?) ORDER BY id FOR UPDATE',[$b['salida_id'],$salida]
        ),null,'id');
        $origen = $salidas[$b['salida_id']];
        $d = $salidas[$salida] ?? [];
        if (!$d || $d['ruta'] !== $origen['ruta'] || $d['partida'] <= $origen['partida']) {
            throw new ErrorCaso('El destino debe ser posterior y de la misma ruta.',409);
        }
        if (!$this->r->filas('SELECT 1 FROM asientos WHERE salida_id=? AND numero=?',[$salida,$asiento])) {
            throw new ErrorCaso('El asiento no existe en esa salida.',409);
        }
        return [$origen,$d];
    }

    private function registrar(int $id,array $actor,string $fecha,string $accion,?string $detalle=null): void
    {
        $this->r->guardar('INSERT INTO movimientos(solicitud_id,actor_id,fecha,accion,detalle) VALUES (?,?,?,?,?)',
            [$id,$actor['id'],$fecha,$accion,$detalle]);
    }

    public function solicitar(array $actor,int $boleto,int $salida,int $asiento,?string $ref): void
    {
        $this->r->transaccion(function () use ($actor,$boleto,$salida,$asiento,$ref) {
            $b=$this->boleto($boleto,true);
            $this->autorizar($actor,$b,'agente');
            [, $d]=$this->destino($b,$salida,$asiento);
            if ((int)$b['version'] !== 1) {
                throw new ErrorCaso('El boleto ya utilizó su cambio.',409);
            }
            if ((int)$d['tarifa'] > (int)$b['tarifa'] && $ref === null) {
                throw new ErrorCaso('Indica la referencia del cobro adicional.',400);
            }
            $this->r->guardar('INSERT INTO solicitudes(boleto_id,version_origen,destino,asiento,referencia) VALUES (?,?,?,?,?)',
                [$boleto,$b['version'],$salida,$asiento,$ref]);
            $id=$this->r->ultimoId();
            $this->registrar($id,$actor,$this->reloj()['ahora'],'Solicitud creada');
        });
    }

    public function resolver(array $actor,int $id,?string $motivo): void
    {
        $sol=$this->solicitud($id);
        $boleto=(int)$sol['boleto_id'];
        $this->autorizar($actor,$this->boleto($boleto),'supervisor');
        try {
            $this->r->transaccion(function () use ($actor,$id,$boleto,$motivo) {
                $b=$this->boleto($boleto,true);
                $s=$this->solicitud($id,true);
                $this->autorizar($actor,$b,'supervisor');
                if ($s['estado'] !== 'Pendiente') {
                    throw new ErrorCaso('La solicitud ya fue resuelta.',409);
                }
                $reloj=$this->reloj();
                if ($motivo !== null) {
                    $this->r->guardar("UPDATE solicitudes SET estado='Cancelada',motivo=?,resuelta_en=? WHERE id=?",
                        [$motivo,$reloj['ahora'],$id]);
                    $this->registrar($id,$actor,$reloj['ahora'],'Solicitud cancelada',$motivo);
                    return;
                }
                if ((int)$b['version'] !== 1 || (int)$s['version_origen'] !== (int)$b['version']) {
                    throw new ErrorCaso('El boleto ya cambió o la solicitud no es vigente.',409);
                }
                [$o,$d]=$this->destino($b,(int)$s['destino'],(int)$s['asiento']);
                $limite=(new DateTimeImmutable($o['partida']))->modify('-'.(int)$reloj['plazo'].' minutes');
                if (new DateTimeImmutable($reloj['ahora']) > $limite) {
                    throw new ErrorCaso('Plazo vencido. Última hora permitida: '.$limite->format('H:i').'.',409);
                }
                if ($this->r->filas('SELECT id FROM boletos WHERE salida_id=? AND asiento=? FOR UPDATE',
                    [$s['destino'],$s['asiento']])) {
                    throw new ErrorCaso('El asiento destino está ocupado.',409);
                }
                $diferencia=max(0,(int)$d['tarifa']-(int)$b['tarifa']);
                $cobroId=null;
                if ($diferencia > 0) {
                    $c=$this->r->filas('SELECT * FROM cobros WHERE referencia=? FOR UPDATE',[$s['referencia']])[0] ?? [];
                    if (!$c || (int)$c['boleto_id'] !== $boleto || (int)$c['importe'] !== $diferencia
                        || !(int)$c['pagado'] || (int)$c['utilizado']) {
                        throw new ErrorCaso('Comprobante inválido para este boleto o importe.',409);
                    }
                    $cobroId=$c['id'];
                }

                // Mover la ocupación vigente conserva el asiento anterior en versiones.
                $this->r->guardar('UPDATE boletos SET salida_id=?,asiento=?,tarifa=?,version=2 WHERE id=?',
                    [$s['destino'],$s['asiento'],$d['tarifa'],$boleto]);
                if ($cobroId !== null) {
                    $this->r->guardar('UPDATE cobros SET utilizado=1 WHERE id=?',[$cobroId]);
                }
                $this->r->guardar('INSERT INTO versiones VALUES (?,2,?,?,?)',
                    [$boleto,$s['destino'],$s['asiento'],$d['tarifa']]);
                $this->r->guardar("UPDATE solicitudes SET estado='Confirmada',cobro_id=?,cobrado=?,resuelta_en=? WHERE id=?",
                    [$cobroId,$diferencia,$reloj['ahora'],$id]);
                $this->registrar($id,$actor,$reloj['ahora'],'Cambio confirmado','Cargo aplicado en céntimos: '.$diferencia);
            });
        } catch (PDOException $e) {
            if (in_array((int)($e->errorInfo[1] ?? 0),[1062,1205,1213],true)) {
                throw new ErrorCaso('Conflicto de concurrencia. Consulta el estado vigente.',409);
            }
            throw $e;
        }
    }

    public function panel(array $actor): array
    {
        $agencia=$actor['agencia_id'];
        $boletos=$this->r->filas(
            'SELECT b.*,s.codigo AS viaje,s.ruta,s.partida,so.codigo AS salida_original,so.partida AS partida_original, v.asiento AS asiento_original
             FROM boletos b JOIN salidas s ON s.id=b.salida_id
             JOIN versiones v ON v.boleto_id=b.id AND v.numero=1 JOIN salidas so ON so.id=v.salida_id
             WHERE b.agencia_id=? ORDER BY b.codigo',[$agencia]);
        $solicitudes=$this->r->filas(
            'SELECT q.*,b.codigo,v.codigo AS viaje FROM solicitudes q JOIN boletos b ON b.id=q.boleto_id
             JOIN salidas v ON v.id=q.destino WHERE b.agencia_id=? ORDER BY q.id DESC',[$agencia]);
        $movimientos=$this->r->filas(
            'SELECT m.*,c.usuario FROM movimientos m JOIN cuentas c ON c.id=m.actor_id
             JOIN solicitudes s ON s.id=m.solicitud_id JOIN boletos b ON b.id=s.boleto_id
             WHERE b.agencia_id=? ORDER BY m.id DESC',[$agencia]);
        $alternativas=[];
        foreach ($boletos as $b) {
            $alternativas[$b['id']]=$this->r->filas(
                'SELECT v.id,v.codigo,v.partida,v.tarifa,a.numero FROM salidas v JOIN asientos a ON a.salida_id=v.id
                 LEFT JOIN boletos ocupado ON ocupado.salida_id=a.salida_id AND ocupado.asiento=a.numero
                 WHERE v.ruta=? AND v.partida>? AND ocupado.id IS NULL ORDER BY v.partida,a.numero',[$b['ruta'],$b['partida']]);
        }
        return compact('boletos','solicitudes','movimientos','alternativas');
    }

    public function reporte(array $actor,int $agencia,?string $dia): array
    {
        if ($actor['rol'] !== 'auditoria' || ($agencia && (int)$actor['agencia_id'] !== $agencia)) {
            throw new ErrorCaso('Filtro fuera del ámbito de auditoría.',403);
        }
        return $this->r->filas('CALL resumen_cambios(?,?,?)',[$actor['id'],$agencia,$dia]);
    }
}
