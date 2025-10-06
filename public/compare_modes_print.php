<?php
// public/compare_modes_print.php
declare(strict_types=1);
require_once __DIR__ . '/../logic/Cocomo.php';

$base  = $_POST ?: [];
$modos = ['organico'=>'Orgánico','semi'=>'Semiacoplado','empotrado'=>'Empotrado'];

$resultados = [];
foreach (array_keys($modos) as $m) {
  $in = $base; $in['modo'] = $m;
  $r = Cocomo::calcular($in);
  if (!empty($r['ok'])) $resultados[$m] = $r;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Comparación de modos — PDF</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial,sans-serif;background:#fff;color:#111;margin:24px}
    h1{margin:0 0 12px}
    table{border-collapse:collapse;width:100%;margin-top:8px}
    th,td{border:1px solid #ddd;padding:6px 8px;text-align:left;font-size:13px}
    th{background:#f3f4f6}
    .pill{display:inline-block;border:1px solid #ddd;border-radius:999px;padding:2px 8px;margin-right:6px;font-size:12px}
    .no-print{margin-bottom:8px;text-align:right}
    @media print {.no-print{display:none}}
  </style>
</head>
<body>
  <div class="no-print"><button onclick="window.print()">Imprimir / Guardar como PDF</button></div>

  <h1>Comparación de modos (mismo proyecto)</h1>
  <div style="margin:6px 0 12px">
    <?php if(!empty($base['nombre_proyecto'])): ?>
      <span class="pill">Proyecto: <b><?= htmlspecialchars($base['nombre_proyecto']) ?></b></span>
    <?php endif; ?>
    <?php if(!empty($base['fecha_informe'])): ?>
      <span class="pill">Fecha: <b><?= htmlspecialchars($base['fecha_informe']) ?></b></span>
    <?php endif; ?>
    <?php if(!empty($base['ksloc'])): ?>
      <span class="pill">KSLOC: <b><?= htmlspecialchars($base['ksloc']) ?></b></span>
    <?php endif; ?>
    <?php if(!empty($base['salario'])): ?>
      <span class="pill">Salario: <b><?= htmlspecialchars($base['salario']) ?></b></span>
    <?php endif; ?>
    <?php if ($resultados): ?>
      <span class="pill">EAF: <b><?= number_format((reset($resultados)['eaf'] ?? 1),3,',','.') ?></b></span>
    <?php endif; ?>
  </div>

  <table>
    <thead>
      <tr><th>Modo</th><th>PM</th><th>TDEV (meses)</th><th>Equipo</th><th>Costo</th></tr>
    </thead>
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
</body>
</html>
