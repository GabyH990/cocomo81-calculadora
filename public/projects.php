<?php
declare(strict_types=1);
require_once __DIR__ . '/../logic/ProjectRepo.php';
$items = ProjectRepo::all();
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Mis proyectos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="style.css" rel="stylesheet">
  <style>
    .container{max-width:1100px;margin:0 auto;padding:16px}
    .nav{display:flex;gap:12px;margin-bottom:12px}
    .link{color:#93c5fd;text-decoration:none}.link:hover{text-decoration:underline}
    .card{background:#0f1629;border:1px solid #1f2a44;border-radius:12px;padding:16px;margin:12px 0}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{border:1px solid #1f2a44;padding:.5rem;text-align:left}
    .btn{background:#2563eb;color:#fff;border:0;border-radius:8px;padding:.5rem .8rem;cursor:pointer}
    .muted{color:#9ca3af}
  </style>
</head>
<body>
<div class="container">
  <div class="nav">
    <a class="link" href="index.php">← Inicio</a>
    <a class="link" href="form.php">Nuevo cálculo</a>
  </div>

  <h1>Mis proyectos</h1>
  <div class="card">
    <?php if (!$items): ?>
      <p class="muted">Aún no hay proyectos guardados. Calcula uno desde el formulario.</p>
    <?php else: ?>
      <form method="get" action="compare.php" onsubmit="return validarSel()">
        <table class="table">
          <thead>
            <tr>
              <th></th><th>Título</th><th>Fecha</th><th>Modo</th><th>KSLOC</th><th>EAF</th>
              <th>PM</th><th>TDEV</th><th>Equipo</th><th>Salario</th><th>Costo</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><input type="checkbox" name="ids[]" value="<?= (int)$it['id'] ?>"></td>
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
        <button type="submit" class="btn">Comparar</button>
      </form>
      <script>
        function validarSel(){
          const cbs=[...document.querySelectorAll('input[type=checkbox]:checked')];
          if(cbs.length<2||cbs.length>3){alert('Selecciona entre 2 y 3 proyectos.');return false;}
          return true;
        }
      </script>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
