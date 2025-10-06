<?php
// public/compare_print.php
declare(strict_types=1);
require_once __DIR__ . '/../logic/ProjectRepo.php';

$ids = $_GET['ids'] ?? [];
$ids = array_values(array_filter(array_map('intval', (array)$ids)));
$rows = ProjectRepo::getMany($ids);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Comparación de proyectos — PDF</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial,sans-serif;background:#fff;color:#111;margin:24px}
    h1{margin:0 0 12px}
    table{border-collapse:collapse;width:100%;margin-top:8px}
    th,td{border:1px solid #ddd;padding:6px 8px;text-align:left;font-size:13px}
    th{background:#f3f4f6}
    .meta{color:#555;font-size:12px}
    @media print {.no-print{display:none}}
  </style>
</head>
<body>
  <div class="no-print" style="text-align:right;margin-bottom:8px">
    <button onclick="window.print()">Imprimir / Guardar como PDF</button>
  </div>

  <h1>Comparación de proyectos</h1>
  <div class="meta">Generado: <?= date('Y-m-d H:i') ?></div>

  <table>
    <thead>
      <tr>
        <th>#</th><th>Título</th><th>Fecha</th><th>Modo</th>
        <th>KSLOC</th><th>EAF</th><th>PM</th><th>TDEV</th><th>Equipo</th><th>Salario</th><th>Costo</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=1; foreach ($rows as $r): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($r['titulo'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['fecha'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['modo'] ?? '') ?></td>
          <td><?= number_format((float)$r['ksloc'],2,',','.') ?></td>
          <td><?= number_format((float)$r['eaf'],3,',','.') ?></td>
          <td><?= number_format((float)$r['pm'],2,',','.') ?></td>
          <td><?= number_format((float)$r['tdev'],2,',','.') ?></td>
          <td><?= number_format((float)$r['equipo'],2,',','.') ?></td>
          <td><?= number_format((float)$r['salario'],2,',','.') ?></td>
          <td><?= number_format((float)$r['costo'],2,',','.') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
