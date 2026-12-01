<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'Início';
$catalog = require __DIR__ . '/../config/catalog.php';
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <h1>Licenciaturas no IMETRO, em Luanda</h1>
        <p>O site institucional apresenta 13 licenciaturas. A inscrição oficial de candidatos é feita através do SISA.</p>
        <div class="hero-actions">
          <a class="button button-primary" href="<?= e(portal_url('sisa')) ?>" target="_blank" rel="noopener noreferrer">Iniciar inscrição no SISA</a>
          <a class="button button-secondary" href="/public/cursos.php">Consultar licenciaturas</a>
        </div>
        <p class="demo-note">O formulário deste portal é demonstrativo e não substitui uma inscrição oficial.</p>
        <a class="hero-demo-link" href="/public/precandidatura.php">Testar a pré-candidatura demonstrativa</a>
      </div>
      <aside class="hero-reference" aria-label="Logótipo do IMETRO">
        <img src="/assets/images/identidade/logo-imetro-original.png" alt="" width="283" height="235">
      </aside>
    </div>
  </section>

  <section class="section" id="licenciaturas" aria-labelledby="courses-title">
    <div class="container">
      <div class="section-title-row">
        <div>
          <h2 id="courses-title">Licenciaturas</h2>
          <p class="section-intro">Catálogo organizado pelas designações e áreas apresentadas nas fontes institucionais consultadas.</p>
        </div>
        <a class="text-link" href="/public/cursos.php">Ver catálogo completo</a>
      </div>
      <div class="course-grid">
        <?php foreach ($catalog as $course): ?>
          <article class="course-card">
            <span class="course-icon" aria-hidden="true"><i class="fa-solid <?= e($course['icon']) ?>"></i></span>
            <h3><?= e($course['name']) ?></h3>
            <p class="department"><?= e($course['department']) ?></p>
            <div class="course-links">
              <a href="/public/curso.php?slug=<?= e($course['slug']) ?>">Ver curso</a>
              <a href="<?= e(portal_url('sisa')) ?>" target="_blank" rel="noopener noreferrer">Inscrição oficial</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-muted" id="processo" aria-labelledby="process-title">
    <div class="container">
      <h2 id="process-title">Processo de admissão</h2>
      <p class="section-intro">Consulte sempre os canais oficiais para confirmar os passos e condições em vigor.</p>
      <div class="steps">
        <article class="step"><strong>1</strong><h3>Escolha uma licenciatura</h3><p>Consulte as designações e as áreas do catálogo.</p></article>
        <article class="step"><strong>2</strong><h3>Leia os documentos oficiais</h3><p>Consulte o edital e o manual do exame de acesso.</p></article>
        <article class="step"><strong>3</strong><h3>Inscreva-se no SISA</h3><p>O SISA é o canal oficial de inscrição indicado pelo IMETRO.</p></article>
      </div>
    </div>
  </section>

  <section class="section" id="documentos" aria-labelledby="documents-title">
    <div class="container">
      <h2 id="documents-title">Editais e documentos</h2>
      <p class="section-intro">As ligações abaixo são as publicadas no site institucional. Consulte a página de origem para confirmar a validade e o ano lectivo.</p>
      <div class="resource-list">
        <a class="resource-card" href="http://www.imetroangola.com/Editaldoexame.pdf" target="_blank" rel="noopener noreferrer">
          <i class="fa-regular fa-file-lines" aria-hidden="true"></i><span><strong>Edital do exame de acesso</strong><small>PDF no site institucional; ano lectivo não confirmado nesta página.</small></span>
        </a>
        <a class="resource-card" href="http://www.imetroangola.com/manualdoexame.pdf" target="_blank" rel="noopener noreferrer">
          <i class="fa-regular fa-file-pdf" aria-hidden="true"></i><span><strong>Manual do exame</strong><small>Material oficial ligado a partir do site institucional.</small></span>
        </a>
        <a class="resource-card" href="<?= e(portal_url('sisa')) ?>" target="_blank" rel="noopener noreferrer">
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span><strong>Inscrição online no SISA</strong><small>Canal oficial de inscrição para candidatos.</small></span>
        </a>
      </div>
    </div>
  </section>

  <section class="section section-muted" id="perguntas" aria-labelledby="faq-title">
    <div class="container faq-list">
      <h2 id="faq-title">Perguntas frequentes</h2>
      <details><summary>Este formulário é uma inscrição oficial?</summary><p>Não. A pré-candidatura deste portal é demonstrativa. Para a inscrição oficial, utilize o <a href="<?= e(portal_url('sisa')) ?>" target="_blank" rel="noopener noreferrer">SISA</a>.</p></details>
      <details><summary>Quais são os requisitos e as datas para 2026/2027?</summary><p>Não foi confirmada nesta página uma lista vigente de requisitos ou um calendário para 2026/2027. Consulte o edital e o SISA antes de agir.</p></details>
      <details><summary>Onde encontro o manual e o edital?</summary><p>As ligações publicadas pelo IMETRO estão na secção <a href="#documentos">Editais e documentos</a>.</p></details>
      <details><summary>Como posso contactar o IMETRO?</summary><p>Consulte os contactos institucionais na página de <a href="/public/contactos.php">Contactos</a>.</p></details>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
