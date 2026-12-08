<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/bootstrap.php';

$name = trim((string) (getenv('ADMIN_NAME') ?: ''));
$email = trim((string) (getenv('ADMIN_EMAIL') ?: ''));
$password = (string) (getenv('ADMIN_PASSWORD') ?: '');
$showDemoCredentials = strtolower(trim((string) (getenv('SHOW_DEMO_CREDENTIALS') ?: ''))) === 'true';
$environment = strtolower(trim((string) (getenv('APP_ENV') ?: 'development')));
$demoCredentials = demo_admin_credentials();

if ($name === '' || $email === '' || strlen($password) < 8 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Defina ADMIN_NAME, ADMIN_EMAIL e ADMIN_PASSWORD (mínimo 8 caracteres).\n");
    exit(1);
}

if (
    $showDemoCredentials &&
    !in_array($environment, ['prod', 'production'], true) &&
    $demoCredentials === null
) {
    fwrite(STDERR, "SHOW_DEMO_CREDENTIALS requer credenciais exclusivas @imetro.demo e palavra-passe de demonstração válida.\n");
    exit(1);
}

$statement = db()->prepare(
    "INSERT INTO administrators (name, email, password, role, active)
     VALUES (:name, :email, :password, 'owner', 1)
     ON DUPLICATE KEY UPDATE name=:name_update, password=:password_update, role='owner', active=1"
);
$statement->execute([
    'name' => $name,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'name_update' => $name,
    'password_update' => password_hash($password, PASSWORD_DEFAULT),
]);

echo "Conta administrativa configurada para {$email}\n";

if ($demoCredentials !== null) {
    $demoStatement = db()->prepare(
        "INSERT INTO administrators (name, email, password)
         VALUES (:name, :email, :password)
         ON DUPLICATE KEY UPDATE name=:name_update, password=:password_update"
    );
    $demoStatement->execute([
        'name' => 'Administrador de Demonstração',
        'email' => $demoCredentials['email'],
        'password' => password_hash($demoCredentials['password'], PASSWORD_DEFAULT),
        'name_update' => 'Administrador de Demonstração',
        'password_update' => password_hash($demoCredentials['password'], PASSWORD_DEFAULT),
    ]);

    echo "Conta de demonstração configurada para {$demoCredentials['email']}\n";
}
