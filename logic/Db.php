<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

final class Db {
  private static ?PDO $pdo = null;

  public static function conn(): PDO {
    if (self::$pdo === null) {
      $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
      self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      ]);
      self::migrate();
    }
    return self::$pdo;
  }

  private static function migrate(): void {
    $pdo = self::conn();
    $pdo->exec("CREATE TABLE IF NOT EXISTS projects(
      id INT AUTO_INCREMENT PRIMARY KEY,
      titulo VARCHAR(255) NULL,
      fecha DATE NULL,
      modo VARCHAR(32) NOT NULL,
      ksloc DECIMAL(12,3) NOT NULL,
      eaf DECIMAL(12,6) NOT NULL,
      pm DECIMAL(14,4) NOT NULL,
      tdev DECIMAL(14,4) NOT NULL,
      equipo DECIMAL(14,4) NOT NULL,
      salario DECIMAL(14,2) NOT NULL,
      costo DECIMAL(16,2) NOT NULL,
      payload_json JSON NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS project_factors(
      id INT AUTO_INCREMENT PRIMARY KEY,
      project_id INT NOT NULL,
      code VARCHAR(10) NOT NULL,
      level VARCHAR(32) NOT NULL,
      em DECIMAL(10,4) NOT NULL,
      INDEX(project_id),
      CONSTRAINT fk_pf_proj FOREIGN KEY (project_id)
        REFERENCES projects(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  }
}
