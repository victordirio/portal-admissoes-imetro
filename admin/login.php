<?php
require_once __DIR__.'/../config/bootstrap.php';
if(is_admin()){header('Location: /admin/index.php');exit;}
$demoCredentials=demo_admin_credentials();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
 try{$statement=db()->prepare("SELECT * FROM administrators WHERE email=:email");$statement->execute(['email'=>$email]);$admin=$statement->fetch();
 $attempt=db()->prepare("SELECT COUNT(*) FROM login_attempts WHERE email=:email AND ip_address=:ip AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)");
 $attempt->execute(['email'=>$email,'ip'=>client_ip()]);
 if((int)$attempt->fetchColumn()>=5){$error='Demasiadas tentativas. Aguarde 15 minutos.';}
 elseif($admin && (int)($admin['active']??1)===1 && password_verify($password,$admin['password'])){
  db()->prepare("UPDATE administrators SET last_login_at=NOW() WHERE id=:id")->execute(['id'=>(int)$admin['id']]);
  db()->prepare("DELETE FROM login_attempts WHERE email=:email AND ip_address=:ip")->execute(['email'=>$email,'ip'=>client_ip()]);
  session_regenerate_id(true);$_SESSION['administrator']=$admin;$_SESSION['last_activity']=time();audit_log('login','administrator',(int)$admin['id']);header('Location: /admin/index.php');exit;
 }else{
  db()->prepare("INSERT INTO login_attempts(email,ip_address) VALUES(:email,:ip)")->execute(['email'=>$email,'ip'=>client_ip()]);
  $error='Credenciais inválidas.';
 }
 }catch(PDOException $exception){$error='Base de dados indisponível.';}
}
?>
<!doctype html><html lang="pt-AO"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#082F55"><title>Login administrativo</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<main class="login-page"><section class="login-box"><div class="login-brand"><img src="/assets/images/identidade/logo-imetro-original.png" alt="" width="283" height="235"><span>IMETRO</span></div><h1>Área administrativa</h1>
<?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?><div style="margin-bottom:1rem"><label for="email">Email</label><input id="email" name="email" type="email" required></div><div style="margin-bottom:1rem"><label for="password">Palavra-passe</label><input id="password" name="password" type="password" required></div><button class="button button-primary" type="submit">Entrar</button></form>
<?php if($demoCredentials):?>
<aside class="demo-credentials" aria-labelledby="demo-credentials-title">
  <h2 id="demo-credentials-title"><span class="demo-credentials-icon" aria-hidden="true">i</span>Credenciais de Demonstração</h2>
  <div class="demo-credential">
    <span class="demo-credential-label">Email</span>
    <span class="demo-credential-value" id="demo-admin-email"><?=e($demoCredentials['email'])?></span>
    <button class="demo-copy-button" type="button" data-copy-credential data-copy-target="demo-admin-email" aria-label="Copiar email demonstrativo">Copiar</button>
  </div>
  <div class="demo-credential">
    <span class="demo-credential-label">Palavra-passe</span>
    <span class="demo-credential-value" id="demo-admin-password"><?=e($demoCredentials['password'])?></span>
    <button class="demo-copy-button" type="button" data-copy-credential data-copy-target="demo-admin-password" aria-label="Copiar palavra-passe demonstrativa">Copiar</button>
  </div>
  <p class="demo-credentials-note">Estas credenciais destinam-se exclusivamente à demonstração académica.</p>
  <p class="demo-copy-status" role="status" aria-live="polite"></p>
</aside>
<?php endif;?>
<p style="font-size:.78rem;color:#5d6472">Área reservada a administradores autorizados.</p></section></main>
<script src="/assets/js/app.js" defer></script>
</body></html>
