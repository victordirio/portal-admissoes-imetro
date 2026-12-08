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

if (isset($_SESSION['administrator'])) {
    $idleLimit = 1800;
    if (
        isset($_SESSION['last_activity'])
        && time() - (int) $_SESSION['last_activity'] > $idleLimit
    ) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        session_start();
    }
    $_SESSION['last_activity'] = time();
}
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

function demo_admin_credentials(): ?array
{
    $enabled = strtolower(trim((string) (getenv('SHOW_DEMO_CREDENTIALS') ?: ''))) === 'true';
    $environment = strtolower(trim((string) (getenv('APP_ENV') ?: 'development')));
    $email = trim((string) (getenv('DEMO_ADMIN_EMAIL') ?: ''));
    $password = (string) (getenv('DEMO_ADMIN_PASSWORD') ?: '');
    $adminEmail = trim((string) (getenv('ADMIN_EMAIL') ?: ''));
    $adminPassword = (string) (getenv('ADMIN_PASSWORD') ?: '');

    if (
        !$enabled ||
        in_array($environment, ['prod', 'production'], true) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !str_ends_with(strtolower($email), '@imetro.demo') ||
        strlen($password) < 16 ||
        strcasecmp($email, $adminEmail) === 0 ||
        ($adminPassword !== '' && hash_equals($adminPassword, $password))
    ) {
        return null;
    }

    return ['email' => $email, 'password' => $password];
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

function client_ip(): string
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function audit_log(string $action, string $entityType, ?int $entityId = null, array $details = []): void
{
    if (!is_admin()) {
        return;
    }

    $administrator = $_SESSION['administrator'];
    try {
        $statement = db()->prepare(
            "INSERT INTO audit_log (administrator_id, action, entity_type, entity_id, details, ip_address)
             VALUES (:administrator_id, :action, :entity_type, :entity_id, :details, :ip_address)"
        );
        $statement->execute([
            'administrator_id' => (int) ($administrator['id'] ?? 0),
            'action' => substr($action, 0, 80),
            'entity_type' => substr($entityType, 0, 80),
            'entity_id' => $entityId,
            'details' => $details ? json_encode($details, JSON_UNESCAPED_UNICODE) : null,
            'ip_address' => client_ip(),
        ]);
    } catch (PDOException $exception) {
        error_log('Falha ao gravar auditoria: ' . $exception->getMessage());
    }
}

function queue_notification(string $recipient, string $subject, string $body): void
{
    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        return;
    }

    try {
        $statement = db()->prepare(
            "INSERT INTO notification_queue (recipient, subject, body)
             VALUES (:recipient, :subject, :body)"
        );
        $statement->execute([
            'recipient' => $recipient,
            'subject' => substr($subject, 0, 180),
            'body' => $body,
        ]);
    } catch (PDOException $exception) {
        error_log('Falha ao colocar notificação na fila: ' . $exception->getMessage());
    }
}

function require_owner(): void
{
    require_admin();
    if (strtolower((string) ($_SESSION['administrator']['role'] ?? 'administrator')) !== 'owner') {
        http_response_code(403);
        exit('Acesso reservado ao proprietário.');
    }
}
