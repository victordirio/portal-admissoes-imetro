<?php
require_once __DIR__ . '/../config/bootstrap.php';
$catalog = require __DIR__ . '/../config/catalog.php';
$course = null;
$courseId = 0;
$dbError = '';
$slug = trim((string) ($_GET['slug'] ?? ''));
$rawId = (string) ($_GET['id'] ?? '');

if ($slug !== '') {
  foreach ($catalog as $item) {
    if ($item['slug'] === $slug) {
      $course = $item;
      break;
    }
  }
} elseif ($rawId !== '' && ctype_digit($rawId)) {
  try {
    $statement = db()->prepare("SELECT name FROM courses WHERE id=:id AND status='active'");
    $statement->execute(['id' => (int) $rawId]);
    $row = $statement->fetch();
    if ($row) {
      foreach ($catalog as $item) {
        if ($item['name'] === $row['name']) {
          $course = $item;
          break;
        }
      }
    }
  } catch (PDOException $exception) {
    $dbError = 'A base de dados não está disponível. Pode consultar esta licenciatura, mas não submeter uma candidatura.';
  }
}

if ($course) {
  try {
    $statement = db()->prepare("SELECT id FROM courses WHERE name=:name AND status='active' LIMIT 1");
    $statement->execute(['name' => $course['name']]);
    $courseId = (int) ($statement->fetchColumn() ?: 0);
  } catch (PDOException $exception) {
    $dbError = 'A base de dados não está disponível. Pode consultar esta licenciatura, mas não submeter uma candidatura.';
  }
}

if (!$course) {
  http_response_code(404);
}
$pageTitle = $course ? $course['name'] : 'Curso';
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1><?= $course ? e($course['name']) : 'Curso não encontrado' ?></h1></div></header>
  <section class="section"><div class="container">
    <?php if ($course): ?>
      <?php if ($dbError !== ''): ?><div class="alert alert-error"><?= e($dbError) ?></div><?php endif; ?>
      <p class="department"><?= e($course['department']) ?></p>
      <div class="course-detail">
        <p>A página institucional consultada apresenta esta licenciatura no catálogo. A descrição académica, duração, regime e requisitos devem ser confirmados junto do IMETRO.</p>
        <p>Esta página não confirma requisitos, documentos ou calendário oficial. Consulte o edital do exame e confirme as condições directamente junto do IMETRO.</p>
        <div class="hero-actions">
          <?php if ($courseId > 0): ?><a class="button button-primary" href="/public/precandidatura.php?course=<?= $courseId ?>">Candidatar-se a esta licenciatura</a><?php endif; ?>
          <a class="button button-secondary" href="/public/admissao.php">Processo de admissão</a>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-error">A licenciatura indicada não foi encontrada no catálogo institucional deste portal.</div>
      <a class="button button-secondary" href="/public/cursos.php">Voltar aos cursos</a>
    <?php endif; ?>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
