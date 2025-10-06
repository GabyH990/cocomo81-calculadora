<?php
declare(strict_types=1);
require_once __DIR__ . '/Db.php';

final class ProjectRepo {
  public static function add(array $proj, array $factors): int {
    $pdo = Db::conn();
    $stmt = $pdo->prepare("INSERT INTO projects
      (titulo,fecha,modo,ksloc,eaf,pm,tdev,equipo,salario,costo,payload_json)
      VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
      $proj['titulo'] ?? null,
      $proj['fecha'] ?? null,
      $proj['modo'],
      $proj['ksloc'],
      $proj['eaf'],
      $proj['pm'],
      $proj['tdev'],
      $proj['equipo'],
      $proj['salario'],
      $proj['costo'],
      json_encode($proj, JSON_UNESCAPED_UNICODE)
    ]);
    $id = (int)$pdo->lastInsertId();

    if ($factors) {
      $ins = $pdo->prepare("INSERT INTO project_factors (project_id,code,level,em) VALUES (?,?,?,?)");
      foreach ($factors as $code => $def) {
        $ins->execute([$id, $code, $def['nivel'], $def['valor']]);
      }
    }
    return $id;
  }

  public static function all(): array {
    return Db::conn()->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll() ?: [];
  }

  public static function getMany(array $ids): array {
    if (!$ids) return [];
    $pdo = Db::conn();
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = $pdo->prepare("SELECT * FROM projects WHERE id IN ($in)");
    $st->execute($ids);
    return $st->fetchAll() ?: [];
  }
}
