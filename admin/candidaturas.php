<?php
require_once __DIR__.'/../config/bootstrap.php';require_admin();
$search=trim((string)($_GET['q']??''));$courseId=(int)($_GET['course']??0);$message='';
try{
 if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf();
  $states=['Recebida','Em análise','Aprovada','Rejeitada'];
  $status=trim((string)($_POST['status']??''));
  $id=(int)($_POST['id']??0);
  if(!in_array($status,$states,true)){$dbError='Estado administrativo inválido.';}
  elseif($id<=0){$dbError='Pré-candidatura inválida.';}
  else{
   $exists=db()->prepare("SELECT id FROM applications WHERE id=:id");$exists->execute(['id'=>$id]);
   if(!$exists->fetch()){$dbError='Pré-candidatura não encontrada.';}
   else{db()->prepare("UPDATE applications SET status=:status WHERE id=:id")->execute(['status'=>$status,'id'=>$id]);$message='Estado actualizado.';}
   $application=db()->prepare("SELECT a.*,c.name course FROM applications a JOIN courses c ON c.id=a.course_id WHERE a.id=:id");
   $application->execute(['id'=>$id]);$applicationRow=$application->fetch();
   if($applicationRow){queue_notification($applicationRow['email'],'Estado da pré-candidatura '.$applicationRow['reference_code'],'O estado da sua pré-candidatura demonstrativa foi actualizado para: '.$status.'. Esta mensagem não constitui decisão oficial do IMETRO.');}
   audit_log('update_status','application',$id,['status'=>$status]);
  }
 }
 $courseOptions=db()->query("SELECT id,name FROM courses ORDER BY name")->fetchAll();
 $sql="SELECT a.*,c.name course FROM applications a JOIN courses c ON c.id=a.course_id WHERE 1";
 $params=[];
 if($search!==''){$sql.=" AND (a.full_name LIKE :search OR a.reference_code LIKE :search)";$params['search']='%'.$search.'%';}
 if($courseId>0){$sql.=" AND a.course_id=:course";$params['course']=$courseId;}
 $sql.=" ORDER BY a.created_at DESC";
 $statement=db()->prepare($sql);$statement->execute($params);$applications=$statement->fetchAll();
}catch(PDOException $exception){$courseOptions=[];$applications=[];$dbError='Não foi possível aceder às pré-candidaturas.';}
?>
<!doctype html><html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pré-candidaturas</title><link rel="stylesheet" href="/assets/css/style.css"></head><body><div class="admin-layout"><?php require_once __DIR__.'/includes/sidebar.php';?><main class="admin-main">
<h1 style="color:#163a78;font-family:Georgia,serif">Pré-candidaturas</h1><?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;if(!empty($dbError)):?><div class="alert alert-error"><?=e($dbError)?></div><?php endif;?>
<form class="catalog-toolbar" method="get"><div><label for="q">Pesquisar</label><input id="q" name="q" value="<?=e($search)?>" placeholder="Nome ou referência"></div><div><label for="course">Curso</label><select id="course" name="course"><option value="0">Todos</option><?php foreach($courseOptions as$c):?><option value="<?=(int)$c['id']?>" <?=$courseId===(int)$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select></div><div><a class="button button-secondary" href="/admin/export-candidaturas.php">Exportar CSV</a></div></form>
<div class="table-wrap"><table><thead><tr><th>Referência</th><th>Candidato</th><th>Email</th><th>Curso</th><th>Estado</th><th>Actualizar</th></tr></thead><tbody><?php foreach($applications as$a):?><tr><td><?=e($a['reference_code'])?></td><td><?=e($a['full_name'])?><br><small><?=e($a['academic_qualification'])?></small></td><td><?=e($a['email'])?><br><?=e($a['phone'])?></td><td><?=e($a['course'])?></td><td><?=e($a['status'])?></td><td><form method="post"><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$a['id']?>"><select name="status" onchange="this.form.submit()"><option <?=$a['status']==='Recebida'?'selected':''?>>Recebida</option><option <?=$a['status']==='Em análise'?'selected':''?>>Em análise</option><option <?=$a['status']==='Aprovada'?'selected':''?>>Aprovada</option><option <?=$a['status']==='Rejeitada'?'selected':''?>>Rejeitada</option></select></form></td></tr><?php endforeach;?></tbody></table></div>
</main></div></body></html>
