-- ENAGOL Database Schema
-- Run this script once to set up the database

CREATE DATABASE IF NOT EXISTS enagol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE enagol;

-- Settings
CREATE TABLE IF NOT EXISTS settings (
  `key`       VARCHAR(100) PRIMARY KEY,
  `value`     TEXT,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (`key`, `value`) VALUES
  ('site_name',        'ENAGOL — Energias de Angola, Lda'),
  ('site_email',       'geral@enagol.co.ao'),
  ('site_phone',       '(+244) 226 430 011'),
  ('site_address',     'Rua Hélder Neto 51/53, Bairro Alvalade, Luanda — Angola'),
  ('site_linkedin',    ''),
  ('site_facebook',    ''),
  ('installed',        '1')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

-- Services
CREATE TABLE IF NOT EXISTS services (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  `desc`      TEXT,
  icon        VARCHAR(80)  DEFAULT 'shield-check',
  sort_order  INT          DEFAULT 0,
  active      TINYINT(1)   DEFAULT 1,
  created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

TRUNCATE TABLE services;
INSERT INTO services (title, `desc`, icon, sort_order) VALUES
  ('Ensaios Não Destrutivos', 'Inspecção de materiais sem danos, reduzindo custos e garantindo qualidade. Amplamente utilizado nas indústrias petroquímica e aeronáutica.', 'ndt', 1),
  ('Inspecção de Tubulares', 'Avaliação das condições internas e externas de tubos, conectores roscados e equipamentos de manuseamento de campo petrolífero.', 'pipe', 2),
  ('Inspecção de Revestimento e Pintura', 'Fornecimento de inspectores qualificados reconhecidos pela FROSIO, NACE, ICorr, BGAS e SSPC.', 'coating', 3),
  ('Inspecção de Equipamentos de Elevação', 'Equipa de inspectores certificados internacionalmente para gruas, empilhadores, plataformas elevatórias e guinchos.', 'lifting', 4),
  ('Inspecção Electro-Magnética', 'Utilização de equipamento de detecção de fluxo magnético para examinar superfícies internas e externas do tubo.', 'emi', 5),
  ('Inspecção QA/QC e Serviços de Energia', 'Controlo de qualidade completo e serviços energéticos que garantem conformidade com normas internacionais.', 'qa', 6);

-- Clients
CREATE TABLE IF NOT EXISTS clients (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(200) NOT NULL,
  logo        VARCHAR(500),
  website     VARCHAR(500),
  sort_order  INT         DEFAULT 0,
  active      TINYINT(1)  DEFAULT 1,
  created_at  TIMESTAMP   DEFAULT CURRENT_TIMESTAMP
);

-- Stats
CREATE TABLE IF NOT EXISTS stats (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  number      VARCHAR(20)  NOT NULL,
  suffix      VARCHAR(10)  DEFAULT '',
  label       VARCHAR(200) NOT NULL,
  sort_order  INT          DEFAULT 0,
  active      TINYINT(1)   DEFAULT 1
);

INSERT INTO stats (number, suffix, label, sort_order) VALUES
  ('18', '+', 'Anos de Experiência', 1),
  ('72', '%', 'Técnicos Nacionais',  2),
  ('4',  '',  'Países de Operação',  3),
  ('15', '+', 'Anos Exp. Técnicos',  4)
ON DUPLICATE KEY UPDATE label = VALUES(label);

-- Contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(200) NOT NULL,
  email       VARCHAR(300) NOT NULL,
  phone       VARCHAR(50),
  subject     VARCHAR(300),
  message     TEXT,
  ip          VARCHAR(64),
  `read`      TINYINT(1)   DEFAULT 0,
  created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Admin users
CREATE TABLE IF NOT EXISTS admin_users (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  username    VARCHAR(100) UNIQUE NOT NULL,
  email       VARCHAR(300) UNIQUE NOT NULL,
  password    VARCHAR(255) NOT NULL,
  role        ENUM('super_admin','editor') DEFAULT 'editor',
  last_login  DATETIME,
  active      TINYINT(1)  DEFAULT 1,
  created_at  TIMESTAMP   DEFAULT CURRENT_TIMESTAMP
);

-- Default admin (password: Enagol@2025)
INSERT IGNORE INTO admin_users (username, email, password, role)
VALUES ('admin', 'admin@enagol.co.ao', '$2y$12$LnZXbhpQBHFxO7UPFikLee.j/WO8OJE1C3bCE5VvOJmNBX7LFqB0i', 'super_admin');

-- Activity log
CREATE TABLE IF NOT EXISTS admin_log (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT,
  action      VARCHAR(300),
  ip          VARCHAR(64),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES admin_users(id) ON DELETE SET NULL
);
