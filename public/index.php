<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'Início';
$catalog = require __DIR__ . '/../config/catalog.php';
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <section class="hero">
    <picture class="hero-photo">
      <source srcset="/assets/images/fotografias/campus-imetro-principal.webp" type="image/webp">
      <img src="/imagens/campus/campus-imetro-principal.jpg" alt="Vista panorâmica do campus do IMETRO." width="1726" height="911" fetchpriority="high">
    </picture>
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

  <section class="section section-muted" id="campus" aria-labelledby="campus-title">
    <div class="container feature-split">
      <div class="feature-copy">
        <h2 id="campus-title">Campus e instalações</h2>
        <p class="section-intro">Conheça os espaços do IMETRO e os ambientes de aprendizagem apresentados nesta galeria institucional.</p>
        <p>As fotografias mostram o pátio central, as instalações e os laboratórios utilizados em actividades académicas.</p>
      </div>
      <figure class="photo-feature photo-feature-wide">
        <picture>
          <source srcset="/assets/images/fotografias/campus-imetro-patio-central.webp" type="image/webp">
          <img src="/imagens/campus/campus-imetro-patio-central.jpg" alt="Vista do pátio central do IMETRO." width="1365" height="768" loading="lazy" decoding="async">
        </picture>
        <figcaption>Pátio central do IMETRO</figcaption>
      </figure>
    </div>
    <div class="container">
      <h3 class="gallery-heading">Espaços de aprendizagem</h3>
      <div class="photo-grid">
        <figure class="photo-feature">
          <picture>
            <source srcset="/assets/images/fotografias/campus-imetro-instalacoes.webp" type="image/webp">
            <img src="/imagens/campus/campus-imetro-instalacoes.jpg" alt="Instalações do campus do IMETRO." width="1376" height="768" loading="lazy" decoding="async">
          </picture>
          <figcaption>Instalações do campus</figcaption>
        </figure>
        <figure class="photo-feature">
          <picture>
            <source srcset="/assets/images/fotografias/laboratorio-informatica.webp" type="image/webp">
            <img src="/imagens/laboratorios/laboratorio-informatica.jpg" alt="Laboratório de informática do IMETRO." width="1376" height="768" loading="lazy" decoding="async">
          </picture>
          <figcaption>Laboratório de informática</figcaption>
        </figure>
        <figure class="photo-feature">
          <picture>
            <source srcset="/assets/images/fotografias/laboratorio-aulas-praticas.webp" type="image/webp">
            <img src="/imagens/laboratorios/laboratorio-aulas-praticas.jpg" alt="Actividade prática num laboratório do IMETRO." width="1376" height="768" loading="lazy" decoding="async">
          </picture>
          <figcaption>Aulas práticas</figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="section" id="vida-academica" aria-labelledby="life-title">
    <div class="container feature-split feature-split-reverse">
      <figure class="photo-feature photo-feature-wide">
        <picture>
          <source srcset="/assets/images/fotografias/estudantes-vida-academica.webp" type="image/webp">
          <img src="/imagens/estudantes/estudantes-vida-academica.jpg" alt="Estudantes do IMETRO em actividade da vida académica." width="2048" height="1365" loading="lazy" decoding="async">
        </picture>
        <figcaption>Vida académica no IMETRO</figcaption>
      </figure>
      <div class="feature-copy">
        <h2 id="life-title">Vida académica</h2>
        <p class="section-intro">Momentos de aprendizagem, colaboração e celebração fazem parte do percurso dos estudantes.</p>
        <a class="text-link" href="/public/noticias.php">Ver notícias e eventos</a>
      </div>
    </div>
    <div class="container photo-grid">
      <figure class="photo-feature">
        <picture>
          <source srcset="/assets/images/fotografias/estudantes-sala-aula.webp" type="image/webp">
          <img src="/imagens/estudantes/estudantes-sala-aula.jpg" alt="Estudantes do IMETRO numa sala de aula." width="2048" height="1365" loading="lazy" decoding="async">
        </picture>
        <figcaption>Aprendizagem em sala de aula</figcaption>
      </figure>
      <figure class="photo-feature">
        <picture>
          <source srcset="/assets/images/fotografias/estudantes-estudo-grupo.webp" type="image/webp">
          <img src="/imagens/estudantes/estudantes-estudo-grupo.jpg" alt="Estudantes do IMETRO a estudar em grupo." width="2048" height="1365" loading="lazy" decoding="async">
        </picture>
        <figcaption>Estudo em grupo</figcaption>
      </figure>
      <figure class="photo-feature">
        <picture>
          <source srcset="/assets/images/fotografias/evento-graduacao.webp" type="image/webp">
          <img src="/imagens/eventos/evento-graduacao.jpg" alt="Cerimónia de graduação no IMETRO." width="1365" height="2048" loading="lazy" decoding="async">
        </picture>
        <figcaption>Cerimónia de graduação</figcaption>
      </figure>
    </div>
  </section>

  <section class="section section-muted" id="destaques" aria-labelledby="highlights-title">
    <div class="container feature-split">
      <div class="feature-copy">
        <h2 id="highlights-title">Destaques académicos</h2>
        <p class="section-intro">Acompanhe actividades e iniciativas institucionais através das fotografias disponíveis.</p>
        <a class="text-link" href="/public/noticias.php">Mais notícias e eventos</a>
      </div>
      <figure class="photo-feature photo-feature-portrait">
        <picture>
          <source srcset="/assets/images/fotografias/noticia-atividade-academica.webp" type="image/webp">
          <img src="/imagens/noticias/noticia-atividade-academica.jpg" alt="Actividade académica realizada no IMETRO." width="968" height="1280" loading="lazy" decoding="async">
        </picture>
        <figcaption>Actividade académica</figcaption>
      </figure>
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
