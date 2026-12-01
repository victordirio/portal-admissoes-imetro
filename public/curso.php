<?php
require_once __DIR__ . '/../config/bootstrap.php';
$rawId = $_GET['id'] ?? '';
$id = ctype_digit((string) $rawId) ? (int) $rawId : 0;
$course = false;
try {
  $statement = db()->prepare("SELECT c.*, d.name department FROM courses c JOIN departments d ON d.id=c.department_id WHERE c.id=:id AND c.status='active'");
  $statement->execute(['id'=>$id]); $course=$statement->fetch();
} catch (PDOException $exception) { $course=false; }
if ($rawId === '' || !ctype_digit((string) $rawId) || !$course) {
  http_response_code(404);
}
$pageTitle = $course ? $course['name'] : 'Curso';
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1><?= $course ? e($course['name']) : 'Curso não encontrado' ?></h1></div></header>
  <section class="section"><div class="container">
    <?php if ($course): ?>
      <p class="department"><?= e($course['department']) ?></p>
      <div style="max-width:760px">
        <p><?= e($course['description']) ?></p>
        <h2>Duração e regime</h2>
        <p><?= e($course['duration']) ?> · <?= e($course['schedule']) ?></p>
        <h2>Informação de admissão</h2>
        <p><?= e($course['admission_requirements']) ?></p>
        <a class="button button-primary" href="/public/precandidatura.php?course=<?= (int)$course['id'] ?>">Pré-candidatar-me</a>
      </div>
    <?php else: ?>
      <div class="alert alert-error">Não foi possível encontrar este curso. Verifique a ligação à base de dados.</div>
      <a class="button button-secondary" href="/public/cursos.php">Voltar aos cursos</a>
    <?php endif; ?>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
