<?php
require_once __DIR__.'/includes/security.php';
require_once __DIR__.'/includes/config.php';
if(($_SERVER['REQUEST_METHOD']??'')!=='POST')gde_deny('Используйте кнопки выбора роли на главной странице.',405);
if((int)($_SERVER['CONTENT_LENGTH']??0)>8192)gde_deny('Слишком большой запрос.',413);
gde_check_origin();
$token=$_POST['csrf']??null;$role=$_POST['role']??null;
if(!is_string($token)||!hash_equals($_SESSION['gde_csrf'],$token))gde_deny('Обновите главную страницу и повторите вход.',403);
if(!is_string($role)||!in_array($role,['guest','owner','admin'],true))gde_deny('Неизвестная демонстрационная роль.',400);
session_regenerate_id(true);$_SESSION=['gde_csrf'=>bin2hex(random_bytes(32)),'gde_demo'=>true,'gde_role'=>$role,'gde_expires'=>time()+2700];
$pdo=getDBConnection();
if($role==='guest'){
 $u=$pdo->query('SELECT id,email,first_name,last_name FROM guests WHERE id=1')->fetch();
 if(!$u)gde_deny('Кабинет временно недоступен.',503);
 $_SESSION+=['guest_logged_in'=>true,'guest_id'=>(int)$u['id'],'guest_email'=>$u['email'],'guest_name'=>trim($u['first_name'].' '.$u['last_name'])];$target='/guest-dashboard';
}elseif($role==='owner'){
 $u=$pdo->query('SELECT id,email,first_name,last_name FROM owners WHERE id=1')->fetch();
 if(!$u)gde_deny('Кабинет временно недоступен.',503);
 $_SESSION+=['owner_logged_in'=>true,'owner_id'=>(int)$u['id'],'owner_email'=>$u['email'],'owner_name'=>trim($u['first_name'].' '.$u['last_name'])];$target='/owners';
}else{
 $u=$pdo->query('SELECT id,username FROM admins WHERE id=1')->fetch();
 if(!$u)gde_deny('Кабинет временно недоступен.',503);
 $_SESSION+=['admin_logged_in'=>true,'admin_id'=>(int)$u['id'],'admin_username'=>$u['username']];$target='/admin/';
}
header('Location: '.$target,true,303);exit;
