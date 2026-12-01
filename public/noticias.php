<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='Notícias';
try { $news=db()->query("SELECT * FROM news WHERE status='active' ORDER BY publication_date DESC")->fetchAll(); }
catch(PDOException $exception){ $news=[]; $dbError='Configure a base de dados para consultar as notícias.'; }
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Notícias e comunicados</h1></div></header>
  <section class="section"><div class="container">
    <?php if(!empty($dbError)): ?><div class="alert alert-error"><?=e($dbError)?></div><?php endif; ?>
    <h2>Comunicados publicados</h2>
    <div class="news-grid">
      <?php foreach($news as $item): ?>
        <article class="news-card"><time datetime="<?=e($item['publication_date'])?>"><?=e(date('d/m/Y',strtotime($item['publication_date'])) )?></time><h2 style="font-size:1.25rem"><?=e($item['title'])?></h2><p><?=e($item['summary'])?></p></article>
      <?php endforeach; ?>
      <?php if(!$news): ?><article class="news-card"><time datetime="2026-12-01">01/12/2026</time><h2 style="font-size:1.25rem">Inscrições para 2026/2027</h2><p>Consulte as informações gerais do processo demonstrativo.</p></article><?php endif; ?>
    </div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
