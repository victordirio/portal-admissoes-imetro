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

if ($name === '' || $email === '' || strlen($password) < 8 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Defina ADMIN_NAME, ADMIN_EMAIL e ADMIN_PASSWORD (mínimo 8 caracteres).\n");
    exit(1);
}

$statement = db()->prepare(
    "INSERT INTO administrators (name, email, password)
     VALUES (:name, :email, :password)
     ON DUPLICATE KEY UPDATE name=:name_update, password=:password_update"
);
$statement->execute([
    'name' => $name,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'name_update' => $name,
    'password_update' => password_hash($password, PASSWORD_DEFAULT),
]);

echo "Conta administrativa configurada para {$email}\n";
