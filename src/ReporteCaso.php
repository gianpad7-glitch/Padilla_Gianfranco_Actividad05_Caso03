<?php
namespace Terminal;

abstract class ReporteCaso
{
    protected const CAMPOS=['agencia'=>'Agencia','dia'=>'Día','cambios'=>'Cambios','total_soles'=>'Total (S/)'];
    abstract public function render(array $filas): void;
}
