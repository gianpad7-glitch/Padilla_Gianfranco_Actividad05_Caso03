<?php
namespace Terminal;

interface RepositorioCaso
{
    public function filas(string $sql, array $datos = []): array;
    public function guardar(string $sql, array $datos = []): int;
    public function ultimoId(): int;
    public function transaccion(callable $operacion): mixed;
}
