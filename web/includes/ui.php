<?php
declare(strict_types=1);
function gde_canonical_url(string $baseUrl,string $requestUri,?string $propertySlug=null):string {
    $base=rtrim($baseUrl,'/');
    $origin=parse_url($base);
    if(!filter_var($base,FILTER_VALIDATE_URL)||!is_array($origin)||!in_array($origin['scheme']??'',['http','https'],true)||isset($origin['user'])||isset($origin['pass'])||isset($origin['query'])||isset($origin['fragment'])||!empty($origin['path']))throw new InvalidArgumentException('Некорректный базовый адрес сайта.');
    $path=rawurldecode(parse_url($requestUri,PHP_URL_PATH)?:'/');
    $aliases=['/index.php'=>'/','/demo'=>'/','/about.php'=>'/about','/pages/about.php'=>'/about','/catalog.php'=>'/catalog','/pages/catalog.php'=>'/catalog','/search'=>'/catalog','/search.php'=>'/catalog','/pages/search.php'=>'/catalog','/property.php'=>'/property','/pages/property.php'=>'/property','/login'=>'/login.php','/pages/login.php'=>'/login.php','/owners.php'=>'/owners','/pages/owners.php'=>'/owners','/guest-dashboard.php'=>'/guest-dashboard','/pages/guest-dashboard.php'=>'/guest-dashboard','/admin'=>'/admin/','/admin/index.php'=>'/admin/','/chat'=>'/chat.php','/property-edit'=>'/property-edit.php','/pages/property-edit.php'=>'/property-edit.php','/logout.php'=>'/logout','/pages/logout.php'=>'/logout'];
    $path=$aliases[$path]??$path;
    if($propertySlug!==null&&preg_match('#^[a-z0-9-]+(?:/[a-z0-9-]+)?$#D',$propertySlug)&&($path==='/property'||rtrim($path,'/')==='/'.$propertySlug))return $base.'/'.$propertySlug;
    if(in_array($path,['/property','/property-edit.php'],true)){
        parse_str(parse_url($requestUri,PHP_URL_QUERY)?:'',$query);
        $id=$query['id']??null;
        return $base.$path.(is_string($id)&&ctype_digit($id)&&strlen($id)<=8&&(int)$id>0?'?id='.(int)$id:'');
    }
    if(in_array($path,['/','/about','/catalog','/guests','/clients','/agents','/login.php','/owners','/guest-dashboard','/admin/','/admin/settings.php','/chat.php','/logout'],true))return $base.$path;
    return $base.'/';
}
function gde_status_label(string $status):string{return ['new'=>'Новая','in_discussion'=>'Обсуждается','confirmed'=>'Подтверждена','completed'=>'Завершена','cancelled'=>'Отменена','pending'=>'На рассмотрении','active'=>'Активен','draft'=>'Черновик','blocked'=>'Заблокирован','expired'=>'Срок истёк','payment_overdue'=>'Оплата просрочена'][$status]??'Статус не указан';}
function gde_property_type_label(string $type):string{return ['hotel'=>'Гостиница','business-hotel'=>'Бизнес-отель','resort'=>'Курортный отель','boutique-hotel'=>'Бутик-отель','apartment'=>'Апартаменты','apart-hotel'=>'Апарт-отель','guesthouse'=>'Гостевой дом','hostel'=>'Хостел','villa'=>'Вилла','cottage'=>'Коттедж','camping'=>'Кемпинг','sanatorium'=>'Санаторий','pension'=>'Пансионат','bed-and-breakfast'=>'Ночлег и завтрак'][$type]??'Объект размещения';}
