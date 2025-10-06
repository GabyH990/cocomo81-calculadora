<?php
// public/result.php
declare(strict_types=1);
require_once __DIR__ . '/../logic/Cocomo.php';
require_once __DIR__ . '/../logic/ProjectRepo.php'; // ← para guardar en BD

// Calcular resultados con los datos del formulario
$result = Cocomo::calcular($_POST ?? []);

// Definir nombre del proyecto y fecha
$nombreProyecto = $_POST['nombre_proyecto'] ?? 'Sin nombre';
$fechaInforme   = (isset($_POST['fecha_informe']) && $_POST['fecha_informe'] !== '')
  ? $_POST['fecha_informe'] : date('Y-m-d');

// Guardar automáticamente si el cálculo fue OK
$idGuardado = null;
if (!empty($result['ok'])) {
  $payload = [
    'titulo'  => $_POST['nombre_proyecto'] ?? null,
    'fecha'   => $_POST['fecha_informe']   ?? null,
    'modo'    => $result['modo'],
    'ksloc'   => $result['ksloc'],
    'eaf'     => $result['eaf'],
    'pm'      => $result['pm'],
    'tdev'    => $result['tdev'],
    'equipo'  => $result['equipo'],
    'salario' => $result['salario'],
    'costo'   => $result['costo'],
  ];
  try { $idGuardado = ProjectRepo::add($payload, $result['ems'] ?? []); } catch (Throwable $e) { /* opcional: log */ }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Resultados — COCOMO I</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">
  <!-- Navegación -->
  <div class="nav">
    <a href="index.php" class="link">← Inicio</a>
    <a href="form.php" class="link">← Volver al formulario</a>
  </div>

  <h1>Resultados del Cálculo</h1>

  <!-- Información del informe -->
  <div class="card">
    <div class="section-title"><h3>Información del Proyecto</h3></div>
    <div class="kpi">
      <div class="pill">Proyecto: <b><?= htmlspecialchars($nombreProyecto) ?></b></div>
      <div class="pill">Fecha: <b><?= htmlspecialchars($fechaInforme) ?></b></div>
    </div>
  </div>
  
  <!-- Si hay errores en el cálculo -->
  <?php if (empty($result['ok'])): ?>
    <div class="card danger">
      <h3>Revisá los datos</h3>
      <ul>
        <?php foreach ($result['errors'] as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

  <!-- Si el cálculo es correcto -->
  <?php else: ?>
    <div class="card" id="resultado">
      <div class="section-title">
        <h3>Resumen del Cálculo</h3>
        <?php if (!empty($result['tipo'])): ?>
          <small class="hint"><?= htmlspecialchars($result['tipo']) ?></small>
        <?php endif; ?>
      </div>

      <!-- Indicadores principales -->
      <div class="kpi">
        <div class="pill">Modo: <b><?= htmlspecialchars($result['modo']) ?></b></div>
        <div class="pill">KSLOC: <b><?= number_format($result['ksloc'],3,',','.') ?></b></div>
        <div class="pill">
          a=<b><?= $result['coef']['a'] ?></b>, 
          b=<b><?= $result['coef']['b'] ?></b>, 
          c=<b><?= $result['coef']['c'] ?></b>, 
          d=<b><?= $result['coef']['d'] ?></b>
        </div>
        <div class="pill">EAF: <b><?= number_format($result['eaf'],3,',','.') ?></b></div>
      </div>

      <div class="kpi">
        <div class="pill">PM nominal: <b><?= number_format($result['pm_nominal'],2,',','.') ?></b></div>
        <div class="pill">PM resultante: <b><?= number_format($result['pm'],2,',','.') ?></b></div>
        <div class="pill">TDEV: <b><?= number_format($result['tdev'],2,',','.') ?></b> meses</div>
        <div class="pill">Equipo promedio: <b><?= number_format($result['equipo'],2,',','.') ?></b> personas</div>
        <?php if (($result['salario'] ?? 0) > 0): ?>
          <div class="pill">Salario: <b><?= number_format($result['salario'],2,',','.') ?></b></div>
          <div class="pill">Costo ≈ <b><?= number_format($result['costo'],2,',','.') ?></b></div>
        <?php endif; ?>
      </div>

      <!-- EM utilizados -->
      <h4>EM utilizados</h4>
      <?php if (empty($result['ems'])): ?>
        <p>No se incluyeron drivers (EAF=1).</p>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr><th>Factor</th><th>Nivel</th><th>EM</th></tr>
          </thead>
          <tbody>
            <?php foreach ($result['ems'] as $cd): ?>
              <tr>
                <td><?= htmlspecialchars($cd['label']) ?></td>
                <td><?= htmlspecialchars($cd['nivel']) ?></td>
                <td><?= number_format($cd['valor'],2,',','.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>

      <!-- Distribución del esfuerzo por fase -->
      <h4>Distribución del esfuerzo por fase</h4>
      <table class="table">
        <thead>
          <tr><th>Fase</th><th>%</th><th>PM</th></tr>
        </thead>
        <tbody>
          <?php foreach ($result['pm_fases'] as $fase => $pmf):
                $pct = $result['pm']>0 ? (100*$pmf/$result['pm']) : 0; ?>
            <tr>
              <td><?= htmlspecialchars($fase) ?></td>
              <td><?= number_format($pct,1,',','.') ?>%</td>
              <td><?= number_format($pmf,2,',','.') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Acciones -->
    <div class="actions" style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
      <a class="btn" href="form.php">Cargar otro proyecto</a>
      <a class="btn" href="projects.php" style="background:#334155">Mis proyectos</a>

      <!-- Botón GUARDAR explícito (aunque ya guardamos automático) -->
      <?php if ($idGuardado): ?>
        <button class="btn" type="button" disabled title="Se guardó automáticamente">Guardado ✓</button>
      <?php else: ?>
        <form action="save_project.php" method="post" style="display:inline;">
          <input type="hidden" name="nombre_proyecto" value="<?= htmlspecialchars($nombreProyecto) ?>">
          <input type="hidden" name="fecha_informe" value="<?= htmlspecialchars($fechaInforme) ?>">
          <input type="hidden" name="modo" value="<?= htmlspecialchars($result['modo']) ?>">
          <input type="hidden" name="ksloc" value="<?= htmlspecialchars($result['ksloc']) ?>">
          <input type="hidden" name="eaf" value="<?= htmlspecialchars($result['eaf']) ?>">
          <input type="hidden" name="pm" value="<?= htmlspecialchars($result['pm']) ?>">
          <input type="hidden" name="tdev" value="<?= htmlspecialchars($result['tdev']) ?>">
          <input type="hidden" name="equipo" value="<?= htmlspecialchars($result['equipo']) ?>">
          <input type="hidden" name="salario" value="<?= htmlspecialchars($result['salario']) ?>">
          <input type="hidden" name="costo" value="<?= htmlspecialchars($result['costo']) ?>">
          <input type="hidden" name="ems_json" value='<?= json_encode($result["ems"], JSON_HEX_APOS|JSON_HEX_QUOT) ?>'>
          <button class="btn" type="submit" style="background:#16a34a">Guardar</button>
        </form>
      <?php endif; ?>

      <!-- Comparar modos del mismo proyecto -->
      <form action="compare_modes.php" method="post" style="display:inline;">
        <?php foreach($_POST as $k=>$v): ?>
          <?php if(is_array($v)): foreach($v as $k2=>$v2): ?>
            <input type="hidden" name="<?= htmlspecialchars($k) ?>[<?= htmlspecialchars($k2) ?>]" value="<?= htmlspecialchars($v2) ?>">
          <?php endforeach; else: ?>
            <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars($v) ?>">
          <?php endif; ?>
        <?php endforeach; ?>
        <button class="btn" type="submit" style="background:#7c3aed">Comparar modos de este proyecto</button>
      </form>
    </div>

    <!-- Análisis de sensibilidad -->
    <div class="card" style="margin:12px 0;padding:12px;border:1px solid #1f2a44;border-radius:12px;background:#0f1629;">
      <h3 style="margin-top:0">Análisis de sensibilidad</h3>
      <form action="sensitivity.php" method="post" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <label>Factor:</label>
        <select name="factor" required>
          <?php foreach (Cocomo::drivers() as $code=>$def): ?>
            <option value="<?= htmlspecialchars($code) ?>"><?= htmlspecialchars($code.' — '.$def['label']) ?></option>
          <?php endforeach; ?>
        </select>
        <?php foreach($_POST as $k=>$v): ?>
          <?php if(is_array($v)): foreach($v as $k2=>$v2): ?>
            <input type="hidden" name="<?= htmlspecialchars($k) ?>[<?= htmlspecialchars($k2) ?>]" value="<?= htmlspecialchars($v2) ?>">
          <?php endforeach; else: ?>
            <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars($v) ?>">
          <?php endif; ?>
        <?php endforeach; ?>
        <button class="btn" type="submit" style="background:#0ea5e9">Ver impacto</button>
      </form>
    </div>

  <?php endif; ?>

  <!-- Botón de descarga de PDF -->
  <?php if (!empty($result['ok'])): ?>
    <form method="post" action="pdf.php" target="_blank">
      <input type="hidden" name="nombre_proyecto" value="<?= htmlspecialchars($nombreProyecto) ?>">
      <input type="hidden" name="fecha_informe" value="<?= htmlspecialchars($fechaInforme) ?>">

      <!-- Valores escalares -->
      <?php foreach ($result as $key => $value): ?>
        <?php if (!is_array($value)): ?>
          <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars((string)$value) ?>">
        <?php endif; ?>
      <?php endforeach; ?>

      <!-- Serializar arrays para PDF -->
      <input type="hidden" name="ems_json" value='<?= json_encode($result["ems"], JSON_HEX_APOS|JSON_HEX_QUOT) ?>'>
      <input type="hidden" name="pm_fases_json" value='<?= json_encode($result["pm_fases"], JSON_HEX_APOS|JSON_HEX_QUOT) ?>'>

      <button type="submit">📄 Descargar PDF</button>
    </form>
  <?php endif; ?>

  <!-- Footer -->
  <div class="footer">
    Desarrolladores: <b>Heretichi</b>, <b>Gabriela</b>, <b>Medina Villalba Gerardo</b> y <b>Vera Sofía</b>
  </div>
</div>
</body>
</html>
