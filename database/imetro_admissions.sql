CREATE DATABASE IF NOT EXISTS imetro_admissions CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE imetro_admissions;

CREATE TABLE administrators (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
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
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id)
) ENGINE=InnoDB;

INSERT INTO departments (name, description) VALUES
('Engenharias', 'Formação aplicada às áreas técnicas e industriais.'),
('Gestão e Economia', 'Cursos ligados à gestão, finanças e empreendedorismo.'),
('Tecnologias', 'Tecnologias digitais, informática e sistemas.');

INSERT INTO courses (department_id, name, description, duration, schedule, admission_requirements) VALUES
(1, 'Engenharia Informática', 'Formação em desenvolvimento de software, sistemas e redes.', '5 anos', 'Pós-laboral', 'Ensino médio concluído e prova de acesso demonstrativa.'),
(1, 'Engenharia Civil', 'Projecto, construção e gestão de infra-estruturas.', '5 anos', 'Laboral', 'Ensino médio concluído e prova de acesso demonstrativa.'),
(2, 'Gestão de Empresas', 'Competências em gestão, finanças e liderança organizacional.', '4 anos', 'Pós-laboral', 'Ensino médio concluído.'),
(3, 'Redes e Sistemas Informáticos', 'Infra-estruturas digitais, segurança e administração de sistemas.', '4 anos', 'Laboral', 'Ensino médio concluído e conhecimentos básicos de informática.');

INSERT INTO news (title, summary, content, publication_date) VALUES
('Inscrições para o ano lectivo 2026/2027', 'Consulte as informações gerais sobre o período demonstrativo de admissão.', 'Este comunicado apresenta um calendário académico fictício para demonstração do portal.', '2026-12-01'),
('Novo catálogo de cursos', 'Conheça a oferta formativa disponível no portal.', 'A equipa académica disponibilizou uma visão geral dos cursos demonstrativos.', '2026-11-25');

INSERT INTO events (title, description, event_date, location) VALUES
('Sessão de informações', 'Apresentação geral do processo demonstrativo de admissão.', '2027-02-12', 'Auditório principal'),
('Prazo para pré-candidatura', 'Encerramento da pré-candidatura académica demonstrativa.', '2027-03-20', 'Portal online');
