<?php
declare(strict_types=1);
require_once __DIR__ . '/../logic/Cocomo.php';

$base  = $_POST ?: [];
$fecha = $base['fecha_informe'] ?? date('Y-m-d');

$modos = [
  'organico'  => 'Orgánico',
  'semi'      => 'Semiacoplado',
  'empotrado' => 'Empotrado',
];

$resultados = [];
foreach (array_keys($modos) as $m) {
  $in = $base; $in['modo'] = $m;
  $r  = Cocomo::calcular($in);
  if (!empty($r['ok'])) $resultados[$m] = $r;
}
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Comparar modos (mismo proyecto)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="style.css" rel="stylesheet">
  <style>
    .container{max-width:1100px;margin:0 auto;padding:16px}
    .card{background:#0f1629;border:1px solid #1f2a44;border-radius:12px;padding:16px;margin:12px 0}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{border:1px solid #1f2a44;padding:.5rem;text-align:left}
    .kpi{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
    .pill{background:#102040;border:1px solid #1f2a44;border-radius:999px;padding:.3rem .6rem}
    .btn{background:#2563eb;color:#fff;border:0;border-radius:8px;padding:.6rem .9rem;text-decoration:none;display:inline-block}
  </style>
</head>
<body>
<div class="container">
  <a href="form.php" style="color:#93c5fd;text-decoration:none">← Volver</a>
  <h1>Comparación de modos (mismo proyecto)</h1>

  <div class="card">
    <div class="kpi">
      <?php if(!empty($base['nombre_proyecto'])): ?>
        <div class="pill">Proyecto: <b><?= htmlspecialchars($base['nombre_proyecto']) ?></b></div>
      <?php endif; ?>
      <div class="pill">Fecha: <b><?= htmlspecialchars($fecha) ?></b></div>
      <div class="pill">KSLOC: <b><?= htmlspecialchars($base['ksloc'] ?? '') ?></b></div>
      <div class="pill">Salario: <b><?= htmlspecialchars($base['salario'] ?? '') ?></b></div>
      <div class="pill">EAF: <b><?= number_format((reset($resultados)['eaf'] ?? 1),3,',','.') ?></b></div>

      <!-- Botón PDF -->
      <form action="compare_modes_print.php" method="post" target="_blank" style="margin-left:auto">
        <?php foreach ($_POST as $k=>$v): ?>
          <?php if (is_array($v)): foreach ($v as $k2=>$v2): ?>
            <input type="hidden" name="<?= htmlspecialchars($k) ?>[<?= htmlspecialchars($k2) ?>]" value="<?= htmlspecialchars($v2) ?>">
          <?php endforeach; else: ?>
            <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars($v) ?>">
          <?php endif; ?>
        <?php endforeach; ?>
        <button class="btn" type="submit">📄 Imprimir / Guardar PDF</button>
      </form>
    </div>
  </div>

  <div class="card">
    <table class="table">
      <thead><tr>
        <th>Modo</th><th>PM</th><th>TDEV (meses)</th><th>Equipo</th><th>Costo</th>
      </tr></thead>
      <tbody>
        <?php foreach ($resultados as $k=>$r): ?>
        <tr>
          <td><?= htmlspecialchars($modos[$k]) ?></td>
          <td><?= number_format($r['pm'],2,',','.') ?></td>
          <td><?= number_format($r['tdev'],2,',','.') ?></td>
          <td><?= number_format($r['equipo'],2,',','.') ?></td>
          <td><?= number_format($r['costo'],2,',','.') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
