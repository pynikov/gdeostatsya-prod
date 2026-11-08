<?php
require_once __DIR__.'/../includes/security.php';
if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST'){
$page_title='Выход из кабинета — ГдеОстаться';
$back=($_SESSION['gde_role']??'')==='owner'?'/owners':(($_SESSION['gde_role']??'')==='admin'?'/admin/':'/guest-dashboard');
require __DIR__.'/../includes/header.php';
?><main class="container portfolio-section"><section class="ui-card ui-logout"><h1>Выйти из кабинета?</h1><p>После выхода вы сможете выбрать другой кабинет.</p><div class="ui-actions"><form method="post" action="/logout" data-demo-access><input type="hidden" name="csrf" value="<?=gde_e($_SESSION['gde_csrf'])?>"><button class="btn btn-primary" type="submit">Выйти</button></form><a class="btn btn-secondary" href="<?=gde_e($back)?>">Остаться в кабинете</a></div></section></main><?php require __DIR__.'/../includes/footer.php'; exit;
}
gde_check_origin();$token=$_POST['csrf']??null;
if(!is_string($token)||!hash_equals($_SESSION['gde_csrf'],$token))gde_deny('Обновите страницу выхода и повторите попытку.',403);
$_SESSION=[];session_regenerate_id(true);session_destroy();setcookie(session_name(),'',time()-3600,'/','',!empty($_SERVER['HTTPS']),true);header('Location: /',true,303);exit;
