<?php
declare(strict_types=1);
require_once __DIR__.'/wdsr-attribution.php';
// Public portfolio runtime: business data is immutable, including administrator views.
define('GDE_PORTFOLIO_DEMO',true);
define('GDE_SCRIPT_NONCE',base64_encode(random_bytes(24)));
ini_set('display_errors','0');ini_set('log_errors','1');
$host=strtolower((string)($_SERVER['HTTP_HOST']??''));
$baseUrl=rtrim(getenv('GDE_BASE_URL')?:'https://gdeostatsya.wdsr.ru','/');
$baseParts=parse_url($baseUrl);
$validBase=filter_var($baseUrl,FILTER_VALIDATE_URL)&&is_array($baseParts)&&in_array($baseParts['scheme']??'', ['http','https'],true)&&!isset($baseParts['user'])&&!isset($baseParts['pass'])&&!isset($baseParts['query'])&&!isset($baseParts['fragment'])&&empty($baseParts['path']);
if(!$validBase)gde_deny('Проверьте адрес сайта в конфигурации.',503);
$expectedHost=strtolower($baseParts['host']).(isset($baseParts['port'])?':'.$baseParts['port']:'');
if(PHP_SAPI!=='cli'&&!hash_equals($expectedHost,$host))gde_deny('Некорректный адрес сайта.',400);
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';$path=rawurldecode($path);
if(str_contains($path,"\0")||str_contains($path,'\\')||preg_match('#(?:^|/)\.\.?(/|$)#',$path)){http_response_code(404);exit;}
if(session_status()!==PHP_SESSION_ACTIVE){
    ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');
    session_name('gde_portfolio');session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'),'httponly'=>true,'samesite'=>'Lax']);session_start();
}
if(!isset($_SESSION['gde_csrf']))$_SESSION['gde_csrf']=bin2hex(random_bytes(32));
if(isset($_SESSION['gde_expires'])&&$_SESSION['gde_expires']<time()){$csrf=$_SESSION['gde_csrf'];$_SESSION=['gde_csrf'=>$csrf];}
header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-".GDE_SCRIPT_NONCE."'; script-src-attr 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; frame-src 'none'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
$public=(bool)preg_match('#^/(?:css|js|images|icons|vendor)/[A-Za-z0-9_./-]+\.(?:css|js|png|jpg|jpeg|webp|svg|woff2?)$#D',$path)||in_array($path,['/','/index.php','/about','/about.php','/pages/about.php','/demo','/login','/login.php','/pages/login.php','/guests','/clients','/agents','/owners','/owners.php','/admin-login','/admin-login.php','/demo-login.php','/robots.txt','/sitemap.xml'],true);
$publicReadRoutes=['/catalog','/catalog.php','/pages/catalog.php','/search','/search.php','/pages/search.php','/property','/property.php','/pages/property.php','/api/autocomplete.php'];
$publicSlug=(bool)preg_match('#^/(?!admin/|owners/|api/|pages/|includes/|private/|guests/)[a-z0-9-]+(?:/[a-z0-9-]+)?/?$#D',$path);
if(in_array($path,$publicReadRoutes,true)||$publicSlug||($path==='/api/reviews.php'&&isset($_GET['property_id'])&&!isset($_GET['guest_reviews'])))$public=true;
header('X-Robots-Tag: '.(in_array($path,['/','/index.php','/about','/about.php','/pages/about.php'],true)?'index, follow':'noindex, nofollow, noarchive'));
header('Cache-Control: private, no-store, max-age=0');
function gde_check_origin():void{
    $origin=strtolower(rtrim((string)($_SERVER['HTTP_ORIGIN']??''),'/'));
    $trusted=strtolower(rtrim(getenv('GDE_BASE_URL')?:'https://gdeostatsya.wdsr.ru','/'));
    if($origin!==''&&!hash_equals($trusted,$origin))gde_deny('Источник запроса не прошёл проверку.',403);
}
function gde_safe_url($value):string{
    $url=trim((string)$value);
    if($url===''||preg_match('/[\x00-\x20\x7f\\\\]/',$url))return '#';
    if(!preg_match('#^https?://#i',$url)||!filter_var($url,FILTER_VALIDATE_URL))return '#';
    $parts=parse_url($url);if(empty($parts['host'])||isset($parts['user'])||isset($parts['pass']))return '#';
    return $url;
}
function gde_image_path($value):string{
    $path=ltrim((string)$value,'/');
    return preg_match('#^images/[A-Za-z0-9_-]+\.(?:svg|png|jpg|jpeg|webp)$#D',$path)?$path:'images/housing-XyGvEj587Mc.jpg';
}
function gde_booking_link_allowed(PDO $pdo,int $requestId,int $guestId,int $propertyId):bool{
    if($requestId<1||$guestId<1||$propertyId<1)return false;
    $statement=$pdo->prepare('SELECT id FROM booking_requests WHERE id=? AND guest_id=? AND property_id=?');
    $statement->execute([$requestId,$guestId,$propertyId]);return $statement->fetchColumn()!==false;
}
function gde_e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function gde_json($value,int $flags=0,int $depth=512):string|false{return json_encode($value,$flags|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT,$depth);}
function gde_deny(string $message='Демонстрация работает только для просмотра. Изменение данных отключено.',int $code=403):never{
    http_response_code($code);
    if(str_contains($_SERVER['REQUEST_URI']??'','/api/')||str_contains($_SERVER['HTTP_ACCEPT']??'','application/json')){header('Content-Type: application/json; charset=UTF-8');echo gde_json(['success'=>false,'error'=>$message,'demo_readonly'=>true]);}
    else{
        header('Content-Type: text/html; charset=UTF-8');
        $title=match($code){404=>'Страница не найдена',401=>'Войдите в кабинет',403=>'Действие недоступно',405=>'Способ запроса не поддерживается',default=>'Не удалось открыть страницу'};
        echo '<!doctype html><html lang="ru" data-gde-notice-page><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.gde_e($title).' — ГдеОстаться</title><link rel="stylesheet" href="/css/style.css"><link rel="stylesheet" href="/css/original-fonts.css"><link rel="stylesheet" href="/css/ui-components.css?v=20261108-4"></head><body class="gde-app"><header class="header"><div class="container" style="padding-top:20px;padding-bottom:20px"><a class="portfolio-brand" href="/">ГдеОстаться.ру</a></div></header><main class="container portfolio-section"><section class="ui-card ui-logout"><h1>'.gde_e($title).'</h1><p>'.gde_e($message).'</p><div class="ui-actions"><a class="btn btn-primary" href="/catalog">Перейти к каталогу</a><a class="btn btn-secondary" href="/login.php">Личный кабинет</a></div></section></main>'.wdsr_attribution_html().'</body></html>';
    }
    exit;
}
if(PHP_SAPI!=='cli'){
    if(preg_match('#^/(?:config\.php|router\.php|private(?:/|$))#i',$path))gde_deny('Страница не найдена.',404);
    // Read APIs use messages/conversations/filter parameters, never action keys.
    foreach(array_keys($_GET) as $key){if(in_array(strtolower((string)$key),['action','delete','del','remove','save','update','create','generate','execute','clear','send','process','upload','cancel','close'],true))gde_deny();}
    if(preg_match('#^/(?:includes|logs|vendor-private|\.git)(?:/|$)#',$path)||preg_match('#(?:^|/)[^/]*(?:backup|refactor|-old|\.bak)[^/]*#i',$path)||preg_match('/\.(?:ini|log|sql|env|ya?ml|json|bak|zip|tar|gz)$/i',$path))gde_deny('Страница не найдена.',404);
    foreach($_GET as $key=>$value){if(!is_string($value)||strlen($value)>500)gde_deny('Некорректный параметр запроса.',400);}
    foreach(['id','property_id','request_id','conversation_id','page'] as $key){if(isset($_GET[$key])&&(!ctype_digit($_GET[$key])||strlen($_GET[$key])>8))gde_deny('Некорректный идентификатор.',400);}
    $method=$_SERVER['REQUEST_METHOD']??'GET';
    if(!in_array($method,['GET','HEAD'],true)&&!($method==='POST'&&in_array($path,['/demo-login.php','/logout','/logout.php','/pages/logout.php'],true)))gde_deny();
    if(preg_match('#/(?:register|guest-register|property-create|save-property|upload-handler|save-profile|delete-property)(?:\.php)?$#',$path))gde_deny();
    if(!$public&&empty($_SESSION['gde_demo'])){
        if(str_contains($path,'/api/'))gde_deny('Для просмотра войдите в демонстрационный кабинет.',401);
        header('Location: /login.php',true,303);exit;
    }
    if(isset($_GET['page'])&&(int)$_GET['page']>1000)gde_deny('Номер страницы слишком большой.',400);
    if(!empty($_SESSION['gde_demo'])){
        $role=$_SESSION['gde_role']??'';
        if((str_contains($path,'property-edit')&&$role!=='owner')||(str_starts_with($path,'/admin/')&&$role!=='admin')||(str_starts_with($path,'/owners/modules/')&&$role!=='owner')||(str_starts_with($path,'/guests/modules/')&&$role!=='guest')||(str_contains($path,'guest-dashboard')&&$role!=='guest'))gde_deny('Этот раздел относится к другому демонстрационному кабинету. Выберите нужную роль на главной.',403);
    }
}
set_exception_handler(function(Throwable $error){error_log('Gde portfolio: '.get_class($error));gde_deny('Страница временно недоступна. Вернитесь к каталогу или выберите другой раздел.',503);});

ob_start(function(string $html):string{
    if(stripos($html,'<html')!==false&&stripos($html,'portfolio-demo.js')===false&&!str_contains($html,'data-gde-notice-page')){
        $assets='<link rel="icon" href="/images/brand-mark.svg"><meta name="gde-script-nonce" content="'.gde_e(GDE_SCRIPT_NONCE).'"><link rel="stylesheet" href="/css/portfolio-demo.css"><script src="/js/portfolio-demo.js"></script>';
        $html=preg_replace('/<\/head>/i',$assets.'</head>',$html,1);
    }
    return $html;
});
