<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$logs = db()->query(
    "SELECT l.*,a.name administrator_name,a.email administrator_email
     FROM audit_log l LEFT JOIN administrators a ON a.id=l.administrator_id
     ORDER BY l.created_at DESC LIMIT 500"
)->fetchAll();
?>
<!doctype html>
<html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Auditoria</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-layout"><?php require_once __DIR__ . '/includes/sidebar.php'; ?><main class="admin-main">
<h1>Registo de auditoria</h1>
<div class="table-wrap"><table><thead><tr><th>Data</th><th>Administrador</th><th>Ação</th><th>Entidade</th><th>Detalhes</th><th>IP</th></tr></thead><tbody>
<?php foreach ($logs as $log): ?><tr><td><?= e(date('d/m/Y H:i:s', strtotime($log['created_at']))) ?></td><td><?= e($log['administrator_name'] ?: 'Sistema') ?><br><small><?= e($log['administrator_email'] ?: '') ?></small></td><td><?= e($log['action']) ?></td><td><?= e($log['entity_type']) ?><?= $log['entity_id'] ? ' #' . (int) $log['entity_id'] : '' ?></td><td><?= e($log['details'] ?: '-') ?></td><td><?= e($log['ip_address'] ?: '-') ?></td></tr><?php endforeach; ?>
</tbody></table></div>
</main></div></body></html>
