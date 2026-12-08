<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/bootstrap.php';

if (strtolower(trim((string) (getenv('NOTIFICATION_ENABLED') ?: 'false'))) !== 'true') {
    fwrite(STDOUT, "Notificações desactivadas. Defina NOTIFICATION_ENABLED=true para processar a fila.\n");
    exit(0);
}

$enabled = db()->query(
    "SELECT id,recipient,subject,body,attempts
     FROM notification_queue
     WHERE status='pending' AND attempts < 5
     ORDER BY created_at ASC
     LIMIT 25"
)->fetchAll();

foreach ($enabled as $notification) {
    $attempts = (int) $notification['attempts'] + 1;
    $headers = "From: Portal IMETRO <no-reply@localhost>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    if (@mail($notification['recipient'], $notification['subject'], $notification['body'], $headers)) {
        db()->prepare("UPDATE notification_queue SET status='sent',attempts=:attempts,sent_at=NOW() WHERE id=:id")
            ->execute(['attempts' => $attempts, 'id' => $notification['id']]);
        fwrite(STDOUT, "Notificação {$notification['id']} enviada.\n");
    } else {
        $nextStatus = $attempts >= 5 ? 'failed' : 'pending';
        db()->prepare("UPDATE notification_queue SET status=:status,attempts=:attempts,last_error='mail() falhou' WHERE id=:id")
            ->execute(['status' => $nextStatus, 'attempts' => $attempts, 'id' => $notification['id']]);
        fwrite(STDERR, "Notificação {$notification['id']} falhou.\n");
    }
}
