<?php
require_once __DIR__.'/../config/bootstrap.php';require_admin();
try{
$stats=[
'applications'=>(int)db()->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
'courses'=>(int)db()->query("SELECT COUNT(*) FROM courses WHERE status='active'")->fetchColumn(),
'analysis'=>(int)db()->query("SELECT COUNT(*) FROM applications WHERE status='Em análise'")->fetchColumn(),
'approved'=>(int)db()->query("SELECT COUNT(*) FROM applications WHERE status='Aprovada'")->fetchColumn()
];
$latest=db()->query("SELECT a.*,c.name course FROM applications a JOIN courses c ON c.id=a.course_id ORDER BY a.created_at DESC LIMIT 5")->fetchAll();
$dbError='';
}catch(PDOException $exception){$stats=['applications'=>0,'courses'=>0,'analysis'=>0,'approved'=>0];$latest=[];$dbError='Configure a base de dados para consultar os indicadores.';}
?>
<!doctype html><html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard administrativo</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="admin-layout"><?php require_once __DIR__.'/includes/sidebar.php';?><main class="admin-main">
<h1 style="color:#163a78;font-family:Georgia,serif">Dashboard</h1>
<?php if($dbError):?><div class="alert alert-error"><?=e($dbError)?></div><?php endif;?>
<div class="stats-grid"><div class="stat"><strong><?= $stats['applications']?></strong><span>Pré-candidaturas</span></div><div class="stat"><strong><?= $stats['courses']?></strong><span>Cursos publicados</span></div><div class="stat"><strong><?= $stats['analysis']?></strong><span>Em análise</span></div><div class="stat"><strong><?= $stats['approved']?></strong><span>Aprovadas</span></div></div>
<h2>Últimas submissões</h2><div class="table-wrap"><table><thead><tr><th>Referência</th><th>Candidato</th><th>Curso</th><th>Estado</th></tr></thead><tbody><?php foreach($latest as $item):?><tr><td><?=e($item['reference_code'])?></td><td><?=e($item['full_name'])?></td><td><?=e($item['course'])?></td><td><?=e($item['status'])?></td></tr><?php endforeach;?></tbody></table></div>
</main></div></body></html>
