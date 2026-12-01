<?php
if (!isset($pageTitle)) $pageTitle = 'Portal de Admissões';
?>
<!doctype html>
<html lang="pt-AO">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#082F55">
  <title><?= e($pageTitle) ?> | Portal de Admissões IMETRO</title>
  <meta name="description" content="Informação sobre licenciaturas e admissão no IMETRO. A inscrição oficial é feita no SISA.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&amp;family=Poppins:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#conteudo">Saltar para o conteúdo</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="/public/index.php" aria-label="Portal de Admissões do Instituto Superior Politécnico Metropolitano de Angola">
      <img class="brand-logo" src="/assets/images/identidade/logo-imetro-original.png" alt="" width="283" height="235">
      <span class="brand-copy">
        <span class="brand-name">Instituto Superior Politécnico</span>
        <span class="brand-sub">Metropolitano de Angola · Admissões</span>
        <span class="brand-mobile">IMETRO · Admissões</span>
      </span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Abrir menu">
      <span></span><span></span><span></span>
    </button>
    <nav class="main-nav" id="main-navigation" aria-label="Navegação principal">
      <a href="/public/index.php">Início</a>
      <a href="/public/cursos.php">Licenciaturas</a>
      <a href="/public/admissao.php">Admissão</a>
      <a href="/public/admissao.php#documentos">Editais e documentos</a>
      <a href="/public/index.php#perguntas">Perguntas frequentes</a>
      <a href="/public/contactos.php">Contactos</a>
      <a href="/public/precandidatura.php">Pré-candidatura</a>
      <a class="button button-primary" href="<?= e(portal_url('sisa')) ?>" target="_blank" rel="noopener noreferrer">Inscrição online</a>
    </nav>
  </div>
</header>
