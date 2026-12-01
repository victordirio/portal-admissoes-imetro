START TRANSACTION;

UPDATE courses
SET status = 'inactive'
WHERE name IN ('Engenharia Informática', 'Gestão de Empresas', 'Redes e Sistemas Informáticos');

UPDATE news
SET status = 'inactive'
WHERE title IN ('Inscrições para o ano lectivo 2026/2027', 'Novo catálogo de cursos');

UPDATE events
SET status = 'inactive'
WHERE title IN ('Sessão de informações', 'Prazo para pré-candidatura');

INSERT INTO departments (name, description)
SELECT 'Ciências Tecnológicas e Engenharia', 'Designação apresentada no catálogo institucional de licenciaturas.'
WHERE NOT EXISTS (SELECT 1 FROM departments WHERE name = 'Ciências Tecnológicas e Engenharia');

INSERT INTO departments (name, description)
SELECT 'Ciências Económicas e Gestão', 'Designação apresentada no catálogo institucional de licenciaturas.'
WHERE NOT EXISTS (SELECT 1 FROM departments WHERE name = 'Ciências Económicas e Gestão');

INSERT INTO departments (name, description)
SELECT 'Área de Ciências Sociais', 'Designação apresentada no catálogo institucional de licenciaturas.'
WHERE NOT EXISTS (SELECT 1 FROM departments WHERE name = 'Área de Ciências Sociais');

UPDATE departments
SET status = 'active'
WHERE name IN (
    'Ciências Tecnológicas e Engenharia',
    'Ciências Económicas e Gestão',
    'Área de Ciências Sociais'
);

INSERT INTO courses (department_id, name, description, duration, schedule, admission_requirements)
SELECT d.id, c.name, 'Descrição oficial da licenciatura por confirmar.',
       'Pendente de confirmação oficial', 'Pendente de confirmação oficial',
       'Consulte os requisitos e o edital no SISA.'
FROM (
    SELECT 'Ciências Tecnológicas e Engenharia' AS department_name, 'Engenharia Civil' AS name
    UNION ALL SELECT 'Ciências Tecnológicas e Engenharia', 'Geologia e Minas'
    UNION ALL SELECT 'Ciências Tecnológicas e Engenharia', 'Engenharia Electrónica e Telecomunicações'
    UNION ALL SELECT 'Ciências Tecnológicas e Engenharia', 'Arquitectura'
    UNION ALL SELECT 'Ciências Tecnológicas e Engenharia', 'Ciências da Computação'
    UNION ALL SELECT 'Ciências Tecnológicas e Engenharia', 'Planeamento Regional e Urbano'
    UNION ALL SELECT 'Ciências Económicas e Gestão', 'Gestão de Recursos Humanos'
    UNION ALL SELECT 'Ciências Económicas e Gestão', 'Administração de Empresas'
    UNION ALL SELECT 'Ciências Económicas e Gestão', 'Economia'
    UNION ALL SELECT 'Ciências Económicas e Gestão', 'Gestão Pública'
    UNION ALL SELECT 'Área de Ciências Sociais', 'Direito'
    UNION ALL SELECT 'Área de Ciências Sociais', 'Jornalismo'
    UNION ALL SELECT 'Área de Ciências Sociais', 'Cinema e Televisão'
) AS c
JOIN departments AS d ON d.name = c.department_name
WHERE NOT EXISTS (SELECT 1 FROM courses AS existing WHERE existing.name = c.name);

UPDATE courses
SET status = 'active'
WHERE name IN (
    'Engenharia Civil',
    'Geologia e Minas',
    'Engenharia Electrónica e Telecomunicações',
    'Arquitectura',
    'Ciências da Computação',
    'Planeamento Regional e Urbano',
    'Gestão de Recursos Humanos',
    'Administração de Empresas',
    'Economia',
    'Gestão Pública',
    'Direito',
    'Jornalismo',
    'Cinema e Televisão'
);

COMMIT;
