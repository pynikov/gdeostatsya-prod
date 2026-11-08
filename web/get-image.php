<?php
require_once __DIR__.'/includes/config.php';
if(empty($_SESSION['owner_logged_in']))gde_deny('Доступ запрещён.',403);
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id)gde_deny('Изображение не найдено.',404);
$pdo=getDBConnection();$stmt=$pdo->prepare('SELECT pi.file_path FROM property_images pi JOIN properties p ON p.id=pi.property_id WHERE pi.id=? AND p.owner_id=?');$stmt->execute([$id,$_SESSION['owner_id']]);$row=$stmt->fetch();
if(!$row)gde_deny('Изображение не найдено.',404);
$path=realpath(__DIR__.'/'.ltrim($row['file_path'],'/'));$root=realpath(__DIR__.'/images');
if(!$path||!$root||!str_starts_with($path,$root.DIRECTORY_SEPARATOR)||!is_file($path))gde_deny('Изображение не найдено.',404);
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);if(!in_array($mime,['image/jpeg','image/png','image/webp','image/svg+xml'],true))gde_deny('Недопустимый формат.',404);
header('Content-Type: '.$mime);header('Content-Disposition: inline; filename="demo-image"');header('Content-Length: '.filesize($path));readfile($path);
