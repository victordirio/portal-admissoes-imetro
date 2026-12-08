<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='Processo de admissão';
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Processo de admissão</h1></div></header>
  <section class="section"><div class="container">
    <p class="section-intro">Preencha o formulário de candidatura aos exames de acesso neste portal.</p>
    <div class="notice">
      <strong>Datas e requisitos para 2026/2027 por confirmar</strong>
      <p>Este portal não tem confirmação actualizada de taxas, datas, documentos ou requisitos. Consulte o edital e confirme cada condição directamente junto do IMETRO antes de efectuar uma inscrição oficial.</p>
    </div>
    <h2>Informação para candidatos</h2>
    <p class="section-intro">Consulte os canais oficiais para confirmar os passos e documentos necessários para a sua candidatura.</p>
    <div class="photo-grid photo-grid-two admission-photos">
      <figure class="photo-feature">
        <picture>
          <source srcset="/assets/images/fotografias/admissoes-atendimento-candidatos.webp" type="image/webp">
          <img src="/imagens/admissoes/admissoes-atendimento-candidatos.jpg" alt="Atendimento a candidatos do IMETRO." width="1920" height="1080" loading="lazy" decoding="async">
        </picture>
        <figcaption>Atendimento a candidatos</figcaption>
      </figure>
      <figure class="photo-feature photo-feature-document">
        <picture>
          <source srcset="/assets/images/fotografias/admissoes-sessao-informativa.webp" type="image/webp">
          <img src="/imagens/admissoes/admissoes-sessao-informativa.jpg" alt="Página de material informativo em formato textual." width="1474" height="2048" loading="lazy" decoding="async">
        </picture>
        <figcaption>Material informativo para consulta</figcaption>
      </figure>
    </div>
    <h2 id="documentos">Documentos e inscrição</h2>
    <div class="resource-list">
      <a class="resource-card" href="/public/precandidatura.php">
      <i class="fa-solid fa-file-pen" aria-hidden="true"></i><span><strong>Formulário de candidatura</strong><small>A simulação está disponível neste portal. Utilize dados fictícios.</small></span>
      </a>
      <a class="resource-card" href="http://www.imetroangola.com/Editaldoexame.pdf" target="_blank" rel="noopener noreferrer">
        <i class="fa-regular fa-file-lines" aria-hidden="true"></i><span><strong>Edital do exame de acesso</strong><small>Ligação oficial; confirme no documento o ano lectivo e a validade.</small></span>
      </a>
      <a class="resource-card" href="http://www.imetroangola.com/manualdoexame.pdf" target="_blank" rel="noopener noreferrer">
        <i class="fa-regular fa-file-pdf" aria-hidden="true"></i><span><strong>Manual do exame</strong><small>Material ligado a partir do site institucional.</small></span>
      </a>
    </div>
    <h2>Candidatura aos exames de acesso</h2>
    <p>Preencha o formulário, escolha uma licenciatura e reveja a informação antes de concluir. Esta simulação não submete uma candidatura oficial ao IMETRO.</p>
    <a class="button button-primary" href="/public/precandidatura.php">Iniciar candidatura</a>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
