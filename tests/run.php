<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$failures = [];

function test(string $name, callable $callback): void
{
    global $failures;
    try {
        $callback();
        echo "[PASS] {$name}\n";
    } catch (Throwable $exception) {
        $failures[] = $name;
        echo "[FAIL] {$name}: {$exception->getMessage()}\n";
    }
}

test('HTML escaping is safe', function () use ($root) {
    require_once $root . '/config/bootstrap.php';
    $value = e('<script>alert("x")</script>');
    if (str_contains($value, '<script>')) {
        throw new RuntimeException('Unsafe HTML output');
    }
});

test('demo credentials are disabled in production', function () use ($root) {
    putenv('APP_ENV=production');
    putenv('SHOW_DEMO_CREDENTIALS=true');
    putenv('DEMO_ADMIN_EMAIL=demo@imetro.demo');
    putenv('DEMO_ADMIN_PASSWORD=IMETRO-Demo-Only-2026');
    require_once $root . '/config/bootstrap.php';
    if (demo_admin_credentials() !== null) {
        throw new RuntimeException('Production exposed demo credentials');
    }
});

test('catalog contains 13 courses', function () use ($root) {
    $catalog = require $root . '/config/catalog.php';
    if (count($catalog) !== 13) {
        throw new RuntimeException('Unexpected catalog count');
    }
});

test('migration has operational tables', function () use ($root) {
    $sql = file_get_contents($root . '/database/migrations/2026-12-08-operational-hardening.sql');
    foreach (['login_attempts', 'audit_log', 'privacy_requests', 'notification_queue'] as $table) {
        if (!str_contains($sql, $table)) {
            throw new RuntimeException("Missing table {$table}");
        }
    }
});

exit($failures ? 1 : 0);
