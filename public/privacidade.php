<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'Privacidade';
$message = '';
$reference = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $type = (string) ($_POST['request_type'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($type, ['export', 'delete'], true)) {
        $message = 'Informe um email válido e selecione o pedido.';
    } else {
        $reference = strtoupper(bin2hex(random_bytes(18)));
        try {
            db()->prepare(
                "INSERT INTO privacy_requests (email, reference, request_type)
                 VALUES (:email, :reference, :request_type)"
            )->execute([
                'email' => $email,
                'reference' => $reference,
                'request_type' => $type,
            ]);
            $message = 'Pedido recebido. A equipa administrativa tratará o pedido após verificar a identidade do titular.';
        } catch (PDOException $exception) {
            $message = 'Não foi possível registar o pedido neste momento.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Privacidade e dados pessoais</h1></div></header>
  <section class="section"><div class="container">
    <div class="form-panel">
      <h2>Utilização dos dados</h2>
      <p>Este portal utiliza os dados submetidos na candidatura demonstrativa exclusivamente para percorrer o fluxo de exemplo e permitir a gestão administrativa local. Os dados não são enviados ao IMETRO nem a sistemas oficiais.</p>
      <h2>Finalidade e retenção</h2>
      <p>A informação é utilizada para demonstrar uma candidatura e pode ser consultada pelo administrador durante o período de demonstração. Quando não for necessária, deve ser eliminada pelo backoffice ou mediante pedido abaixo.</p>
      <h2>Direitos e pedidos</h2>
      <p>Pode solicitar uma exportação ou eliminação dos dados associados ao seu email. Os pedidos ficam sujeitos a confirmação de identidade.</p>
      <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
      <?php if ($reference): ?><p>Referência do pedido: <strong><?= e($reference) ?></strong></p><?php endif; ?>
      <form method="post">
        <?= csrf_field() ?>
        <div class="form-grid">
          <div class="full"><label for="privacy_email">Email utilizado na candidatura demonstrativa</label><input id="privacy_email" name="email" type="email" required></div>
          <div class="full"><label for="request_type">Tipo de pedido</label><select id="request_type" name="request_type" required><option value="">Selecione</option><option value="export">Exportar os meus dados</option><option value="delete">Eliminar os meus dados</option></select></div>
        </div>
        <button class="button button-primary" type="submit">Submeter pedido</button>
      </form>
    </div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
