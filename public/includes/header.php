<?php
if (!isset($pageTitle)) $pageTitle = 'Portal de Admissões';
?>
<!doctype html>
<html lang="pt-AO">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | IMETRO</title>
  <meta name="description" content="Portal académico demonstrativo de admissões do IMETRO">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#conteudo">Saltar para o conteúdo</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="/public/index.php" aria-label="Página inicial do portal IMETRO">
      <span class="brand-mark" aria-hidden="true">I</span>
      <span>
        <span class="brand-name">IMETRO</span>
        <span class="brand-sub">Portal de Admissões</span>
      </span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Abrir menu">☰</button>
    <nav class="main-nav" id="main-navigation" aria-label="Navegação principal">
      <a href="/public/cursos.php">Cursos</a>
      <a href="/public/admissao.php">Admissão</a>
      <a href="/public/noticias.php">Notícias</a>
      <a href="/public/contactos.php">Contactos</a>
      <a class="button button-primary" href="/public/precandidatura.php">Pré-candidatura</a>
    </nav>
  </div>
</header>
