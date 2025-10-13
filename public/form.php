<?php
// public/form.php
declare(strict_types=1);

require_once __DIR__ . '/../logic/Cocomo.php';

// Datos para prellenar el formulario si venís por POST (p.ej. desde compare_modes o sensitivity)
$data    = $_POST ?: [];
$modos   = Cocomo::modos();
$drivers = Cocomo::drivers();

// Helpers de valores “sticky”
function val_str(array $src, string $key, ?string $default = ''): string {
  return isset($src[$key]) ? (string)$src[$key] : (string)$default;
}
function checked(bool $cond): string { return $cond ? 'checked' : ''; }
function selected(bool $cond): string { return $cond ? 'selected' : ''; }

// Determinar si “tiene factores de costo”: si vino explicitamente o si hay include[]
$tiene_cd = $data['tiene_cd'] ?? null;
if ($tiene_cd !== 'si' && $tiene_cd !== 'no') {
  $tiene_cd = (!empty($data['include']) && is_array($data['include'])) ? 'si' : 'si'; // por defecto “si”
}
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

    <!-- Nombre del proyecto -->
    <div>
      <label for="nombre_proyecto">Nombre del proyecto</label>
      <input
        type="text"
        id="nombre_proyecto"
        name="nombre_proyecto"
        required
        placeholder="Ej.: Sistema de Gestión de Ventas"
        value="<?= htmlspecialchars(val_str($data, 'nombre_proyecto')) ?>"
      >
    </div>

    <!-- Fecha editable por el usuario -->
    <div>
      <label for="fecha_informe">Fecha de carga</label>
      <input
        type="date"
        id="fecha_informe"
        name="fecha_informe"
        required
        value="<?= htmlspecialchars(val_str($data, 'fecha_informe', date('Y-m-d'))) ?>"
      >
    </div>

    <!-- Grid para los demás campos -->
    <div class="grid">
      <div class="col-4">
        <label for="ksloc">Tamaño (KSLOC)</label>
        <input
          type="number"
          step="0.001"
          min="0.001"
          id="ksloc"
          name="ksloc"
          required
          placeholder="Ej.: 30"
          value="<?= htmlspecialchars(val_str($data, 'ksloc')) ?>"
        >
        <small class="hint">Miles de líneas de código.</small>
      </div>

      <div class="col-4">
        <label for="modo">Modo</label>
        <select id="modo" name="modo" required>
          <?php $modoSel = val_str($data, 'modo'); ?>
          <?php foreach ($modos as $key=>$m): ?>
            <option value="<?= htmlspecialchars($key) ?>" <?= selected($modoSel === $key) ?>>
              <?= htmlspecialchars($m['label']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <small class="hint">Orgánico / Semiacoplado / Empotrado</small>
      </div>

      <div class="col-4">
        <label for="salario">Salario mensual por persona</label>
        <input
          type="number"
          step="0.01"
          min="0.01"
          id="salario"
          name="salario"
          required
          placeholder="Ej.: 1350"
          value="<?= htmlspecialchars(val_str($data, 'salario')) ?>"
        >
        <small class="hint">Costo ≈ P × salario.</small>
      </div>
    </div>

    <!-- ¿Tiene factores de costo? -->
    <div class="grid">
      <div class="col-12">
        <label>¿Tiene factores de costo?</label>
        <label>
          <input type="radio" name="tiene_cd" value="si" <?= checked($tiene_cd === 'si') ?>>
          Sí (intermedio)
        </label>
        &nbsp;&nbsp;
        <label>
          <input type="radio" name="tiene_cd" value="no" <?= checked($tiene_cd === 'no') ?>>
          No (básico)
        </label>
        <small class="hint">Si elegís “No” no se piden drivers (EAF=1).</small>
      </div>
    </div>

    <!-- Drivers -->
    <?php
      // Mostrar/ocultar bloque drivers según tiene_cd
      $driversVisible = ($tiene_cd === 'si');
    ?>
    <div id="drivers" style="<?= $driversVisible ? '' : 'display:none;' ?>">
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
          <?php
          $include = isset($data['include']) && is_array($data['include']) ? $data['include'] : [];
          $nivel   = isset($data['nivel'])   && is_array($data['nivel'])   ? $data['nivel']   : [];
          ?>
          <?php foreach ($drivers as $key=>$d): ?>
            <?php
              $isOn      = isset($include[$key]);
              $nivelSel  = isset($nivel[$key]) ? (string)$nivel[$key] : null;
            ?>
            <tr>
              <td style="width:90px;text-align:center;">
                <input
                  type="checkbox"
                  name="include[<?= htmlspecialchars($key) ?>]"
                  value="1"
                  class="chk"
                  <?= checked($isOn) ?>
                >
              </td>
              <td>
                <div class="factor">
                  <div class="factor-title"><?= htmlspecialchars($d['label']) ?></div>
                  <?php if (!empty($d['grupo'])): ?>
                    <div class="factor-group"><?= htmlspecialchars(strtoupper($d['grupo'])) ?></div>
                  <?php endif; ?>
                </div>
              </td>
              <td style="min-width:280px;">
                <select
                  name="nivel[<?= htmlspecialchars($key) ?>]"
                  class="sel"
                  <?= $isOn ? '' : 'disabled' ?>
                >
                  <?php foreach ($d['niveles'] as $nv=>$em): ?>
                    <option
                      value="<?= htmlspecialchars($nv) ?>"
                      <?= selected($nivelSel !== null ? $nivelSel === $nv : (strtolower($nv) === 'nominal')) ?>
                    >
                      <?= htmlspecialchars($nv) ?> (EM = <?= rtrim(rtrim(number_format($em,2,',','.'),'0'),',') ?>)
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
<script>
// Sincronizar radios “tiene_cd” con la visibilidad del bloque drivers
(function(){
  const radios = document.querySelectorAll('input[name="tiene_cd"]');
  const driversBlock = document.getElementById('drivers');
  function syncDrivers() {
    const val = document.querySelector('input[name="tiene_cd"]:checked')?.value || 'si';
    if (val === 'si') {
      driversBlock.style.display = '';
    } else {
      driversBlock.style.display = 'none';
      // Deshabilitar selects y desmarcar checkboxes cuando es “no”
      document.querySelectorAll('#drivers .chk').forEach(chk => { chk.checked = false; });
      document.querySelectorAll('#drivers .sel').forEach(sel => { sel.disabled = true; });
    }
  }
  radios.forEach(r => r.addEventListener('change', syncDrivers));
  syncDrivers();
})();
</script>
</body>
</html>
