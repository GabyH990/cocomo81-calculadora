CREATE DATABASE IF NOT EXISTS cocomo CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cocomo;

CREATE TABLE IF NOT EXISTS projects (
  id            INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  titulo        VARCHAR(255) DEFAULT NULL,
  fecha         DATE DEFAULT NULL,
  modo          VARCHAR(32) NOT NULL,
  ksloc         DECIMAL(12,3) NOT NULL,
  eaf           DECIMAL(12,6) NOT NULL,
  pm            DECIMAL(14,4) NOT NULL,
  tdev          DECIMAL(14,4) NOT NULL,
  equipo        DECIMAL(14,4) NOT NULL,
  salario       DECIMAL(14,2) NOT NULL,
  costo         DECIMAL(16,2) NOT NULL,
  payload_json  LONGTEXT,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS project_factors (
  id         INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  project_id INT(11) NOT NULL,
  code       VARCHAR(10) NOT NULL,
  level      VARCHAR(32) NOT NULL,
  em         DECIMAL(10,4) NOT NULL,
  KEY project_id (project_id),
  CONSTRAINT fk_pf_proj FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
