<?php
declare(strict_types=1);
require_once __DIR__ . '/../logic/ProjectRepo.php';

$ids = $_GET['ids'] ?? [];
if (!is_array($ids)) $ids = [$ids];
$ids = array_values(array_filter(array_map('intval', $ids)));

$items = ProjectRepo::getMany($ids);
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Comparación de proyectos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="style.css" rel="stylesheet">
  <style>
    .container{max-width:1100px;margin:0 auto;padding:16px}
    .nav{display:flex;gap:12px;margin-bottom:12px}
    .link{color:#93c5fd;text-decoration:none}.link:hover{text-decoration:underline}
    .card{background:#0f1629;border:1px solid #1f2a44;border-radius:12px;padding:16px;margin:12px 0}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{border:1px solid #1f2a44;padding:.5rem;text-align:left}
    .row{display:flex;gap:12px;justify-content:space-between;align-items:center;flex-wrap:wrap}
    .btn{background:#2563eb;color:#fff;border:0;border-radius:8px;padding:.6rem .9rem;text-decoration:none;display:inline-block}
    .muted{color:#9ca3af}
  </style>
</head>
<body>
<div class="container">
  <div class="nav">
    <a class="link" href="projects.php">← Mis proyectos</a>
    <a class="link" href="index.php">Inicio</a>
  </div>

  <h1>Comparación de proyectos</h1>

  <?php if (!$items): ?>
    <div class="card">No se recibieron proyectos válidos.</div>
  <?php else: ?>
    <div class="card">
      <table class="table">
        <thead><tr>
          <th>#</th><th>Título</th><th>Fecha</th><th>Modo</th><th>KSLOC</th><th>EAF</th>
          <th>PM</th><th>TDEV</th><th>Equipo</th><th>Salario</th><th>Costo</th>
        </tr></thead>
        <tbody>
          <?php foreach ($items as $i=>$it): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= htmlspecialchars($it['titulo'] ?? '') ?></td>
              <td><?= htmlspecialchars($it['fecha'] ?? '') ?></td>
              <td><?= htmlspecialchars($it['modo'] ?? '') ?></td>
              <td><?= number_format((float)$it['ksloc'],2,',','.') ?></td>
              <td><?= number_format((float)$it['eaf'],3,',','.') ?></td>
              <td><?= number_format((float)$it['pm'],2,',','.') ?></td>
              <td><?= number_format((float)$it['tdev'],2,',','.') ?></td>
              <td><?= number_format((float)$it['equipo'],2,',','.') ?></td>
              <td><?= number_format((float)$it['salario'],2,',','.') ?></td>
              <td><?= number_format((float)$it['costo'],2,',','.') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Selector de métrica + botón PDF + gráfico -->
    <div class="card">
      <div class="row" style="margin-bottom:8px">
        <div>
          <label for="metric" class="muted" style="margin-right:8px">Métrica a graficar:</label>
          <select id="metric">
            <option value="pm" selected>PM (persona-mes)</option>
            <option value="tdev">TDEV (meses)</option>
            <option value="equipo">Equipo</option>
            <option value="costo">Costo</option>
          </select>
        </div>

        <form method="get" action="compare_print.php" target="_blank" style="margin-left:auto">
          <?php foreach ($ids as $id): ?>
            <input type="hidden" name="ids[]" value="<?= (int)$id ?>">
          <?php endforeach; ?>
          <button type="submit" class="btn">📄 Imprimir / Guardar PDF</button>
        </form>
      </div>

      <canvas id="cmpChart" height="120"></canvas>
      <p class="muted" style="margin:.5rem 0 0">
        El gráfico muestra la métrica seleccionada para cada proyecto. Cambiá la métrica con el selector.
      </p>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function(){
  const rows = <?= json_encode($items, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
  const labels = rows.map(r => r.titulo || r.modo || 'Proyecto');
  const series = {
    pm:     rows.map(r => parseFloat(r.pm     || 0)),
    tdev:   rows.map(r => parseFloat(r.tdev   || 0)),
    equipo: rows.map(r => parseFloat(r.equipo || 0)),
    costo:  rows.map(r => parseFloat(r.costo  || 0)),
  };
  const labelMap = { pm:'PM (persona-mes)', tdev:'TDEV (meses)', equipo:'Equipo', costo:'Costo' };
  const fmt = (n)=> new Intl.NumberFormat('es-AR',{maximumFractionDigits:2}).format(n);

  const ctx = document.getElementById('cmpChart').getContext('2d');
  let metric = 'pm';
  const chart = new Chart(ctx, {
    type:'bar',
    data:{ labels, datasets:[{ label: labelMap[metric], data: series[metric] }] },
    options:{
      responsive:true,
      plugins:{
        legend:{display:true},
        tooltip:{ callbacks:{label:(c)=> `${c.dataset.label}: ${fmt(c.parsed.y)}` } }
      },
      scales:{ y:{ beginAtZero:true } }
    }
  });

  document.getElementById('metric').addEventListener('change', (e)=>{
    metric = e.target.value;
    chart.data.datasets[0].label = labelMap[metric];
    chart.data.datasets[0].data  = series[metric];
    chart.update();
  });
})();
</script>
</body>
</html>
