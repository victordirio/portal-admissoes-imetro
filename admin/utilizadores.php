<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_owner();
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_POST['delete'])) {
        $id = (int) $_POST['delete'];
        if ($id === (int) $_SESSION['administrator']['id']) {
            $errors[] = 'Não pode remover a sua própria conta.';
        } else {
            $exists = db()->prepare("SELECT id FROM administrators WHERE id=:id");
            $exists->execute(['id' => $id]);
            if ($exists->fetch()) {
                db()->prepare("DELETE FROM administrators WHERE id=:id")->execute(['id' => $id]);
                audit_log('delete', 'administrator', $id);
                $message = 'Conta removida.';
            }
        }
    } elseif (isset($_POST['toggle'])) {
        $id = (int) $_POST['toggle'];
        if ($id === (int) $_SESSION['administrator']['id']) {
            $errors[] = 'Não pode desactivar a sua própria conta.';
        } else {
            db()->prepare("UPDATE administrators SET active=IF(active=1,0,1) WHERE id=:id")->execute(['id' => $id]);
            audit_log('toggle_active', 'administrator', $id);
            $message = 'Estado da conta actualizado.';
        }
    } elseif (isset($_POST['reset'])) {
        $id = (int) $_POST['reset'];
        $temporaryPassword = bin2hex(random_bytes(12));
        db()->prepare("UPDATE administrators SET password=:password,active=1 WHERE id=:id")->execute([
            'password' => password_hash($temporaryPassword, PASSWORD_DEFAULT),
            'id' => $id,
        ]);
        audit_log('reset_password', 'administrator', $id);
        $message = 'Palavra-passe temporária: ' . $temporaryPassword;
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $role = (string) ($_POST['role'] ?? 'administrator');
        $active = isset($_POST['active']) ? 1 : 0;
        if (!valid_text($name, 3, 120) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Informe nome e email válidos.';
        } elseif (strlen($password) < 12) {
            $errors[] = 'A palavra-passe deve ter pelo menos 12 caracteres.';
        } elseif (!in_array($role, ['owner', 'administrator'], true)) {
            $errors[] = 'Função inválida.';
        } else {
            $statement = db()->prepare(
                "INSERT INTO administrators (name,email,password,role,active)
                 VALUES (:name,:email,:password,:role,:active)"
            );
            try {
                $statement->execute([
                    'name' => $name,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => $role,
                    'active' => $active,
                ]);
                audit_log('create', 'administrator', (int) db()->lastInsertId(), ['email' => $email, 'role' => $role]);
                $message = 'Conta criada.';
            } catch (PDOException $exception) {
                $errors[] = 'Não foi possível criar a conta. Confirme que o email ainda não existe.';
            }
        }
    }
}

$administrators = db()->query("SELECT id,name,email,role,active,last_login_at FROM administrators ORDER BY name")->fetchAll();
?>
<!doctype html>
<html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Utilizadores</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-layout"><?php require_once __DIR__ . '/includes/sidebar.php'; ?><main class="admin-main">
<h1>Utilizadores administrativos</h1>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="form-panel" method="post">
<?= csrf_field() ?>
<div class="form-grid">
<div><label for="name">Nome</label><input id="name" name="name" required></div>
<div><label for="email">Email</label><input id="email" name="email" type="email" required></div>
<div><label for="password">Palavra-passe</label><input id="password" name="password" type="password" minlength="12" required></div>
<div><label for="role">Função</label><select id="role" name="role"><option value="administrator">Administrador</option><option value="owner">Proprietário</option></select></div>
<div><label><input type="checkbox" name="active" checked style="width:auto;min-height:auto"> Conta activa</label></div>
</div><button class="button button-primary" type="submit" style="margin-top:1rem">Criar conta</button>
</form>
<div class="table-wrap"><table><thead><tr><th>Nome</th><th>Email</th><th>Função</th><th>Estado</th><th>Último acesso</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($administrators as $administrator): ?><tr><td><?= e($administrator['name']) ?></td><td><?= e($administrator['email']) ?></td><td><?= e($administrator['role']) ?></td><td><?= (int) $administrator['active'] === 1 ? 'Activa' : 'Inactiva' ?></td><td><?= e($administrator['last_login_at'] ? date('d/m/Y H:i', strtotime($administrator['last_login_at'])) : '-') ?></td><td><?php if ((int) $administrator['id'] !== (int) $_SESSION['administrator']['id']): ?><form method="post" style="display:inline"><?= csrf_field() ?><button type="submit" name="toggle" value="<?= (int) $administrator['id'] ?>" style="border:0;background:none;color:#163a78"><?= (int) $administrator['active'] === 1 ? 'Desactivar' : 'Activar' ?></button></form> <form method="post" style="display:inline"><?= csrf_field() ?><button type="submit" name="reset" value="<?= (int) $administrator['id'] ?>" data-confirm="Gerar nova palavra-passe temporária?" style="border:0;background:none;color:#163a78">Redefinir</button></form> <form method="post" style="display:inline"><?= csrf_field() ?><button type="submit" name="delete" value="<?= (int) $administrator['id'] ?>" data-confirm="Remover esta conta?" style="border:0;background:none;color:#9e2f35">Remover</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div>
</main></div><script src="/assets/js/app.js"></script></body></html>
