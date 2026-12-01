<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle = 'Cursos';
$search = trim((string) ($_GET['q'] ?? ''));
$department = (string) ($_GET['department'] ?? '');
$catalog = require __DIR__ . '/../config/catalog.php';
$departments = [
  'technology' => 'Departamento de Ciências Tecnológicas e Engenharia',
  'economics' => 'Departamento de Ciências Económicas e Gestão',
  'social' => 'Área de Ciências Sociais',
];
$courses = array_values(array_filter($catalog, static function (array $course) use ($search, $department): bool {
  $matchesSearch = $search === '' || mb_stripos($course['name'], $search) !== false;
  $matchesDepartment = $department === '' || $course['group'] === $department;
  return $matchesSearch && $matchesDepartment;
}));
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Licenciaturas do IMETRO</h1></div></header>
  <section class="section"><div class="container">
    <form id="course-filter" class="catalog-toolbar" method="get">
      <div><label for="q">Pesquisar licenciatura</label><input id="q" name="q" value="<?= e($search) ?>" placeholder="Nome do curso"></div>
      <div><label for="department">Área de formação</label><select id="department" name="department" data-filter>
        <option value="">Todas as áreas</option>
        <?php foreach ($departments as $key => $name): ?><option value="<?= e($key) ?>" <?= $department === $key ? 'selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
      </select></div>
    </form>
    <h2>Catálogo de licenciaturas</h2>
    <p class="section-intro">As durações, regimes e requisitos não são indicados quando não estão confirmados por uma fonte institucional actual.</p>
    <div class="course-grid">
      <?php foreach ($courses as $course): ?>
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
      <?php if (!$courses): ?><p>Nenhuma licenciatura corresponde aos filtros utilizados. Altere a pesquisa e tente novamente.</p><?php endif; ?>
    </div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
