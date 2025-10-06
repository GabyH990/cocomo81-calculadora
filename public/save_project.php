<?php
// public/save_project.php
declare(strict_types=1);

require_once __DIR__ . '/../logic/ProjectRepo.php';

// 1) Solo POST
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  http_response_code(405);
  header('Location: projects.php?err=method');
  exit;
}

// 2) Sanitización/normalización
function nfloat($v, float $def = 0.0): float {
  if ($v === null || $v === '') return $def;
  $v = str_replace([','], ['.'], (string)$v);
  return is_numeric($v) ? (float)$v : $def;
}
function sval($v, int $max = 255): string {
  $s = trim((string)$v);
  if (strlen($s) > $max) $s = mb_substr($s, 0, $max);
  return $s;
}
function is_valid_date(string $d): bool {
  // AAAA-MM-DD
  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return false;
  [$Y,$m,$d2] = explode('-', $d);
  return checkdate((int)$m, (int)$d2, (int)$Y);
}

// 3) Armar payload con validaciones mínimas
$titulo   = sval($_POST['nombre_proyecto'] ?? 'Sin nombre');
$fecha    = $_POST['fecha_informe'] ?? date('Y-m-d');
$modo     = $_POST['modo'] ?? '';
$ksloc    = nfloat($_POST['ksloc'] ?? 0.0);
$eaf      = nfloat($_POST['eaf'] ?? 1.0);
$pm       = nfloat($_POST['pm'] ?? 0.0);
$tdev     = nfloat($_POST['tdev'] ?? 0.0);
$equipo   = nfloat($_POST['equipo'] ?? 0.0);
$salario  = nfloat($_POST['salario'] ?? 0.0);
$costo    = nfloat($_POST['costo'] ?? 0.0);

// 4) Reglas del instructivo
$modos_validos = ['organico','semi','empotrado'];

// salario > 0 estricto y ksloc > 0
if ($ksloc <= 0) {
  header('Location: projects.php?err=ksloc');
  exit;
}
if ($salario <= 0) {
  header('Location: projects.php?err=salario');
  exit;
}
if (!in_array($modo, $modos_validos, true)) {
  header('Location: projects.php?err=modo');
  exit;
}
if (!is_valid_date($fecha)) {
  $fecha = date('Y-m-d'); // fallback
}

// 5) Preparar payload
$payload = [
  'titulo'  => $titulo,
  'fecha'   => $fecha,
  'modo'    => $modo,
  'ksloc'   => $ksloc,
  'eaf'     => $eaf,
  'pm'      => $pm,
  'tdev'    => $tdev,
  'equipo'  => $equipo,
  'salario' => $salario,
  'costo'   => $costo,
];

// 6) EMs (drivers) serializados desde result.php
$ems_json = $_POST['ems_json'] ?? '[]';
$ems = json_decode($ems_json, true);
if (!is_array($ems)) $ems = [];

// 7) Persistir y redirigir
try {
  $id = ProjectRepo::add($payload, $ems);
  header('Location: projects.php?saved=1&id=' . $id);
  exit;
} catch (Throwable $e) {
  http_response_code(500);
  echo "Error al guardar: " . htmlspecialchars($e->getMessage());
  // Si preferís redirigir con error:
  // header('Location: projects.php?err=db');
  // exit;
}
