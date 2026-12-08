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
    <div class="notice"><p>Os comunicados apresentados nesta página são geridos no backoffice do protótipo. Confirme datas, requisitos e editais nos canais institucionais antes de tomar decisões.</p><p><a href="<?= e(portal_url('institutional')) ?>" target="_blank" rel="noopener noreferrer">Consultar o site institucional</a> · <a href="<?= e(portal_url('sisa')) ?>" target="_blank" rel="noopener noreferrer">Abrir o SISA</a></p></div>
    <h2>Destaques institucionais</h2>
    <p class="section-intro">Fotografias de eventos e iniciativas académicas do IMETRO.</p>
    <div class="photo-grid photo-grid-two">
      <figure class="photo-feature">
        <picture>
          <source srcset="/assets/images/fotografias/evento-conferencia.webp" type="image/webp">
          <img src="/imagens/eventos/evento-conferencia.jpg" alt="Conferência realizada no IMETRO." width="2048" height="1365" loading="lazy" decoding="async">
        </picture>
        <figcaption>Conferência no IMETRO</figcaption>
      </figure>
      <figure class="photo-feature">
        <picture>
          <source srcset="/assets/images/fotografias/noticia-projeto-institucional.webp" type="image/webp">
          <img src="/imagens/noticias/noticia-projeto-institucional.jpg" alt="Projecto institucional do IMETRO." width="2048" height="2048" loading="lazy" decoding="async">
        </picture>
        <figcaption>Projecto institucional</figcaption>
      </figure>
    </div>
    <h2>Publicações do portal</h2>
    <div class="news-grid">
      <?php foreach($news as $item): ?>
        <article class="news-card">
          <?php if(!empty($item['image'])): ?><img src="<?=e($item['image'])?>" alt="" style="width:100%;aspect-ratio:16/9;object-fit:cover"><?php endif; ?>
          <time datetime="<?=e($item['publication_date'])?>"><?=e(date('d/m/Y',strtotime($item['publication_date'])) )?></time><h2><?=e($item['title'])?></h2><p><?=e($item['summary'])?></p>
        </article>
      <?php endforeach; ?>
      <?php if(!$news): ?><p>Não existem publicações activas no portal neste momento. Consulte as ligações institucionais acima para informações oficiais.</p><?php endif; ?>
    </div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
