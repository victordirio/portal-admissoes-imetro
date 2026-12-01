<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='Processo de admissão';
try{$events=db()->query("SELECT * FROM events WHERE status='active' ORDER BY event_date ASC")->fetchAll();}
catch(PDOException $exception){$events=[];$dbError='Não foi possível carregar o calendário.';}
require_once __DIR__ . '/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Processo de admissão</h1></div></header>
  <section class="section"><div class="container">
    <h2>Requisitos gerais</h2>
    <p>Ter concluído o ensino médio, apresentar dados académicos válidos e escolher um curso disponível.</p>
    <h2>Documentação demonstrativa</h2>
    <ul><li>Identificação pessoal</li><li>Certificado do ensino médio</li><li>Dados de contacto</li><li>Comprovativo académico, quando exigido pelo curso</li></ul>
    <h2>Etapas</h2>
    <div class="steps">
      <article class="step"><strong>1</strong><h3>Verificação</h3><p>Confirme os requisitos gerais.</p></article>
      <article class="step"><strong>2</strong><h3>Escolha</h3><p>Selecione o curso pretendido.</p></article>
      <article class="step"><strong>3</strong><h3>Pré-candidatura</h3><p>Preencha os dados no portal.</p></article>
      <article class="step"><strong>4</strong><h3>Confirmação</h3><p>Guarde a referência demonstrativa.</p></article>
    </div>
    <h2 style="margin-top:3rem">Calendário demonstrativo</h2>
    <div class="table-wrap"><table><thead><tr><th>Marco</th><th>Data</th><th>Observação</th></tr></thead><tbody>
      <?php foreach($events as$event):?><tr><td><?=e($event['title'])?></td><td><time datetime="<?=e($event['event_date'])?>"><?=e(date('d/m/Y',strtotime($event['event_date'])))?></time></td><td><?=e($event['location'])?></td></tr><?php endforeach;?>
    </tbody></table></div>
  </div></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
