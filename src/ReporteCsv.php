<?php
namespace Terminal;

final class ReporteCsv extends ReporteCaso
{
    public function render(array $filas): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="cambios.csv"');
        $out=fopen('php://output','wb');
        fputcsv($out,array_values(self::CAMPOS),',','"','');
        foreach ($filas as $f) {
            fputcsv($out,array_map(fn($k)=>$f[$k],array_keys(self::CAMPOS)),',','"','');
        }
        fclose($out);
    }
}
