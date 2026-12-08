<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');
    $request = db()->prepare("SELECT * FROM privacy_requests WHERE id=:id");
    $request->execute(['id' => $id]);
    $row = $request->fetch();
    if (!$row) {
        $message = 'Pedido não encontrado.';
    } elseif ($action === 'export') {
        $applications = db()->prepare(
            "SELECT reference_code,full_name,email,phone,academic_qualification,status,created_at
             FROM applications WHERE email=:email ORDER BY created_at DESC"
        );
        $applications->execute(['email' => $row['email']]);
        $rows = $applications->fetchAll();
        db()->prepare("UPDATE privacy_requests SET status='completed',completed_at=NOW() WHERE id=:id")->execute(['id' => $id]);
        audit_log('export_data', 'privacy_request', $id, ['email' => $row['email'], 'count' => count($rows)]);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="dados-pessoais.csv"');
        $output = fopen('php://output', 'w');
        fprintf($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Referência','Nome','Email','Telefone','Qualificação','Estado','Criada em'], ';');
        foreach ($rows as $data) {
            fputcsv($output, [
                $data['reference_code'],
                $data['full_name'],
                $data['email'],
                $data['phone'],
                $data['academic_qualification'],
                $data['status'],
                $data['created_at'],
            ], ';');
        }
        fclose($output);
        exit;
    } elseif ($action === 'complete') {
        db()->prepare("UPDATE privacy_requests SET status='completed',completed_at=NOW() WHERE id=:id")->execute(['id' => $id]);
        audit_log('complete', 'privacy_request', $id, ['request_type' => $row['request_type'], 'email' => $row['email']]);
        $message = 'Pedido marcado como concluído.';
    } elseif ($action === 'delete') {
        db()->prepare("DELETE FROM applications WHERE email=:email")->execute(['email' => $row['email']]);
        db()->prepare("UPDATE privacy_requests SET status='completed',completed_at=NOW() WHERE id=:id")->execute(['id' => $id]);
        audit_log('delete_data', 'privacy_request', $id, ['email' => $row['email']]);
        $message = 'Dados associados ao pedido eliminados.';
    }
}

$requests = db()->query("SELECT * FROM privacy_requests ORDER BY requested_at DESC")->fetchAll();
?>
<!doctype html>
<html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Privacidade</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-layout"><?php require_once __DIR__ . '/includes/sidebar.php'; ?><main class="admin-main">
<h1>Pedidos de privacidade</h1>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<div class="table-wrap"><table><thead><tr><th>Referência</th><th>Email</th><th>Tipo</th><th>Estado</th><th>Pedido</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($requests as $request): ?><tr><td><?= e($request['reference']) ?></td><td><?= e($request['email']) ?></td><td><?= e($request['request_type']) ?></td><td><?= e($request['status']) ?></td><td><?= e(date('d/m/Y H:i', strtotime($request['requested_at']))) ?></td><td>
<?php if ($request['status'] !== 'completed'): ?>
<form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $request['id'] ?>"><button type="submit" name="action" value="complete">Concluído</button></form>
<?php if ($request['request_type'] === 'export'): ?><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $request['id'] ?>"><button type="submit" name="action" value="export">Exportar dados</button></form><?php endif; ?>
<?php if ($request['request_type'] === 'delete'): ?><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $request['id'] ?>"><button type="submit" name="action" value="delete" data-confirm="Eliminar todas as pré-candidaturas deste email?">Eliminar dados</button></form><?php endif; ?>
<?php endif; ?>
</td></tr><?php endforeach; ?>
</tbody></table></div>
</main></div><script src="/assets/js/app.js"></script></body></html>
