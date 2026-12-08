<?php
require_once __DIR__.'/../config/bootstrap.php';
audit_log('logout','administrator',(int)($_SESSION['administrator']['id'] ?? 0));
$_SESSION=[];
if(session_status()===PHP_SESSION_ACTIVE){
 session_destroy();
}
header('Location: /admin/login.php');
