<?php
require_once __DIR__.'/../config/bootstrap.php';
if(is_admin()){header('Location: /admin/index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
 try{$statement=db()->prepare("SELECT * FROM administrators WHERE email=:email");$statement->execute(['email'=>$email]);$admin=$statement->fetch();
 if($admin && password_verify($password,$admin['password'])){session_regenerate_id(true);$_SESSION['administrator']=$admin;header('Location: /admin/index.php');exit;}else{$error='Credenciais inválidas.';}
 }catch(PDOException $exception){$error='Base de dados indisponível.';}
}
?>
<!doctype html><html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#082F55"><title>Login administrativo</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<main class="login-page"><section class="login-box"><div class="login-brand"><img src="/assets/images/identidade/logo-imetro-original.png" alt="" width="283" height="235"><span>IMETRO</span></div><h1>Área administrativa</h1>
<?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?><div style="margin-bottom:1rem"><label for="email">Email</label><input id="email" name="email" type="email" required></div><div style="margin-bottom:1rem"><label for="password">Palavra-passe</label><input id="password" name="password" type="password" required></div><button class="button button-primary" type="submit">Entrar</button></form>
<p style="font-size:.78rem;color:#5d6472">Área reservada a administradores autorizados.</p></section></main>
</body></html>
