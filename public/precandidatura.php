<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='Candidatura';
$errors=[];$reference='';
$data=['full_name'=>'','email'=>'','phone'=>'','academic_qualification'=>'','course_id'=>''];

$catalog=require __DIR__.'/../config/catalog.php';
$catalogNames=array_column($catalog,'name');
try {
  $placeholders=implode(',',array_fill(0,count($catalogNames),'?'));
  $statement=db()->prepare("SELECT id,name FROM courses WHERE status='active' AND name IN ($placeholders) ORDER BY name");
  $statement->execute($catalogNames);
  $courses=$statement->fetchAll();
} catch(PDOException $exception) {
  $courses=[];$dbError='Configure a base de dados antes de enviar a candidatura.';
}
if(isset($_GET['course']) && ctype_digit((string)$_GET['course'])) $data['course_id']=(int)$_GET['course'];

if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  foreach($data as $key=>$value) $data[$key]=trim((string)($_POST[$key]??''));
  $data['course_id']=(int)$data['course_id'];
  if(mb_strlen($data['full_name'])<3) $errors[]='Informe o nome completo.';
  if(!filter_var($data['email'],FILTER_VALIDATE_EMAIL)) $errors[]='Informe um email válido.';
  if(mb_strlen($data['phone'])<7) $errors[]='Informe um telefone válido.';
  if(mb_strlen($data['academic_qualification'])<3) $errors[]='Informe a formação académica.';
  if($data['course_id']<=0) $errors[]='Selecione um curso.';
  if(!isset($_POST['confirm_demo'])) $errors[]='Confirme que está a usar dados fictícios e que compreende o carácter não oficial deste formulário.';
  if(!$errors){
    try{
      $check=db()->prepare("SELECT id FROM courses WHERE id=:id AND status='active'");
      $check->execute(['id'=>$data['course_id']]);
      if(!$check->fetch()) $errors[]='O curso selecionado não está disponível.';
    }catch(PDOException $exception){ $errors[]='Não foi possível ligar à base de dados.'; }
  }
  if(!$errors){
    $reference='IMETRO-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
    try{
      $statement=db()->prepare("INSERT INTO applications(reference_code,full_name,email,phone,academic_qualification,course_id,status,privacy_consent_at,privacy_consent_ip) VALUES(:reference,:full_name,:email,:phone,:qualification,:course,'Recebida',NOW(),:ip)");
      $statement->execute(['reference'=>$reference,'full_name'=>$data['full_name'],'email'=>$data['email'],'phone'=>$data['phone'],'qualification'=>$data['academic_qualification'],'course'=>$data['course_id'],'ip'=>client_ip()]);
      queue_notification($data['email'],'Simulação de candidatura '.$reference,'O formulário de candidatura foi preenchido. Referência: '.$reference.'. Esta simulação não constitui uma candidatura oficial ao IMETRO.');
      $_SESSION['last_application']=$reference;
    }catch(PDOException $exception){ $errors[]='Não foi possível registar a candidatura. Verifique a base de dados.'; }
  }
}
require_once __DIR__.'/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Candidatura aos exames de acesso</h1></div></header>
  <section class="section"><div class="container">
    <p class="section-intro">Preencha os seus dados e escolha a licenciatura pretendida para avançar pelas etapas da candidatura.</p>
    <div class="notice application-notice"><strong>Informação importante</strong><p>Este formulário é uma simulação para apresentação: não submete uma candidatura oficial ao IMETRO, não reserva vaga nem confirma inscrição ou pagamento. Utilize apenas dados fictícios. Confirme datas, taxas e requisitos directamente com a instituição.</p></div>
    <?php if(!empty($dbError)): ?><div class="alert alert-error"><?=e($dbError)?></div><?php endif; ?>
    <?php if($reference): ?>
      <div class="form-panel">
        <div class="alert alert-success"><b>Formulário concluído.</b><br>Referência: <strong><?=e($reference)?></strong></div>
        <p>Este registo não foi submetido ao IMETRO e não corresponde a uma inscrição oficial.</p>
        <a class="button button-primary" href="/public/index.php">Voltar ao início</a>
      </div>
    <?php else: ?>
      <?php if($errors): ?><div class="alert alert-error"><b>Corrija os seguintes campos:</b><ul><?php foreach($errors as $error): ?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif; ?>
      <ol class="stepper" aria-label="Etapas da candidatura">
        <li class="active" aria-current="step" data-step-label="1">1. Identificação</li><li data-step-label="2">2. Contactos</li><li data-step-label="3">3. Formação</li><li data-step-label="4">4. Curso</li><li data-step-label="5">5. Revisão</li>
      </ol>
      <div class="application-layout">
      <form class="form-panel" method="post" id="application-form">
        <?=csrf_field()?>
        <fieldset data-step="1"><legend><h2 tabindex="-1">Identificação do candidato</h2></legend><div class="form-grid"><div class="full"><label for="full_name">Nome completo</label><input id="full_name" name="full_name" autocomplete="name" required value="<?=e($data['full_name'])?>"></div></div></fieldset>
        <fieldset data-step="2" hidden><legend><h2 tabindex="-1">Contactos</h2></legend><div class="form-grid"><div><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required value="<?=e($data['email'])?>"></div><div><label for="phone">Telefone</label><input id="phone" name="phone" type="tel" autocomplete="tel" required value="<?=e($data['phone'])?>"></div></div></fieldset>
        <fieldset data-step="3" hidden><legend><h2 tabindex="-1">Formação académica</h2></legend><label for="academic_qualification">Qualificação académica</label><input id="academic_qualification" name="academic_qualification" autocomplete="off" required value="<?=e($data['academic_qualification'])?>"><p class="field-help">Indique a formação concluída que pretende registar nesta demonstração.</p></fieldset>
        <fieldset data-step="4" hidden><legend><h2 tabindex="-1">Licenciatura pretendida</h2></legend><label for="course_id">Curso</label><select id="course_id" name="course_id" required><option value="">Selecione uma licenciatura</option><?php foreach($courses as $course):?><option value="<?=(int)$course['id']?>" <?=$data['course_id']===(int)$course['id']?'selected':''?>><?=e($course['name'])?></option><?php endforeach;?></select><?php if(!$courses):?><p>Não existem licenciaturas activas disponíveis no catálogo desta instalação.</p><?php endif;?></fieldset>
        <fieldset data-step="5" hidden><legend><h2 tabindex="-1">Revisão e confirmação</h2></legend><p>Confira os dados antes de concluir.</p><div id="review"></div><label class="demo-consent"><input type="checkbox" id="confirm-demo" name="confirm_demo" required> Confirmo que estou a usar dados fictícios e compreendo que este formulário não submete uma candidatura oficial. Consulte a <a href="/public/privacidade.php" target="_blank" rel="noopener noreferrer">política de privacidade</a>.</label></fieldset>
        <div class="application-actions"><button class="button button-secondary" type="button" id="prev-step" hidden>Anterior</button><button class="button button-primary" type="button" id="next-step">Seguinte</button><button class="button button-primary" type="submit" id="submit-form" hidden>Concluir candidatura</button></div>
      </form>
      <aside class="application-aside">
        <h2>O que vai precisar</h2>
        <ul><li>Nome completo</li><li>Um email e telefone de contacto</li><li>A sua formação académica</li><li>A licenciatura pretendida</li></ul>
        <p>Não introduza dados reais, documentos de identificação ou informação sensível.</p>
        <a href="/public/cursos.php">Explorar as licenciaturas</a>
      </aside>
      </div>
    <?php endif;?>
  </div></section>
