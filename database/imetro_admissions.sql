CREATE DATABASE IF NOT EXISTS imetro_admissions CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE imetro_admissions;

CREATE TABLE administrators (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('owner','administrator') NOT NULL DEFAULT 'administrator',
  active TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE departments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  status ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE courses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  department_id INT UNSIGNED NOT NULL,
  name VARCHAR(160) NOT NULL,
  description TEXT NOT NULL,
  duration VARCHAR(80) NOT NULL,
  schedule VARCHAR(120) NOT NULL,
  admission_requirements TEXT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id)
) ENGINE=InnoDB;

CREATE TABLE news (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  summary VARCHAR(300) NOT NULL,
  content TEXT NOT NULL,
  image VARCHAR(255) NULL,
  publication_date DATE NOT NULL,
  status ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  event_date DATE NOT NULL,
  location VARCHAR(180) NOT NULL,
  status ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE applications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference_code VARCHAR(30) NOT NULL UNIQUE,
  full_name VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  academic_qualification VARCHAR(180) NOT NULL,
  course_id INT UNSIGNED NOT NULL,
  status ENUM('Recebida','Em análise','Aprovada','Rejeitada') DEFAULT 'Recebida',
  privacy_consent_at TIMESTAMP NULL,
  privacy_consent_ip VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id)
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_attempt_email_ip (email, ip_address, attempted_at)
) ENGINE=InnoDB;

CREATE TABLE audit_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  administrator_id INT UNSIGNED NULL,
  action VARCHAR(80) NOT NULL,
  entity_type VARCHAR(80) NOT NULL,
  entity_id BIGINT UNSIGNED NULL,
  details JSON NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_audit_created_at (created_at),
  INDEX idx_audit_entity (entity_type, entity_id)
) ENGINE=InnoDB;

CREATE TABLE privacy_requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL,
  reference VARCHAR(36) NOT NULL UNIQUE,
  request_type ENUM('export','delete') NOT NULL,
  status ENUM('pending','completed','rejected') NOT NULL DEFAULT 'pending',
  requested_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  completed_at TIMESTAMP NULL,
  INDEX idx_privacy_email (email),
  INDEX idx_privacy_status (status)
) ENGINE=InnoDB;

CREATE TABLE notification_queue (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  recipient VARCHAR(190) NOT NULL,
  subject VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  status ENUM('pending','sent','failed') NOT NULL DEFAULT 'pending',
  attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  last_error VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  sent_at TIMESTAMP NULL,
  INDEX idx_notification_status (status, created_at)
) ENGINE=InnoDB;

INSERT INTO departments (name, description) VALUES
('Ciências Tecnológicas e Engenharia', 'Designação apresentada no catálogo institucional de licenciaturas.'),
('Ciências Económicas e Gestão', 'Designação apresentada no catálogo institucional de licenciaturas.'),
('Área de Ciências Sociais', 'Designação apresentada no catálogo institucional de licenciaturas.');

INSERT INTO courses (department_id, name, description, duration, schedule, admission_requirements) VALUES
(1, 'Engenharia Civil', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(1, 'Geologia e Minas', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(1, 'Engenharia Electrónica e Telecomunicações', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(1, 'Arquitectura', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(1, 'Ciências da Computação', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(1, 'Planeamento Regional e Urbano', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(2, 'Gestão de Recursos Humanos', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(2, 'Administração de Empresas', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(2, 'Economia', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(2, 'Gestão Pública', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(3, 'Direito', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(3, 'Jornalismo', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.'),
(3, 'Cinema e Televisão', 'Descrição oficial da licenciatura por confirmar.', 'Pendente de confirmação oficial', 'Pendente de confirmação oficial', 'Consulte os requisitos e o edital no SISA.');

INSERT INTO news (title, summary, content, publication_date, status) VALUES
('Inscrições para o ano lectivo 2026/2027', 'Registo demonstrativo antigo; não é uma informação institucional confirmada.', 'Conteúdo de demonstração preservado para referência administrativa. Consulte os canais oficiais para informação actual.', '2026-12-01', 'inactive'),
('Novo catálogo de cursos', 'Registo demonstrativo antigo; não é uma informação institucional confirmada.', 'Conteúdo de demonstração preservado para referência administrativa. Consulte o catálogo institucional actual.', '2026-11-25', 'inactive');

INSERT INTO events (title, description, event_date, location, status) VALUES
('Sessão de informações', 'Evento demonstrativo antigo; não é uma data institucional confirmada.', '2027-02-12', 'Pendente de confirmação', 'inactive'),
('Prazo para pré-candidatura', 'Evento demonstrativo antigo; não é uma data institucional confirmada.', '2027-03-20', 'Pendente de confirmação', 'inactive');
