<?php require_once __DIR__.'/config.php'; require_once __DIR__.'/ui.php'; $uiPath=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/'; $uiApp=(bool)preg_match('#^/(?:login(?:\.php)?|logout(?:\.php)?|owners(?:\.php)?|guest-dashboard(?:\.php)?|admin(?:/|$)|chat(?:\.php)?|property-edit(?:\.php)?)#',$uiPath);
$presentationHome=in_array(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/',['/','/index.php','/demo'],true)&&(http_response_code()?:200)===200;
$presentationName='ГдеОстаться';
$presentationTitle='ГдеОстаться — каталог гостиниц и жилья · демоверсия';
$presentationDescription='Демонстрация ГдеОстаться: каталог гостиниц и жилья, фотографии, отзывы и кабинеты. Ранний прототип 2024–2025 годов для портфолио, доступный для просмотра.';
$presentationKeywords='ГдеОстаться, каталог гостиниц, жильё в России, отели, демоверсия, портфолио';
?>
<!doctype html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="/images/brand-mark.svg"><title><?=gde_e($presentationHome?$presentationTitle:($page_title??'ГдеОстаться.ру — сервис поиска жилья'))?></title><meta name="description" content="<?=gde_e($presentationHome?$presentationDescription:'Отели, квартиры и загородные дома для поездок по России. Фотографии, удобства, правила проживания и личный кабинет.')?>">
<?php if($presentationHome): ?><meta name="keywords" content="<?=gde_e($presentationKeywords)?>"><?php endif; ?>
<link rel="canonical" href="<?=gde_e(gde_canonical_url(BASE_URL,$_SERVER['REQUEST_URI']??'/',isset($property['slug'])&&is_string($property['slug'])?$property['slug']:null))?>"><link rel="stylesheet" href="/css/style.css"><link rel="stylesheet" href="/css/property.css"><link rel="stylesheet" href="/css/portfolio-demo.css"><link rel="stylesheet" href="/css/original-fonts.css"><link rel="stylesheet" href="/css/original-layout.css?v=20261107-1"><script src="/js/site-menu.js" defer></script>
<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">window.BASE_URL=<?=gde_json(BASE_URL)?>;</script><script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static" src="/js/portfolio-demo.js"></script><script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static" src="/js/favorites.js" defer></script><meta name="gde-script-nonce" content="<?=gde_e(GDE_SCRIPT_NONCE)?>"><link rel="stylesheet" href="/css/demo-rail.css"><script src="/js/demo-rail.js" defer></script><link rel="stylesheet" href="/css/ui-components.css?v=20261108-4"><?php if($presentationHome): ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website"><meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="<?=gde_e($presentationName)?>">
<meta property="og:title" content="<?=gde_e($presentationTitle)?>">
<meta property="og:description" content="<?=gde_e($presentationDescription)?>">
<meta property="og:url" content="<?=gde_e(rtrim(BASE_URL,'/').'/')?>">
<link rel="stylesheet" href="/css/demo-presentation.css?v=20261108-1">
<script src="/js/demo-presentation.js?v=20261201-notice" defer></script>
<?php endif; ?>
</head><body<?= $uiApp ? ' class="gde-app"' : '' ?>>
<?php if($presentationHome): ?>
<dialog id="demo-presentation" aria-modal="false" aria-labelledby="presentation-title" aria-describedby="presentation-description">
 <button type="button" class="presentation-close" data-presentation-close aria-label="Закрыть окно"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
 <p class="presentation-eyebrow">Ранний прототип · 2024–2025</p>
 <h2 id="presentation-title">ГдеОстаться</h2>
 <p class="presentation-description" id="presentation-description">Сайт сохранён для презентации интерфейсов и возможностей проекта в портфолио.</p>
 <div class="presentation-mode"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg><div><strong>Только просмотр</strong><p>Сохранение, удаление и отправка данных отключены.</p></div></div>
 <div class="presentation-actions"><button type="button" class="presentation-action" data-presentation-close>Смотреть сайт</button><a class="presentation-action presentation-secondary" href="/login.php">Кабинеты</a></div>
</dialog>
<?php endif; ?>
<div class="site-top-stack"><?php if(!in_array(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH),['/login','/login.php'],true)):?><aside class="demo-rail demo-role-bar" aria-label="Демонстрационные кабинеты"><div class="demo-rail__summary"><div class="demo-rail__summary-inner"><div class="demo-rail__status"><b>Демоверсия</b><span>Посмотрите систему изнутри</span></div><button type="button" class="demo-rail__toggle" aria-expanded="false" aria-controls="demo-cabinets-panel"><span>Открыть кабинеты</span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 8 5 5 5-5"/></svg></button></div></div><div class="demo-rail__panel" id="demo-cabinets-panel" hidden><div class="demo-rail__inner"><div class="demo-rail__label"><span class="demo-rail__mark"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span><div><strong>Выберите кабинет</strong><small>Без регистрации</small></div></div><div class="demo-rail__actions"><form method="post" action="/demo-login.php" data-demo-access><input type="hidden" name="csrf" value="<?= gde_e($_SESSION['gde_csrf']) ?>"><input type="hidden" name="role" value="guest"><button class="demo-rail__button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg><span>Гость</span></button></form><form method="post" action="/demo-login.php" data-demo-access><input type="hidden" name="csrf" value="<?= gde_e($_SESSION['gde_csrf']) ?>"><input type="hidden" name="role" value="owner"><button class="demo-rail__button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 11 9-8 9 8"/><path d="M5 10v11h14V10M9 21v-7h6v7"/></svg><span>Собственник</span></button></form><form method="post" action="/demo-login.php" data-demo-access><input type="hidden" name="csrf" value="<?= gde_e($_SESSION['gde_csrf']) ?>"><input type="hidden" name="role" value="admin"><button class="demo-rail__button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 20 6v6c0 5-5 8-8 9-3-1-8-4-8-9V6Z"/><path d="m8.5 12 2.4 2.4 4.8-5"/></svg><span>Администратор</span></button></form></div></div></div></aside><?php endif;?>
<header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="site-logo"><a href="<?php echo BASE_URL; ?>/" style="text-decoration: none; color: inherit;">Где<span class="logo-accent">О</span>статься<span class="logo-dot">•</span>ру</a></div>
                </div>
                <button type="button" class="site-menu-toggle" aria-label="Открыть меню" aria-expanded="false" aria-controls="site-menu"><span></span><span></span><span></span></button>
