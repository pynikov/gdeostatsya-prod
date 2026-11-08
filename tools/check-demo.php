<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit(1);
$path=$argv[1]??getenv('GDE_DATABASE_CONFIG');
if(!$path||!is_file($path))throw new RuntimeException('Укажите внешний файл конфигурации.');
require $path;
$pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$catalog=json_decode(file_get_contents(__DIR__.'/../database/catalog.json'),true,512,JSON_THROW_ON_ERROR);
$rows=0;
foreach($catalog['tables'] as $table=>$expected){
    if(!preg_match('/^[a-z_]+$/D',$table))throw new RuntimeException('Некорректное имя таблицы.');
    $count=(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'`')->fetchColumn();
    if($count!==$expected)throw new RuntimeException('Количество записей не совпадает: '.$table);
    $rows+=$count;
}
echo json_encode(['status'=>'PASS','base_tables'=>count($catalog['tables'])-count($catalog['views']),'views'=>count($catalog['views']),'stored_rows'=>$rows-$catalog['tables']['booking_requests_extended'],'view_rows'=>$catalog['tables']['booking_requests_extended']],JSON_UNESCAPED_UNICODE).PHP_EOL;
