<?php
// print-friendly de resultados individuales (reemplaza al viejo dompdf)
declare(strict_types=1);

$nombreProyecto = $_POST['nombre_proyecto'] ?? 'Proyecto';
$fechaInforme   = $_POST['fecha_informe']   ?? date('Y-m-d');

$modo    = $_POST['modo']    ?? '';
$ksloc   = (float)($_POST['ksloc']   ?? 0);
$eaf     = (float)($_POST['eaf']     ?? 1);
$pm      = (float)($_POST['pm']      ?? 0);
$tdev    = (float)($_POST['tdev']    ?? 0);
$equipo  = (float)($_POST['equipo']  ?? 0);
$salario = (float)($_POST['salario'] ?? 0);
$costo   = (float)($_POST['costo']   ?? 0);

// arrays serializados que envía result.php
$ems       = json_decode($_POST['ems_json']      ?? '[]', true) ?: [];
$pm_fases  = json_decode($_POST['pm_fases_json'] ?? '[]', true) ?: [];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Resultado — PDF</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial,sans-serif;background:#fff;color:#111;margin:24px}
    h1{margin:0 0 12px}
    h3{margin:16px 0 8px}
    table{border-collapse:collapse;width:100%;margin-top:8px}
    th,td{border:1px solid #ddd;padding:6px 8px;text-align:left;font-size:13px}
    th{background:#f3f4f6}
    .pill{display:inline-block;border:1px solid #ddd;border-radius:999px;padding:2px 8px;margin:2px 6px 0 0;font-size:12px}
    .no-print{text-align:right;margin-bottom:8px}
    @media print {.no-print{display:none}}
  </style>
</head>
<body>
  <div class="no-print"><button onclick="window.print()">Imprimir / Guardar como PDF</button></div>

  <h1>Resultados del cálculo (COCOMO ’81 - Intermedio)</h1>
  <div>
    <span class="pill"><b>Proyecto:</b> <?= htmlspecialchars($nombreProyecto) ?></span>
    <span class="pill"><b>Fecha:</b> <?= htmlspecialchars($fechaInforme) ?></span>
    <span class="pill"><b>Modo:</b> <?= htmlspecialchars($modo) ?></span>
    <span class="pill"><b>KSLOC:</b> <?= number_format($ksloc,3,',','.') ?></span>
    <span class="pill"><b>EAF:</b> <?= number_format($eaf,3,',','.') ?></span>
  </div>

  <h3>Resumen</h3>
  <table>
    <tbody>
      <tr><th>PM (persona-mes)</th><td><?= number_format($pm,2,',','.') ?></td></tr>
      <tr><th>TDEV (meses)</th><td><?= number_format($tdev,2,',','.') ?></td></tr>
      <tr><th>Equipo promedio</th><td><?= number_format($equipo,2,',','.') ?></td></tr>
      <tr><th>Salario</th><td><?= number_format($salario,2,',','.') ?></td></tr>
      <tr><th>Costo</th><td><?= number_format($costo,2,',','.') ?></td></tr>
    </tbody>
  </table>

  <h3>EM utilizados</h3>
  <table>
    <thead><tr><th>Factor</th><th>Nivel</th><th>EM</th></tr></thead>
    <tbody>
      <?php if(!$ems): ?>
        <tr><td colspan="3">Sin drivers (EAF=1)</td></tr>
      <?php else: foreach($ems as $cd): ?>
        <tr>
          <td><?= htmlspecialchars($cd['label'] ?? '') ?></td>
          <td><?= htmlspecialchars($cd['nivel'] ?? '') ?></td>
          <td><?= number_format((float)($cd['valor'] ?? 0),2,',','.') ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>

  <h3>Distribución del esfuerzo (PM) por fase</h3>
  <table>
    <thead><tr><th>Fase</th><th>PM</th></tr></thead>
    <tbody>
      <?php foreach($pm_fases as $fase=>$pmf): ?>
        <tr>
          <td><?= htmlspecialchars((string)$fase) ?></td>
          <td><?= number_format((float)$pmf,2,',','.') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
