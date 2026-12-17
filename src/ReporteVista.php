<?php
namespace Terminal;

final class ReporteVista extends ReporteCaso
{
    public function render(array $filas): void
    {
        $columnas=self::CAMPOS;
        require __DIR__.'/../vistas/resumen.php';
    }
}