</main>
<script>
(function(){
 const form=document.querySelector('#application-form'); if(!form)return;
 let current=1;
 const steps=[...form.querySelectorAll('[data-step]')], labels=[...document.querySelectorAll('[data-step-label]')];
 const prev=document.querySelector('#prev-step'),next=document.querySelector('#next-step'),submit=document.querySelector('#submit-form'),review=document.querySelector('#review');
 function show(n){
  steps.forEach(s=>s.hidden=Number(s.dataset.step)!==n);
  labels.forEach(l=>{
   const active=Number(l.dataset.stepLabel)===n;
   l.classList.toggle('active',Number(l.dataset.stepLabel)<=n);
   if(active)l.setAttribute('aria-current','step');else l.removeAttribute('aria-current');
  });
  prev.hidden=n===1;next.hidden=n===5;submit.hidden=n!==5;
  if(n===5){
   const course=form.querySelector('#course_id').selectedOptions[0]?.textContent||'';
   review.replaceChildren();
   [['Nome',form.full_name.value],['Email',form.email.value],['Telefone',form.phone.value],['Formação',form.academic_qualification.value],['Curso',course]].forEach(function(entry){
    const p=document.createElement('p');
    const label=document.createElement('b');
    label.textContent=entry[0]+': ';
    p.append(label,document.createTextNode(entry[1]));
    review.append(p);
   });
  }
 }
 next.addEventListener('click',()=>{const fields=steps[current-1].querySelectorAll('input,select');for(const f of fields){if(!f.reportValidity())return;}current++;show(current);steps[current-1].querySelector('h2').focus({preventScroll:true});});
 prev.addEventListener('click',()=>{current--;show(current);steps[current-1].querySelector('h2').focus({preventScroll:true});});
 show(1);
})();
</script>
<?php require_once __DIR__.'/includes/footer.php'; ?>
