<?php
require_once __DIR__.'/../config/bootstrap.php';require_admin();
$message='';$editing=null;$errors=[];
try{
 if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  if(isset($_POST['delete'])){
   $id=(int)$_POST['delete'];
   $exists=db()->prepare("SELECT id FROM courses WHERE id=:id");$exists->execute(['id'=>$id]);
   if($exists->fetch()){db()->prepare("DELETE FROM courses WHERE id=:id")->execute(['id'=>$id]);audit_log('delete','course',$id);$message='Curso removido.';}
   else{$errors[]='Curso não encontrado.';}
  }
  else{
   $payload=['department'=>(int)($_POST['department']??0),'name'=>trim((string)($_POST['name']??''),' '),'description'=>trim((string)($_POST['description']??''),' '),'duration'=>trim((string)($_POST['duration']??''),' '),'schedule'=>trim((string)($_POST['schedule']??''),' '),'requirements'=>trim((string)($_POST['requirements']??''),' '),'status'=>(($_POST['status']??'active')==='inactive'?'inactive':'active')];
   if(!valid_text($payload['name'],3,160)){$errors[]='O nome do curso deve ter entre 3 e 160 caracteres.';}
   if(!valid_text($payload['description'],10,5000)){$errors[]='A descrição deve ter entre 10 e 5000 caracteres.';}
   if(!valid_text($payload['duration'],2,80)){$errors[]='A duração deve ter entre 2 e 80 caracteres.';}
   if(!valid_text($payload['schedule'],2,120)){$errors[]='O regime deve ter entre 2 e 120 caracteres.';}
   if(mb_strlen($payload['requirements'])>5000){$errors[]='Os requisitos têm mais de 5000 caracteres.';}
   if(!in_array($payload['status'],['active','inactive'],true)){$errors[]='Estado do curso inválido.';}
   $department=db()->prepare("SELECT id FROM departments WHERE id=:id");$department->execute(['id'=>$payload['department']]);
   if(!$department->fetch()){$errors[]='Departamento inválido.';}
   if(!$errors){
    if(isset($_POST['id'])&&(int)$_POST['id']>0){
     $payload['id']=(int)$_POST['id'];
     $exists=db()->prepare("SELECT id FROM courses WHERE id=:id");$exists->execute(['id'=>$payload['id']]);
     if(!$exists->fetch()){$errors[]='Curso não encontrado.';}
     else{$s=db()->prepare("UPDATE courses SET department_id=:department,name=:name,description=:description,duration=:duration,schedule=:schedule,admission_requirements=:requirements,status=:status WHERE id=:id");$s->execute($payload);audit_log('update','course',$payload['id']);$message='Curso actualizado.';}
    }else{$s=db()->prepare("INSERT INTO courses(department_id,name,description,duration,schedule,admission_requirements,status) VALUES(:department,:name,:description,:duration,:schedule,:requirements,:status)");$s->execute($payload);audit_log('create','course',(int)db()->lastInsertId());$message='Curso criado.';}
   }
  }
 }
 if(isset($_GET['edit'])){$s=db()->prepare("SELECT * FROM courses WHERE id=:id");$s->execute(['id'=>(int)$_GET['edit']]);$editing=$s->fetch();}
 $departments=db()->query("SELECT * FROM departments ORDER BY name")->fetchAll();
 $courses=db()->query("SELECT c.*,d.name department FROM courses c JOIN departments d ON d.id=c.department_id ORDER BY c.name")->fetchAll();
}catch(PDOException $exception){$departments=[];$courses=[];$dbError='Não foi possível aceder à base de dados.';}
?>
<!doctype html><html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gestão de cursos</title><link rel="stylesheet" href="/assets/css/style.css"></head><body><div class="admin-layout"><?php require_once __DIR__.'/includes/sidebar.php';?><main class="admin-main">
<h1 style="color:#163a78;font-family:Georgia,serif">Gestão de cursos</h1>
<?php if(!empty($message)):?><div class="alert alert-success"><?=e($message)?></div><?php endif;if(!empty($dbError)):?><div class="alert alert-error"><?=e($dbError)?></div><?php endif;?>
<?php if($errors):?><div class="alert alert-error"><ul><?php foreach($errors as$error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?>
<form class="form-panel" method="post" style="margin-bottom:2rem"><?=csrf_field()?><?php if($editing):?><input type="hidden" name="id" value="<?=(int)$editing['id']?>"><?php endif;?>
<div class="form-grid"><div><label for="name">Nome</label><input id="name" name="name" required value="<?=e($editing['name']??'')?>"></div><div><label for="department">Departamento</label><select id="department" name="department"><?php foreach($departments as$d):?><option value="<?=(int)$d['id']?>" <?=($editing&&$editing['department_id']===$d['id'])?'selected':''?>><?=e($d['name'])?></option><?php endforeach;?></select></div><div class="full"><label for="description">Descrição</label><textarea id="description" name="description"><?=e($editing['description']??'')?></textarea></div><div><label for="duration">Duração</label><input id="duration" name="duration" value="<?=e($editing['duration']??'')?>"></div><div><label for="schedule">Regime</label><input id="schedule" name="schedule" value="<?=e($editing['schedule']??'')?>"></div><div class="full"><label for="requirements">Requisitos de admissão</label><textarea id="requirements" name="requirements"><?=e($editing['admission_requirements']??'')?></textarea></div><div><label for="status">Estado</label><select id="status" name="status"><option value="active" <?=$editing&&$editing['status']==='inactive'?'':'selected'?>>Publicado</option><option value="inactive" <?=$editing&&$editing['status']==='inactive'?'selected':''?>>Não publicado</option></select></div></div><button class="button button-primary" type="submit" style="margin-top:1rem"><?=$editing?'Guardar alterações':'Adicionar curso'?></button></form>
<div class="table-wrap"><table><thead><tr><th>Curso</th><th>Departamento</th><th>Estado</th><th>Ações</th></tr></thead><tbody><?php foreach($courses as$c):?><tr><td><?=e($c['name'])?></td><td><?=e($c['department'])?></td><td><?=e($c['status'])?></td><td><a href="?edit=<?=(int)$c['id']?>">Editar</a><form method="post" style="display:inline"><?=csrf_field()?> <button type="submit" name="delete" value="<?=(int)$c['id']?>" data-confirm="Remover este curso?" style="border:0;background:none;color:#9e2f35;cursor:pointer">Remover</button></form></td></tr><?php endforeach;?></tbody></table></div>
</main></div><script src="/assets/js/app.js"></script></body></html>
