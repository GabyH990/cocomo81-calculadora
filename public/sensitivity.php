<?php
// public/sensitivity.php — Análisis de sensibilidad (impacto de un factor manteniendo el resto constante)
declare(strict_types=1);

require_once __DIR__ . '/../logic/Cocomo.php';

// Compatibilidad si tus clases usan namespace Logic\
if (class_exists('\\Logic\\Cocomo') && !class_exists('Cocomo')) {
  class_alias('\\Logic\\Cocomo', 'Cocomo');
}

$basePost = $_POST ?? [];
$factor   = $basePost['factor'] ?? null;

// Si llegaste sin POST (desde el Home), mostramos guía
$driversDef = Cocomo::drivers();
$hasPayload = !empty($basePost) && isset($basePost['ksloc']); // cuando venís desde result.php/form.php

// Normalizar estructura de drivers del form (por si no vino)
if (!isset($basePost['drivers']) || !is_array($basePost['drivers'])) {
  $basePost['drivers'] = [];
}

$comparaciones = [];
$nivelesDef = [];

// Intentar resolver el array de niveles desde la definición de Cocomo
if ($factor && isset($driversDef[$factor])) {
  // La clave puede ser 'niveles' o 'levels' según tu Cocomo.php
  if (isset($driversDef[$factor]['niveles']) && is_array($driversDef[$factor]['niveles'])) {
    $nivelesDef = $driversDef[$factor]['niveles']; // ['Muy Bajo' => 0.75, ...]
  } elseif (isset($driversDef[$factor]['levels']) && is_array($driversDef[$factor]['levels'])) {
    $nivelesDef = $driversDef[$factor]['levels'];
  }
}

// Si hay datos -> generar comparaciones variando solo el factor elegido
if ($hasPayload && $factor && $nivelesDef) {
  foreach ($nivelesDef as $nivelEtiqueta => $em) {
    // Clonar el payload original
    $in = $basePost;

    // Asegurar inclusión del factor elegido y setear nivel
    if (!isset($in['drivers'][$factor])) $in['drivers'][$factor] = [];
    $in['drivers'][$factor]['incluir'] = '1';

    // El nivel puede ser guardado por clave o por etiqueta; soportamos ambos
    // Guardamos la "clave de nivel" tal como aparece en la definición cuando sea posible
    $nivelKey = $nivelEtiqueta;
    $in['drivers'][$factor]['nivel'] = $nivelKey;

    // Recalcular
    $r = Cocomo::calcular($in);
    if (!empty($r['ok'])) {
      $comparaciones[] = [
        'nivel'  => (string)$nivelEtiqueta,
        'em'     => (float)$em,
        'eaf'    => (float)$r['eaf'],
        'pm'     => (float)$r['pm'],
        'tdev'   => (float)$r['tdev'],
        'equipo' => (float)$r['equipo'],
        'costo'  => (float)($r['costo'] ?? 0),
      ];
    }
  }
}

// Datos de cabecera (si existen)
$nombreProyecto = $basePost['nombre_proyecto'] ?? 'Proyecto';
$fechaInforme   = $basePost['fecha_informe']   ?? date('Y-m-d');
$ksloc          = isset($basePost['ksloc']) ? (float)$basePost['ksloc'] : null;
$salario        = isset($basePost['salario']) ? (float)$basePost['salario'] : null;

// Helper para mostrar aviso
function hint($txt){ echo '<p class="muted" style="margin:.2rem 0 0">'.$txt.'</p>'; }

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Análisis de sensibilidad — COCOMO I</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="style.css" rel="stylesheet">
  <style>
    .container{max-width:1100px;margin:0 auto;padding:16px}
    .card{background:#0f1629;border:1px solid #1f2a44;border-radius:12px;padding:16px;margin:12px 0}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{border:1px solid #1f2a44;padding:.5rem;text-align:left}
    .kpi{display:flex;gap:8px;flex-wrap:wrap}
    .pill{background:#102040;border:1px solid #1f2a44;border-radius:999px;padding:.3rem .6rem}
    .btn{background:#2563eb;color:#fff;border:0;border-radius:8px;padding:.6rem .9rem;text-decoration:none;display:inline-block}
    .muted{color:#9ca3af}
  </style>
</head>
<body>
<div class="container">
  <a href="index.php" class="btn" style="background:#334155">← Inicio</a>
  <a href="form.php" class="btn" style="margin-left:6px">Cargar datos</a>

  <h1>Análisis de sensibilidad</h1>

  <?php if (!$hasPayload): ?>
    <div class="card">
      <p>Para analizar la sensibilidad necesitás cargar primero un proyecto (KSLOC, modo, salario y, opcional, drivers).</p>
      <a href="form.php" class="btn">Ir al formulario</a>
    </div>
  <?php else: ?>
    <div class="card">
      <div class="kpi">
        <div class="pill">Proyecto: <b><?= htmlspecialchars($nombreProyecto) ?></b></div>
        <div class="pill">Fecha: <b><?= htmlspecialchars($fechaInforme) ?></b></div>
        <?php if($ksloc !== null): ?><div class="pill">KSLOC: <b><?= number_format($ksloc,3,',','.') ?></b></div><?php endif; ?>
        <?php if($salario !== null): ?><div class="pill">Salario: <b><?= number_format($salario,2,',','.') ?></b></div><?php endif; ?>
      </div>
      <?php
      if (!$factor) {
        hint('Elegí un factor desde el selector de “Resultados → Análisis de sensibilidad”.');
      } elseif (!$nivelesDef) {
        hint('No se encontraron niveles para el factor elegido. Revisá la definición de drivers en Cocomo.php.');
      }
      ?>
    </div>

    <?php if ($factor && $nivelesDef): ?>
      <div class="card">
        <h3 style="margin-top:0">Factor analizado: <?= htmlspecialchars($factor) ?> — <?= htmlspecialchars($driversDef[$factor]['label'] ?? '') ?></h3>
        <table class="table">
          <thead>
            <tr>
              <th>Nivel</th>
              <th>EM</th>
              <th>EAF</th>
              <th>PM</th>
              <th>TDEV (meses)</th>
              <th>Equipo</th>
              <th>Costo</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($comparaciones as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['nivel']) ?></td>
                <td><?= number_format($row['em'],2,',','.') ?></td>
                <td><?= number_format($row['eaf'],3,',','.') ?></td>
                <td><?= number_format($row['pm'],2,',','.') ?></td>
                <td><?= number_format($row['tdev'],2,',','.') ?></td>
                <td><?= number_format($row['equipo'],2,',','.') ?></td>
                <td><?= number_format($row['costo'],2,',','.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php if (!$comparaciones): ?>
          <?php hint('No se pudo recalcular. Es posible que la estructura de drivers esperada por Cocomo::calcular sea distinta. Verificá que el formulario envíe drivers con estructura drivers[CODIGO][nivel] + drivers[CODIGO][incluir].'); ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
