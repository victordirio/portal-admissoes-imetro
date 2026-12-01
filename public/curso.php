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
    $dbError = 'A base de dados não está disponível. Pode consultar esta licenciatura, mas não iniciar o formulário demonstrativo.';
  }
}

if ($course) {
  try {
    $statement = db()->prepare("SELECT id FROM courses WHERE name=:name AND status='active' LIMIT 1");
    $statement->execute(['name' => $course['name']]);
    $courseId = (int) ($statement->fetchColumn() ?: 0);
  } catch (PDOException $exception) {
    $dbError = 'A base de dados não está disponível. Pode consultar esta licenciatura, mas não iniciar o formulário demonstrativo.';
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
        <p>Para informações oficiais sobre inscrições, documentos e calendário, consulte o SISA e o edital publicado no site institucional.</p>
        <div class="hero-actions">
          <a class="button button-primary" href="<?= e(portal_url('sisa')) ?>" target="_blank" rel="noopener noreferrer">Inscrição oficial no SISA</a>
          <?php if ($courseId > 0): ?><a class="button button-secondary" href="/public/precandidatura.php?course=<?= $courseId ?>">Testar pré-candidatura</a><?php endif; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-error">A licenciatura indicada não foi encontrada no catálogo institucional deste portal.</div>
      <a class="button button-secondary" href="/public/cursos.php">Voltar aos cursos</a>
    <?php endif; ?>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
