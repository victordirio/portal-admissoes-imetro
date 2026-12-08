<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pageTitle='Pré-candidatura';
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
  $courses=[];$dbError='Configure a base de dados antes de enviar uma pré-candidatura.';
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
  if(!isset($_POST['confirm_demo'])) $errors[]='Confirme o carácter demonstrativo e autorize o tratamento local dos dados.';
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
      queue_notification($data['email'],'Pré-candidatura demonstrativa '.$reference,'Recebemos a sua pré-candidatura demonstrativa. Referência: '.$reference.'. Esta mensagem não constitui uma candidatura oficial ao IMETRO.');
      $_SESSION['last_application']=$reference;
    }catch(PDOException $exception){ $errors[]='Não foi possível guardar a pré-candidatura. Verifique a base de dados.'; }
  }
}
require_once __DIR__.'/includes/header.php';
?>
<main id="conteudo">
  <header class="page-hero"><div class="container"><h1>Pré-candidatura demonstrativa</h1></div></header>
  <section class="section"><div class="container">
    <div class="notice"><p>Este formulário não é oficial e não envia dados ao IMETRO nem ao SISA. Para se inscrever, utilize o <a href="<?=e(portal_url('sisa'))?>" target="_blank" rel="noopener noreferrer">SISA</a>.</p></div>
    <?php if(!empty($dbError)): ?><div class="alert alert-error"><?=e($dbError)?></div><?php endif; ?>
    <?php if($reference): ?>
      <div class="form-panel">
        <div class="alert alert-success"><b>Pré-candidatura recebida.</b><br>Referência: <strong><?=e($reference)?></strong></div>
        <p>Esta submissão é um exercício académico demonstrativo e não constitui uma candidatura oficial ao IMETRO.</p>
        <a class="button button-primary" href="/public/index.php">Voltar ao início</a>
      </div>
    <?php else: ?>
      <?php if($errors): ?><div class="alert alert-error"><b>Corrija os seguintes campos:</b><ul><?php foreach($errors as $error): ?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif; ?>
      <ol class="stepper" aria-label="Etapas da pré-candidatura">
        <li class="active" data-step-label="1">1. Dados pessoais</li><li data-step-label="2">2. Contactos</li><li data-step-label="3">3. Formação</li><li data-step-label="4">4. Curso</li><li data-step-label="5">5. Revisão</li>
      </ol>
      <form class="form-panel" method="post" id="application-form">
        <?=csrf_field()?>
        <fieldset data-step="1" style="border:0;padding:0"><legend><h2>Dados pessoais</h2></legend><div class="form-grid"><div class="full"><label for="full_name">Nome completo</label><input id="full_name" name="full_name" required value="<?=e($data['full_name'])?>"></div></div></fieldset>
        <fieldset data-step="2" style="border:0;padding:0" hidden><legend><h2>Contactos</h2></legend><div class="form-grid"><div><label for="email">Email</label><input id="email" name="email" type="email" required value="<?=e($data['email'])?>"></div><div><label for="phone">Telefone</label><input id="phone" name="phone" required value="<?=e($data['phone'])?>"></div></div></fieldset>
        <fieldset data-step="3" style="border:0;padding:0" hidden><legend><h2>Formação académica</h2></legend><label for="academic_qualification">Qualificação obtida</label><input id="academic_qualification" name="academic_qualification" required value="<?=e($data['academic_qualification'])?>"></fieldset>
        <fieldset data-step="4" style="border:0;padding:0" hidden><legend><h2>Curso pretendido</h2></legend><label for="course_id">Curso</label><select id="course_id" name="course_id" required><option value="">Selecione um curso</option><?php foreach($courses as $course):?><option value="<?=(int)$course['id']?>" <?=$data['course_id']===(int)$course['id']?'selected':''?>><?=e($course['name'])?></option><?php endforeach;?></select><?php if(!$courses):?><p>Não há licenciaturas disponíveis no formulário demonstrativo desta instalação. Consulte o SISA para a inscrição oficial.</p><?php endif;?></fieldset>
        <fieldset data-step="5" style="border:0;padding:0" hidden><legend><h2>Revisão e confirmação</h2></legend><p>Confirme que os dados estão correctos antes de enviar.</p><div id="review"></div><label><input type="checkbox" id="confirm-demo" name="confirm_demo" required style="width:auto;min-height:auto"> Confirmo que esta pré-candidatura é académica e demonstrativa e autorizo o tratamento local dos dados.</label> <a href="/public/privacidade.php" target="_blank">Consultar a política de privacidade</a></fieldset>
        <div style="display:flex;justify-content:space-between;margin-top:1.5rem"><button class="button button-secondary" type="button" id="prev-step" hidden>Anterior</button><button class="button button-primary" type="button" id="next-step">Seguinte</button><button class="button button-primary" type="submit" id="submit-form" hidden>Enviar pré-candidatura</button></div>
      </form>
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
  labels.forEach(l=>l.classList.toggle('active',Number(l.dataset.stepLabel)<=n));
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
 next.addEventListener('click',()=>{const fields=steps[current-1].querySelectorAll('input,select');for(const f of fields){if(!f.reportValidity())return;}current++;show(current)});
 prev.addEventListener('click',()=>{current--;show(current)});
 show(1);
})();
</script>
<?php require_once __DIR__.'/includes/footer.php'; ?>
