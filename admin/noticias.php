<?php
require_once __DIR__.'/../config/bootstrap.php';require_admin();
$message='';$editing=null;$errors=[];
try{
 if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  if(isset($_POST['delete'])){
   $id=(int)$_POST['delete'];$exists=db()->prepare("SELECT id,image FROM news WHERE id=:id");$exists->execute(['id'=>$id]);
   $existing=$exists->fetch();
   if($existing){db()->prepare("DELETE FROM news WHERE id=:id")->execute(['id'=>$id]);audit_log('delete','news',$id);
    if(!empty($existing['image'])&&str_starts_with((string)$existing['image'],'/public/uploads/noticias/')){
     $imagePath=__DIR__.'/..'.(string)$existing['image'];
     if(is_file($imagePath)) unlink($imagePath);
    }
    $message='Notícia removida.';}
   else{$errors[]='Notícia não encontrada.';}
  }
  else{
   $payload=['title'=>trim((string)$_POST['title'],' '),'summary'=>trim((string)$_POST['summary'],' '),'content'=>trim((string)$_POST['content'],' '),'date'=>(string)$_POST['publication_date'],'status'=>(($_POST['status']??'active')==='inactive'?'inactive':'active')];
   $payload['image'] = '';
   if (isset($_POST['id']) && (int)$_POST['id'] > 0) {
    $existingImage=db()->prepare("SELECT image FROM news WHERE id=:id");
    $existingImage->execute(['id'=>(int)$_POST['id']]);
    $payload['image']=(string)($existingImage->fetchColumn() ?: '');
   }
   if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
     $errors[]='Não foi possível carregar a imagem.';
    } elseif ((int)$_FILES['image']['size'] > 5*1024*1024) {
     $errors[]='A imagem deve ter no máximo 5 MB.';
    } else {
     $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
     $imageInfo=@getimagesize($_FILES['image']['tmp_name']);
     $mime=$imageInfo['mime']??'';
     if(!isset($allowed[$mime])){
      $errors[]='Use uma imagem JPEG, PNG ou WebP.';
     }else{
      $directory=__DIR__.'/../public/uploads/noticias';
      if(!is_dir($directory)&&!mkdir($directory,0755,true)){$errors[]='Não foi possível preparar a pasta de imagens.';}
      else{
       $filename=bin2hex(random_bytes(12)).'.'.$allowed[$mime];
       if(move_uploaded_file($_FILES['image']['tmp_name'],$directory.'/'.$filename)){
        $payload['image']='/public/uploads/noticias/'.$filename;
       }else{$errors[]='Não foi possível guardar a imagem.';}
      }
     }
    }
   }
   if(!valid_text($payload['title'],3,180)){$errors[]='O título deve ter entre 3 e 180 caracteres.';}
   if(!valid_text($payload['summary'],10,300)){$errors[]='O resumo deve ter entre 10 e 300 caracteres.';}
   if(!valid_text($payload['content'],10,10000)){$errors[]='O conteúdo deve ter entre 10 e 10000 caracteres.';}
   $dateTime=DateTimeImmutable::createFromFormat('!Y-m-d',$payload['date']);
   if(!$dateTime||$dateTime->format('Y-m-d')!==$payload['date']){$errors[]='Data de publicação inválida.';}
   if(!in_array($payload['status'],['active','inactive'],true)){$errors[]='Estado da notícia inválido.';}
   if(!$errors){
    if(isset($_POST['id'])&&(int)$_POST['id']>0){
     $payload['id']=(int)$_POST['id'];$exists=db()->prepare("SELECT id FROM news WHERE id=:id");$exists->execute(['id'=>$payload['id']]);
     if(!$exists->fetch()){$errors[]='Notícia não encontrada.';}
     else{db()->prepare("UPDATE news SET title=:title,summary=:summary,content=:content,publication_date=:date,status=:status,image=:image WHERE id=:id")->execute($payload);audit_log('update','news',$payload['id']);$message='Notícia actualizada.';}
    }else{db()->prepare("INSERT INTO news(title,summary,content,publication_date,status,image) VALUES(:title,:summary,:content,:date,:status,:image)")->execute($payload);audit_log('create','news',(int)db()->lastInsertId());$message='Notícia criada.';}
   }
  }
 }
 if(isset($_GET['edit'])){$s=db()->prepare("SELECT * FROM news WHERE id=:id");$s->execute(['id'=>(int)$_GET['edit']]);$editing=$s->fetch();}
 $news=db()->query("SELECT * FROM news ORDER BY publication_date DESC")->fetchAll();
}catch(PDOException $exception){$news=[];$dbError='Não foi possível aceder às notícias.';}
?>
<!doctype html><html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gestão de notícias</title><link rel="stylesheet" href="/assets/css/style.css"></head><body><div class="admin-layout"><?php require_once __DIR__.'/includes/sidebar.php';?><main class="admin-main">
<h1 style="color:#163a78;font-family:Georgia,serif">Notícias e eventos</h1>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;if(!empty($dbError)):?><div class="alert alert-error"><?=e($dbError)?></div><?php endif;?>
<?php if($errors):?><div class="alert alert-error"><ul><?php foreach($errors as$error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?>
<form class="form-panel" method="post" enctype="multipart/form-data" style="margin-bottom:2rem"><?=csrf_field()?><?php if($editing):?><input type="hidden" name="id" value="<?=(int)$editing['id']?>"><?php endif;?>
<div class="form-grid"><div class="full"><label for="title">Título</label><input id="title" name="title" required value="<?=e($editing['title']??'')?>"></div><div class="full"><label for="summary">Resumo</label><textarea id="summary" name="summary" required><?=e($editing['summary']??'')?></textarea></div><div class="full"><label for="content">Conteúdo</label><textarea id="content" name="content" required><?=e($editing['content']??'')?></textarea></div><div><label for="image">Imagem (JPEG, PNG ou WebP, máximo 5 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"></div><div><label for="publication_date">Data</label><input id="publication_date" name="publication_date" type="date" value="<?=e($editing['publication_date']??date('Y-m-d'))?>"></div><div><label for="status">Estado</label><select id="status" name="status"><option value="active" <?=$editing&&$editing['status']==='inactive'?'':'selected'?>>Publicada</option><option value="inactive" <?=$editing&&$editing['status']==='inactive'?'selected':''?>>Não publicada</option></select></div></div><button class="button button-primary" type="submit" style="margin-top:1rem"><?=$editing?'Guardar alterações':'Adicionar notícia'?></button></form>
<div class="table-wrap"><table><thead><tr><th>Título</th><th>Data</th><th>Estado</th><th>Ações</th></tr></thead><tbody><?php foreach($news as$n):?><tr><td><?=e($n['title'])?></td><td><?=e(date('d/m/Y',strtotime($n['publication_date'])))?></td><td><?=e($n['status'])?></td><td><a href="?edit=<?=(int)$n['id']?>">Editar</a><form method="post" style="display:inline"><?=csrf_field()?> <button type="submit" name="delete" value="<?=(int)$n['id']?>" data-confirm="Remover esta notícia?" style="border:0;background:none;color:#9e2f35;cursor:pointer">Remover</button></form></td></tr><?php endforeach;?></tbody></table></div>
</main></div><script src="/assets/js/app.js"></script></body></html>
