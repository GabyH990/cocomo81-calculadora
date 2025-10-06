<?php
// public/form.php
declare(strict_types=1);
require_once __DIR__ . '/../logic/Cocomo.php';
$modos = Cocomo::modos();
$drivers = Cocomo::drivers();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ingresar datos — COCOMO I</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">
  <div class="nav">
    <a href="index.php" class="link">← Inicio</a>
  </div>
  <h1>Datos del proyecto</h1>

  <form method="post" action="result.php" class="card" id="frm">

    <!-- Nombre del proyecto separado -->
    <div>
      <label for="nombre_proyecto">Nombre del proyecto</label>
      <input type="text" id="nombre_proyecto" name="nombre_proyecto" required placeholder="Ej.: Sistema de Gestión de Ventas">
    </div>

    <!-- Fecha editable por el usuario -->
    <div>
      <label for="fecha_informe">Fecha de carga</label>
      <input type="date" id="fecha_informe" name="fecha_informe" value="<?= htmlspecialchars($_POST['fecha_informe'] ?? date('Y-m-d')) ?>" required>
    </div>

    <!-- Grid para los demás campos -->
    <div class="grid">
      <div class="col-4">
        <label for="ksloc">Tamaño (KSLOC)</label>
        <input type="number" step="0.001" min="0.001" id="ksloc" name="ksloc" required placeholder="Ej.: 30">
        <small class="hint">Miles de líneas de código.</small>
      </div>

      <div class="col-4">
        <label for="modo">Modo</label>
        <select id="modo" name="modo">
          <?php foreach ($modos as $key=>$m): ?>
            <option value="<?= $key ?>"><?= $m['label'] ?></option>
          <?php endforeach; ?>
        </select>
        <small class="hint">Orgánico / Semiacoplado / Empotrado</small>
      </div>

      <div class="col-4">
        <label for="salario">Salario mensual por persona</label>
        <input type="number" step="0.01" min="0.01" id="salario" name="salario" placeholder="Ej.: 1350" required>
        <small class="hint">Costo ≈ PM × salario.</small>
      </div>
    </div>

    <div class="grid">
      <div class="col-12">
        <label>¿Tiene factores de costo?</label>
        <label><input type="radio" name="tiene_cd" value="si" checked> Sí (intermedio)</label>
        &nbsp;&nbsp;
        <label><input type="radio" name="tiene_cd" value="no"> No (básico)</label>
        <small class="hint">Si elegís “No” no se piden drivers (EAF=1).</small>
      </div>
    </div>

    <div id="drivers">
      <div class="section-title"><h3>Factores de costo — marcá cuáles incluir y su nivel</h3></div>
      <div class="kpi" style="margin:10px 0;">
        <button type="button" id="btn-ejemplo">Selecciona lo que debes calcular</button>
      </div>
      <table class="table">
        <thead>
          <tr>
            <th>Incluir</th>
            <th>Factor de Costo</th>
            <th>Nivel (EM)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($drivers as $key=>$d): ?>
          <tr>
            <td style="width:90px;text-align:center;">
              <input type="checkbox" name="include[<?= $key ?>]" value="1" class="chk">
            </td>
            <td>
              <div class="factor">
                <div class="factor-title"><?= htmlspecialchars($d['label']) ?></div>
                <div class="factor-group"><?= htmlspecialchars(strtoupper($d['grupo'])) ?></div>
              </div>
            </td>
            <td style="min-width:280px;">
              <select name="nivel[<?= $key ?>]" class="sel" disabled>
                <?php foreach ($d['niveles'] as $nivel=>$em): ?>
                  <option value="<?= htmlspecialchars($nivel) ?>">
                    <?= $nivel ?> (EM = <?= rtrim(rtrim(number_format($em,2,',','.'),'0'),',') ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div style="margin-top:12px;">
      <button type="submit">Calcular</button>
    </div>
  </form>

  <div class="footer">
    Desarrolladores: <b>Heretichi</b>, <b>Gabriela</b>, <b>Medina Villalba Gerardo</b> y <b>Vera Sofia</b>
  </div>
</div>
<script src="app.js"></script>
</body>
</html>
