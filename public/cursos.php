<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'Cursos';
$search = trim((string) ($_GET['q'] ?? ''));
$departmentId = (int) ($_GET['department'] ?? 0);
try {
  $departments = db()->query("SELECT * FROM departments WHERE status='active' ORDER BY name")->fetchAll();
  $sql = "SELECT c.*, d.name department FROM courses c JOIN departments d ON d.id=c.department_id WHERE c.status='active'";
  $params = [];
  if ($search !== '') { $sql .= " AND c.name LIKE :search"; $params['search'] = '%' . $search . '%'; }
  if ($departmentId > 0) { $sql .= " AND c.department_id=:department"; $params['department'] = $departmentId; }
  $sql .= " ORDER BY c.name";
  $statement = db()->prepare($sql); $statement->execute($params); $courses = $statement->fetchAll();
} catch (PDOException $exception) { $departments=[]; $courses=[]; $dbError='Configure a base de dados para consultar os cursos.'; }
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Oferta formativa</h1></div></header>
  <section class="section"><div class="container">
    <?php if (!empty($dbError)): ?><div class="alert alert-error"><?= e($dbError) ?></div><?php endif; ?>
    <form id="course-filter" class="catalog-toolbar" method="get">
      <div><label for="q">Pesquisar curso</label><input id="q" name="q" value="<?= e($search) ?>" placeholder="Ex.: Engenharia"></div>
      <div><label for="department">Departamento</label><select id="department" name="department" data-filter>
        <option value="0">Todos</option>
        <?php foreach ($departments as $department): ?><option value="<?= (int)$department['id'] ?>" <?= $departmentId === (int)$department['id'] ? 'selected' : '' ?>><?= e($department['name']) ?></option><?php endforeach; ?>
      </select></div>
    </form>
    <h2 style="margin-top:0">Cursos disponíveis</h2>
    <div class="course-grid">
      <?php foreach ($courses as $course): ?>
        <article class="course-card">
          <span class="department"><?= e($course['department']) ?></span>
          <h3><?= e($course['name']) ?></h3>
          <p><?= e($course['description']) ?></p>
          <p><b>Duração:</b> <?= e($course['duration']) ?> · <?= e($course['schedule']) ?></p>
          <a href="/public/curso.php?id=<?= (int)$course['id'] ?>">Consultar detalhes →</a>
        </article>
      <?php endforeach; ?>
      <?php if (!$courses): ?><p>Nenhum curso disponível. Verifique a configuração da base de dados ou os filtros utilizados.</p><?php endif; ?>
    </div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
