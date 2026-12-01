<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='Contactos';
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Contactos e dúvidas</h1></div></header>
  <section class="section"><div class="container">
    <div class="form-grid">
      <div><h2>Informação demonstrativa</h2><p>Luanda, Angola</p><p>+244 000 000 000</p><p>contacto@imetro.demo</p></div>
      <div><h2>Perguntas frequentes</h2>
        <details><summary>Como escolher um curso?</summary><p>Consulte o catálogo e a página de detalhes de cada curso.</p></details>
        <details><summary>Como confirmar a submissão?</summary><p>Depois de enviar o formulário, aparecerá uma referência demonstrativa.</p></details>
      </div>
    </div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
