<?php
require_once __DIR__.'/../includes/config.php';
$params=[];$cities=['moscow'=>'Москва','spb'=>'Санкт-Петербург','sochi'=>'Сочи','kazan'=>'Казань','ekb'=>'Екатеринбург'];
if(isset($_GET['query']))$params['q']=$_GET['query'];
if(isset($_GET['city']))$params['city']=$cities[$_GET['city']]??$_GET['city'];
if(isset($_GET['type']))$params['type']=$_GET['type'];
header('Location: /catalog'.($params?'?'.http_build_query($params):''),true,303);exit;
