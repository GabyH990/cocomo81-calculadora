<?php
// public/index.php -- Home sofisticado con logo centrado y footer de créditos
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Calculadora de costos de Software — COCOMO ’81</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="style.css" rel="stylesheet">
  <style>
    /* Hero sofisticado */
    .hero{position:relative;min-height:92vh;display:grid;place-items:center;padding:24px;text-align:center;overflow:hidden}
    .hero h1{font-size:clamp(1.8rem,1.2rem + 3vw,3rem);letter-spacing:.2px;margin:0 0 12px}
    .hero p.sub{color:var(--muted);max-width:760px;margin:0 auto 20px}
    .hero .logo{height:120px;width:auto;margin:8px auto 18px;filter:drop-shadow(0 6px 16px rgba(0,0,0,.35));border-radius:18px}
    .cta{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}
    .btn{background:#2563eb;color:#fff;border:0;border-radius:10px;padding:.8rem 1rem;text-decoration:none;display:inline-block}
    .btn.secondary{background:transparent;border:1px solid #2b3a58;color:#d6f7ff}
    .btn.secondary:hover{background:rgba(255,255,255,.04)}
    .btn.violet{background:#7c3aed}
    .btn.gray{background:#334155}
    /* Glass card */
    .glass{backdrop-filter: blur(10px); background:linear-gradient(180deg, rgba(22,34,66,.55), rgba(12,18,40,.65)); border:1px solid #26324e; border-radius:20px; padding:22px 20px; box-shadow:0 18px 50px rgba(0,0,0,.35)}
    /* Ambient blobs */
    .blob{position:absolute;border-radius:50%;filter: blur(50px);opacity:.35;animation: float 18s ease-in-out infinite}
    .blob.one{width:420px;height:420px;background:#22d3ee;top:-120px;left:-120px}
    .blob.two{width:360px;height:360px;background:#7c3aed;bottom:-140px;right:-100px;animation-delay:-6s}
    @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-18px)}}
    /* Footer override for home spacing */
    .footer{margin:-4px 0 10px}
  </style>
</head>
<body>
  <div class="hero">
    <div class="blob one"></div>
    <div class="blob two"></div>
    <div class="glass">
      <h1>Bienvenidos a la calculadora de costos de Software</h1>
      <img src="assets/logo.png" alt="Logo" class="logo">
      <p class="sub">Estimá <b>esfuerzo</b>, <b>cronograma</b> y <b>costo</b> con el modelo <b>COCOMO ’81 (Intermedio)</b>. Elegí el modo, cargá KSLOC y, si querés, los <i>cost drivers</i> que aplican a tu proyecto.</p>
      <div class="cta">
        <a class="btn" href="form.php">Comenzar</a>
        <a class="btn secondary" href="#que-es">¿Qué es COCOMO?</a>
        <!-- NUEVO: ir a listado para comparar proyectos -->
        <a class="btn gray" href="projects.php">Mis proyectos</a>
        
      </div>
    </div>
  </div>

  <div class="container" id="que-es" style="margin-top:-138px;margin-bottom:18px">
    <div class="card" style="border-radius:16px">
      <h2 style="margin:0 0 8px;font-size:clamp(1.1rem,.9rem + 1vw,1.5rem)">¿Qué es COCOMO ’81 (Intermedio)?</h2>
      <p style="color:var(--muted);margin:0">
        Un modelo empírico para estimar esfuerzo (PM), cronograma (TDEV) y equipo a partir del tamaño en KSLOC y un factor de ajuste
        <b>EAF</b> (producto de multiplicadores de 15 factores de costo). En el siguiente paso vas a poder seleccionar
        qué drivers aplicar y su nivel.
      </p>
    </div>
  </div>

  <div class="footer">Desarrolladores: <b>Heretichi</b>, <b>Gabriela</b>, <b>Medina Villalba Gerardo</b> y <b>Vera Sofia</b></div>
  
</body>
</html>
