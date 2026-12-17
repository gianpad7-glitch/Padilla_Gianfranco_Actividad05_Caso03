<?php
namespace Terminal;

use PDO;
use Throwable;

final class RepositorioPDO implements RepositorioCaso
{
    public function __construct(private PDO $pdo) {}

    public function filas(string $sql, array $datos = []): array
    {
        $q = $this->pdo->prepare($sql);
        $q->execute($datos);
        $filas = $q->fetchAll(PDO::FETCH_ASSOC);
        $q->closeCursor();
        return $filas;
    }

    public function guardar(string $sql, array $datos = []): int
    {
        $q = $this->pdo->prepare($sql);
        $q->execute($datos);
        return $q->rowCount();
    }

    public function ultimoId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    public function transaccion(callable $operacion): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $valor = $operacion();
            $this->pdo->commit();
            return $valor;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
