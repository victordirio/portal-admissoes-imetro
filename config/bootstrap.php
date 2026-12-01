<?php
declare(strict_types=1);

$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || ((getenv('APP_ENV') ?: 'development') === 'production');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once __DIR__ . '/database.php';

function portal_url(string $name): string
{
    $urls = [
        'institutional' => rtrim((string) (getenv('IMETRO_INSTITUTIONAL_URL') ?: 'http://www.imetroangola.com'), '/') . '/',
        'admissions' => trim((string) (getenv('ADMISSIONS_PORTAL_URL') ?: '')),
        'sisa' => (string) (getenv('SISA_URL') ?: 'https://sisa.unimetro.org/viewCandidaturaOnlineAviso'),
    ];

    if (!array_key_exists($name, $urls)) {
        throw new InvalidArgumentException('URL do portal desconhecido.');
    }

    return $urls[$name];
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (
        empty($_POST['csrf_token']) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Pedido inválido.');
    }
}

function is_admin(): bool
{
    return !empty($_SESSION['administrator']);
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function valid_text(string $value, int $min, int $max): bool
{
    $length = mb_strlen(trim($value));
    return $length >= $min && $length <= $max;
}
