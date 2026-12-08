<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='Contactos';
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Contactos institucionais</h1></div></header>
  <section class="section"><div class="container">
    <p class="section-intro">Contactos apresentados na página inicial oficial do IMETRO.</p>
    <div class="contact-grid">
      <section class="contact-card" aria-labelledby="contact-address">
        <h2 id="contact-address">Localização</h2>
        <p>Morro Bento, Luanda, Angola</p>
      </section>
      <section class="contact-card" aria-labelledby="contact-phone">
        <h2 id="contact-phone">Telefone</h2>
        <p><a href="tel:+244997438199">+244 997 438 199</a></p>
      </section>
      <section class="contact-card" aria-labelledby="contact-email">
        <h2 id="contact-email">Email</h2>
        <p><a href="mailto:Imetroangola17@gmail.com">Imetroangola17@gmail.com</a></p>
      </section>
      <section class="contact-card" aria-labelledby="contact-whatsapp">
        <h2 id="contact-whatsapp">WhatsApp</h2>
        <p><a href="https://wa.me/244997438199" target="_blank" rel="noopener noreferrer">Abrir conversa no WhatsApp</a></p>
      </section>
    </div>
    <div class="notice">
      <p>Os contactos acima foram recolhidos da página inicial institucional; números de páginas antigas não foram combinados. O formulário deste portal não submete candidaturas ao IMETRO.</p>
    </div>
    <div class="faq-list">
      <h2>Perguntas frequentes</h2>
      <details><summary>Como posso confirmar uma inscrição oficial?</summary><p>Contacte directamente o IMETRO. O formulário deste portal é apenas uma simulação.</p></details>
      <details><summary>Onde consulto o processo de admissão?</summary><p>Leia o edital e o manual disponibilizados no site institucional e confirme datas e requisitos directamente com o IMETRO.</p></details>
    </div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
