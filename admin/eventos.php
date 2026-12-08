<?php
require_once __DIR__.'/../config/bootstrap.php';require_admin();
$message='';$editing=null;$errors=[];
try{
 if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  if(isset($_POST['delete'])){
   $id=(int)$_POST['delete'];
   $exists=db()->prepare("SELECT id FROM events WHERE id=:id");$exists->execute(['id'=>$id]);
   if($exists->fetch()){db()->prepare("DELETE FROM events WHERE id=:id")->execute(['id'=>$id]);audit_log('delete','event',$id);$message='Evento removido.';}
   else{$errors[]='Evento não encontrado.';}
  }else{
   $payload=[
    'title'=>trim((string)($_POST['title']??'')),
    'description'=>trim((string)($_POST['description']??'')),
    'date'=>trim((string)($_POST['event_date']??'')),
    'location'=>trim((string)($_POST['location']??'')),
    'status'=>$_POST['status']??''
   ];
   if(!valid_text($payload['title'],3,180)){$errors[]='O título deve ter entre 3 e 180 caracteres.';}
   if(!valid_text($payload['description'],10,5000)){$errors[]='A descrição deve ter entre 10 e 5000 caracteres.';}
   if(!valid_text($payload['location'],2,180)){$errors[]='A localização deve ter entre 2 e 180 caracteres.';}
   $dateTime=DateTimeImmutable::createFromFormat('!Y-m-d',$payload['date']);
   if(!$dateTime||$dateTime->format('Y-m-d')!==$payload['date']){$errors[]='Data do evento inválida.';}
   if(!in_array($payload['status'],['active','inactive'],true)){$errors[]='Estado do evento inválido.';}
   if(!$errors){
    if(isset($_POST['id'])&&(int)$_POST['id']>0){
     $payload['id']=(int)$_POST['id'];
     $exists=db()->prepare("SELECT id FROM events WHERE id=:id");$exists->execute(['id'=>$payload['id']]);
     if(!$exists->fetch()){$errors[]='Evento não encontrado.';}
     else{db()->prepare("UPDATE events SET title=:title,description=:description,event_date=:date,location=:location,status=:status WHERE id=:id")->execute($payload);audit_log('update','event',$payload['id']);$message='Evento actualizado.';}
    }else{
     db()->prepare("INSERT INTO events(title,description,event_date,location,status) VALUES(:title,:description,:date,:location,:status)")->execute($payload);
     audit_log('create','event',(int)db()->lastInsertId());
     $message='Evento criado.';
    }
   }
  }
 }
 if(isset($_GET['edit'])){
  $statement=db()->prepare("SELECT * FROM events WHERE id=:id");$statement->execute(['id'=>(int)$_GET['edit']]);$editing=$statement->fetch();
  if(!$editing){$errors[]='Evento não encontrado.';}
 }
 $events=db()->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();
}catch(PDOException $exception){$events=[];$dbError='Não foi possível aceder aos eventos.';}
?>
<!doctype html><html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gestão de eventos</title><link rel="stylesheet" href="/assets/css/style.css"></head><body><div class="admin-layout"><?php require_once __DIR__.'/includes/sidebar.php';?><main class="admin-main">
<h1 style="color:#163a78;font-family:Georgia,serif">Gestão de eventos</h1>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<?php if(!empty($dbError)):?><div class="alert alert-error"><?=e($dbError)?></div><?php endif;?>
<?php if($errors):?><div class="alert alert-error"><ul><?php foreach($errors as$error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?>
<form class="form-panel" method="post" style="margin-bottom:2rem"><?=csrf_field()?><?php if($editing):?><input type="hidden" name="id" value="<?=(int)$editing['id']?>"><?php endif;?>
<div class="form-grid">
<div class="full"><label for="title">Título</label><input id="title" name="title" required value="<?=e($editing['title']??'')?>"></div>
<div class="full"><label for="description">Descrição</label><textarea id="description" name="description" required><?=e($editing['description']??'')?></textarea></div>
<div><label for="event_date">Data</label><input id="event_date" name="event_date" type="date" required value="<?=e($editing['event_date']??date('Y-m-d'))?>"></div>
<div><label for="location">Localização</label><input id="location" name="location" required value="<?=e($editing['location']??'')?>"></div>
<div><label for="status">Estado</label><select id="status" name="status"><option value="active" <?=$editing&&$editing['status']==='inactive'?'':'selected'?>>Publicado</option><option value="inactive" <?=$editing&&$editing['status']==='inactive'?'selected':''?>>Não publicado</option></select></div>
</div><button class="button button-primary" type="submit" style="margin-top:1rem"><?=$editing?'Guardar alterações':'Adicionar evento'?></button></form>
<div class="table-wrap"><table><thead><tr><th>Título</th><th>Data</th><th>Local</th><th>Estado</th><th>Ações</th></tr></thead><tbody>
<?php foreach($events as$event):?><tr><td><?=e($event['title'])?></td><td><time datetime="<?=e($event['event_date'])?>"><?=e(date('d/m/Y',strtotime($event['event_date'])))?></time></td><td><?=e($event['location'])?></td><td><?=e($event['status'])?></td><td><a href="?edit=<?=(int)$event['id']?>">Editar</a><form method="post" style="display:inline"><?=csrf_field()?> <button type="submit" name="delete" value="<?=(int)$event['id']?>" data-confirm="Remover este evento?" style="border:0;background:none;color:#9e2f35;cursor:pointer">Remover</button></form></td></tr><?php endforeach;?>
</tbody></table></div>
</main></div><script src="/assets/js/app.js"></script></body></html>
