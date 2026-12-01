<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'Início';

try {
    $courses = db()->query("SELECT c.*, d.name department FROM courses c JOIN departments d ON d.id=c.department_id WHERE c.status='active' ORDER BY c.created_at DESC LIMIT 3")->fetchAll();
    $news = db()->query("SELECT * FROM news WHERE status='active' ORDER BY publication_date DESC LIMIT 3")->fetchAll();
    $events = db()->query("SELECT * FROM events WHERE status='active' ORDER BY event_date ASC LIMIT 3")->fetchAll();
} catch (PDOException $exception) {
    $dbError = 'A base de dados ainda não foi configurada. Importe database/imetro_admissions.sql.';
    $courses = [];
    $news = [];
    $events = [];
}
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <?php if (!empty($dbError)): ?><div class="container alert alert-error"><?= e($dbError) ?></div><?php endif; ?>
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <h1>Comece aqui o seu percurso académico.</h1>
        <p>Consulte a oferta formativa, conheça os requisitos e faça uma pré-candidatura demonstrativa ao IMETRO.</p>
        <div class="hero-actions">
          <a class="button button-primary" href="/public/precandidatura.php">Fazer pré-candidatura</a>
          <a class="button button-secondary" href="/public/cursos.php">Explorar cursos</a>
        </div>
        <p class="demo-note">Protótipo académico · não representa uma candidatura oficial ao IMETRO.</p>
      </div>
      <aside class="calendar-card" aria-label="Datas importantes">
        <h2>Próximas datas</h2>
        <?php foreach ($events as $event): ?>
          <div class="date-row">
            <strong><?= e(date('d', strtotime($event['event_date']))) ?></strong>
            <span><b><?= e(date('m/Y', strtotime($event['event_date']))) ?></b><br><?= e($event['title']) ?></span>
          </div>
        <?php endforeach; ?>
        <?php if (!$events): ?>
          <div class="date-row"><strong>12</strong><span><b>02/2027</b><br>Sessão de informações</span></div>
          <div class="date-row"><strong>20</strong><span><b>03/2027</b><br>Prazo demonstrativo</span></div>
        <?php endif; ?>
      </aside>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-title-row">
        <h2>Cursos em destaque</h2>
        <a class="button button-secondary" href="/public/cursos.php">Ver todos os cursos</a>
      </div>
      <div class="course-grid">
        <?php foreach ($courses as $course): ?>
          <article class="course-card">
            <span class="department"><?= e($course['department']) ?></span>
            <h3><?= e($course['name']) ?></h3>
            <p><?= e(mb_strimwidth($course['description'], 0, 110, '...')) ?></p>
            <a href="/public/curso.php?id=<?= (int) $course['id'] ?>">Ver curso →</a>
          </article>
        <?php endforeach; ?>
        <?php if (!$courses): ?>
          <?php foreach ([['Engenharias','Engenharia Informática'],['Gestão e Economia','Gestão de Empresas'],['Tecnologias','Redes e Sistemas Informáticos']] as $item): ?>
            <article class="course-card">
              <span class="department"><?= e($item[0]) ?></span>
              <h3><?= e($item[1]) ?></h3>
              <p>Informação académica demonstrativa disponível após configurar a base de dados.</p>
              <a href="/public/cursos.php">Ver curso →</a>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section" style="background:#fff">
    <div class="container">
      <div class="section-title-row"><h2>Como funciona</h2></div>
      <div class="steps">
        <article class="step"><strong>1</strong><h3>Consulte</h3><p>Leia os requisitos e escolha um curso.</p></article>
        <article class="step"><strong>2</strong><h3>Prepare</h3><p>Reúna os dados académicos necessários.</p></article>
        <article class="step"><strong>3</strong><h3>Candidate-se</h3><p>Complete a pré-candidatura em cinco etapas.</p></article>
        <article class="step"><strong>4</strong><h3>Receba referência</h3><p>Guarde o número demonstrativo gerado.</p></article>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-title-row"><h2>Últimos comunicados</h2><a href="/public/noticias.php">Todas as notícias</a></div>
      <div class="news-grid">
        <?php foreach ($news as $item): ?>
          <article class="news-card">
            <time datetime="<?= e($item['publication_date']) ?>"><?= e(date('d/m/Y', strtotime($item['publication_date']))) ?></time>
            <h3><?= e($item['title']) ?></h3>
            <p><?= e($item['summary']) ?></p>
          </article>
        <?php endforeach; ?>
        <?php if (!$news): ?>
          <article class="news-card"><time>01/12/2026</time><h3>Inscrições 2026/2027</h3><p>Calendário demonstrativo do processo de admissão.</p></article>
          <article class="news-card"><time>25/11/2026</time><h3>Novo catálogo de cursos</h3><p>Conheça a oferta formativa académica fictícia.</p></article>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section" style="background:#fff">
    <div class="container faq-list">
      <h2>Perguntas frequentes</h2>
      <details><summary>A pré-candidatura é oficial?</summary><p>Não. Este projecto académico recebe dados apenas para demonstração e não valida uma candidatura perante o IMETRO.</p></details>
      <details><summary>Preciso carregar documentos?</summary><p>Não. Nesta versão não existem pagamentos ou carregamento de documentos.</p></details>
      <details><summary>Posso candidatar-me sem conta?</summary><p>Sim. O protótipo não exige autenticação de candidatos.</p></details>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
