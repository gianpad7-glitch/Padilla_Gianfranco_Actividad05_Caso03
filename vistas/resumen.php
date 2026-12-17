<table><thead><tr><?php foreach ($columnas as $c): ?><th><?=h($c)?></th><?php endforeach; ?></tr></thead>
<tbody><?php foreach ($filas as $f): ?><tr><?php foreach ($columnas as $k=>$c): ?><td><?=h($f[$k])?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table>
<?php if (!$filas): ?><p>No hay cambios confirmados para los filtros elegidos.</p><?php endif; ?>