<div class="header-right" id="site-menu">
                    <nav class="nav" aria-label="Основное меню">
                        <a href="<?php echo BASE_URL; ?>/" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php' || $_SERVER['REQUEST_URI'] == '/') ? 'active' : ''; ?>">Главная</a>
                        <a href="<?php echo BASE_URL; ?>/about" class="nav-link <?php echo in_array($uiPath,['/about','/about.php'],true) ? 'active' : ''; ?>">О компании</a>
                        <a href="<?php echo BASE_URL; ?>/catalog" class="nav-link <?php echo in_array($uiPath,['/catalog','/catalog.php'],true) ? 'active' : ''; ?>">Каталог</a>
                        <a href="<?php echo BASE_URL; ?>/guests" class="nav-link <?php echo in_array($uiPath,['/guests','/guests.php'],true) ? 'active' : ''; ?>">Гости</a>
                        <a href="<?php echo BASE_URL; ?>/owners.php" class="nav-link <?php echo in_array($uiPath,['/owners','/owners.php'],true) ? 'active' : ''; ?>">Владельцам</a>
                        <a href="<?php echo BASE_URL; ?>/clients" class="nav-link <?php echo in_array($uiPath,['/clients','/clients.php'],true) ? 'active' : ''; ?>">Клиентам</a>
                        <a href="<?php echo BASE_URL; ?>/agents" class="nav-link <?php echo in_array($uiPath,['/agents','/agents.php'],true) ? 'active' : ''; ?>">Агентам</a>
                    </nav>
                    
                    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
                        <div class="admin-area">
                            <a href="<?php echo BASE_URL; ?>/admin/" class="nav-link admin-link">Админка</a>
                            <span style="color: #d1d5db;">|</span>
                            <a href="<?php echo BASE_URL; ?>/logout" class="nav-link logout-link" title="Выход">⏻</a>
                        </div>
                    <?php elseif (isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in']): ?>
                        <div class="admin-area">
                            <a href="<?php echo BASE_URL; ?>/owners.php" class="nav-link admin-link">Кабинет</a>
                            <span style="color: #d1d5db;">|</span>
                            <a href="<?php echo BASE_URL; ?>/logout" class="nav-link logout-link" title="Выход">⏻</a>
                        </div>
                    <?php elseif (isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in']): ?>
                        <div class="admin-area">
                            <a href="<?php echo BASE_URL; ?>/guest-dashboard" class="nav-link admin-link">Мой кабинет</a>
                            <span style="color: #d1d5db;">|</span>
                            <a href="<?php echo BASE_URL; ?>/logout" class="nav-link logout-link" title="Выход">⏻</a>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-outline">Личный кабинет</a>
                            <a href="<?php echo BASE_URL; ?>/login" class="btn btn-primary">Войти</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header></div>
<aside class="demo-notice" role="note">Демоверсия · Поездки и переписка вымышлены.</aside>
