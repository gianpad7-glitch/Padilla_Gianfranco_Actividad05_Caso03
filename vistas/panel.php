<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Terminal terrestre</title><link rel="stylesheet" href="estilo.css"></head>
<body><header><nav><a href="index.php"><strong>Terminal terrestre</strong></a>
<?php if ($actor): ?>
<?php if ($actor['rol']==='auditoria'): ?><a href="?vista=resumen">Resumen</a><?php endif; ?>
<form method="post"><span><?=h($actor['usuario'])?></span>
<input type="hidden" name="token" value="<?=h($token)?>"><button name="accion" value="salir">Salir</button></form>
<?php endif; ?></nav></header>
<main>
<?php if (!$actor): ?>
<section class="acceso"><h1>Acceso al terminal</h1>
<form method="post" class="campos"><input type="hidden" name="token" value="<?=h($token)?>">
<label>Usuario<input name="usuario" autocomplete="username" required></label>
<label>Contraseña<input type="password" name="clave" autocomplete="current-password" required></label>
<button name="accion" value="entrar">Entrar</button></form></section>
<?php else: ?>
<p class="reloj">Reloj de prueba <strong><?=h($reloj['ahora'])?></strong> · Plazo <?=h($reloj['plazo'])?> min</p>
<?php if ($mensaje): ?><p class="exito" role="status"><?=h($mensaje)?></p><?php endif; ?>
<?php if ($modo==='resumen'): ?>
<section><h1>Cambios por agencia y día</h1>
<form method="get" class="fila">
<input type="hidden" name="vista" value="resumen">
<label>Agencia<select name="agencia"><option value="0">Mi ámbito</option>
<option value="<?=h($actor['agencia_id'])?>" <?=$agencia?'selected':''?>><?=h((int)$actor['agencia_id']===1?'Ilo':'Moquegua')?></option></select></label>
<label>Día<input type="date" name="dia" value="<?=h($dia)?>"></label><button>Consultar</button>
<a href="<?=h('?'.http_build_query(['vista'=>'csv','dia'=>$dia,'agencia'=>$agencia]))?>">Exportar CSV</a></form>
<div class="tabla"><?php (new \Terminal\ReporteVista())->render($filas); ?></div></section>
<?php else: ?>
<h1>Boletos y solicitudes</h1>
<?php foreach ($datos['boletos'] as $b): ?>
<section><h2><?=h($b['codigo'].' · '.$b['pasajero'])?></h2>
<p><?=h($b['ruta'])?> · <?=h($b['viaje'].' / '.$b['partida'])?> · Asiento <?=h($b['asiento'])?> · <?=h(soles($b['tarifa']))?> · Versión <?=h($b['version'])?></p>
<p>Viaje original · <?=h($b['salida_original'].' · '.$b['partida_original'].' · asiento '.$b['asiento_original'])?></p>
<?php $opciones=$datos['alternativas'][$b['id']]; ?>
<?php if ($opciones): ?><details><summary>Salidas posteriores y asientos libres</summary>
<ul><?php foreach ($opciones as $s): ?><li><?=h($s['codigo'].' · '.$s['partida'].' · asiento '.$s['numero'].' · '.soles($s['tarifa']))?></li><?php endforeach; ?></ul></details><?php endif; ?>
<?php if ($actor['rol']==='agente' && (int)$b['version']===1 && $opciones): ?>
<form method="post" class="fila"><input type="hidden" name="id" value="<?=h($b['id'])?>">
<input type="hidden" name="token" value="<?=h($token)?>">
<label>Salida y asiento<select name="destino" required>
<?php foreach ($opciones as $s): ?><option value="<?=h($s['id'].':'.$s['numero'])?>"><?=h($s['codigo'].' · asiento '.$s['numero'].' · '.soles($s['tarifa']))?></option><?php endforeach; ?>
</select></label><label>Referencia de pago<input name="referencia" maxlength="20"></label>
<button name="accion" value="solicitar">Solicitar cambio</button></form>
<?php endif; ?></section>
<?php endforeach; ?>
<section><h2>Solicitudes</h2>
<div class="tabla"><table><thead><tr><th>ID</th><th>Boleto</th><th>Destino</th><th>Referencia</th><th>Estado</th><th>Cobrado</th><th>Motivo</th></tr></thead>
<tbody><?php foreach ($datos['solicitudes'] as $s): ?><tr>
<td><?=h($s['id'])?></td><td><?=h($s['codigo'])?></td><td><?=h($s['viaje'].' · '.$s['asiento'])?></td>
<td><?=h($s['referencia']??'—')?></td><td><?=h($s['estado'])?></td><td><?=h(soles($s['cobrado']))?></td><td><?=h($s['motivo']??'—')?></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php if ($actor['rol']==='supervisor'): ?>
<form method="post" class="fila"><input type="hidden" name="token" value="<?=h($token)?>">
<label>ID de solicitud<input name="id" inputmode="numeric" required></label>
<button name="accion" value="confirmar">Confirmar cambio</button>
<label>Motivo de cancelación<input name="motivo" maxlength="500"></label>
<button name="accion" value="cancelar">Cancelar solicitud</button></form>
<?php endif; ?></section>
<section><h2>Historial de movimientos</h2>
<?php foreach ($datos['movimientos'] as $m): ?>
<p>#<?=h($m['solicitud_id'])?> · <?=h($m['usuario'].' · '.$m['fecha'].' · '.$m['accion'])?>
<?= $m['detalle'] ? ' · '.h($m['detalle']) : '' ?></p>
<?php endforeach; ?></section>
<?php endif; ?><?php endif; ?>
</main></body></html>
