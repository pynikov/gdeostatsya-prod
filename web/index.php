<?php
header('X-Robots-Tag: index, follow, max-image-preview:large');
require_once __DIR__ . '/includes/config.php';
$pdo=getDBConnection();
$publicStats=$pdo->query("SELECT COUNT(*) properties,COUNT(DISTINCT city) cities FROM properties WHERE status='active'")->fetch();
$typeCounts=$pdo->query("SELECT type,COUNT(*) total FROM properties WHERE status='active' GROUP BY type")->fetchAll(PDO::FETCH_KEY_PAIR);
$page_title = 'ГдеОстаться.ру — сервис бронирования жилья в России';
include __DIR__ . '/includes/header.php';
?>

    <!-- Главная секция -->
    <main class="main">
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">ГдеОстаться.ру — сервис бронирования жилья в России</h1>
                    <p class="hero-subtitle">Найдите отель, уютную квартиру или загородный дом. Сравните удобства, посмотрите фотографии и выберите место для следующей поездки.</p>
                    
                    <!-- Поисковая форма -->
                    <div class="search-section">
                        <form class="search-form" action="<?php echo BASE_URL; ?>/search" method="GET">
                            <div class="search-input-group">
                                <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.35-4.35"></path>
                                </svg>
                                <input 
                                    type="text" 
                                    name="query" 
                                    class="search-input" 
                                    placeholder="Куда хотите поехать? Город или название отеля"
                                    autocomplete="off"
                                >
                            </div>
                            <button type="submit" class="search-button">Найти жильё</button>
                        </form>
                        
                        <div class="popular-searches">
                            <span class="popular-label">Популярные направления:</span>
                            <div class="popular-tags">
                                <a href="<?php echo BASE_URL; ?>/search?city=moscow" class="popular-tag">Москва</a>
                                <a href="<?php echo BASE_URL; ?>/search?city=spb" class="popular-tag">СПб</a>
                                <a href="<?php echo BASE_URL; ?>/search?city=sochi" class="popular-tag">Сочи</a>
                                <a href="<?php echo BASE_URL; ?>/search?city=kazan" class="popular-tag">Казань</a>
                                <a href="<?php echo BASE_URL; ?>/search?city=ekb" class="popular-tag">Екатеринбург</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Преимущества -->
        <section class="features">
            <div class="container">
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🏙️</div>
                        <h3 class="feature-title"><?=gde_e($publicStats['cities'])?> городов</h3>
                        <p class="feature-text">По всей России</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🏠</div>
                        <h3 class="feature-title"><?=gde_e($publicStats['properties'])?> объектов</h3>
                        <p class="feature-text">В открытом каталоге</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">⭐</div>
                        <h3 class="feature-title">Отзывы и впечатления</h3>
                        <p class="feature-text">В карточках размещения</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">💳</div>
                        <h3 class="feature-title">Условия размещения</h3>
                        <p class="feature-text">Цены, удобства и правила</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Типы жилья -->
        <section class="accommodation">
            <div class="container">
                <h2 class="section-title">Типы размещения</h2>
                <div class="accommodation-grid">
<?php if(!empty($typeCounts['hotel'])):?><a href="/catalog?type=hotel" class="accommodation-card"><div class="accommodation-icon">🏨</div><h3 class="accommodation-title">Отели</h3><p class="accommodation-desc">Номера с удобствами и гостиничным сервисом</p><small><?=gde_e($typeCounts['hotel'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['apartment'])):?><a href="/catalog?type=apartment" class="accommodation-card"><div class="accommodation-icon">🏠</div><h3 class="accommodation-title">Квартиры</h3><p class="accommodation-desc">Самостоятельное проживание в городе</p><small><?=gde_e($typeCounts['apartment'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['apart-hotel'])):?><a href="/catalog?type=apart-hotel" class="accommodation-card"><div class="accommodation-icon">🏢</div><h3 class="accommodation-title">Апарт-отели</h3><p class="accommodation-desc">Пространство квартиры и сервис отеля</p><small><?=gde_e($typeCounts['apart-hotel'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['guesthouse'])):?><a href="/catalog?type=guesthouse" class="accommodation-card"><div class="accommodation-icon">🏡</div><h3 class="accommodation-title">Гостевые дома</h3><p class="accommodation-desc">Небольшие уютные дома для отдыха</p><small><?=gde_e($typeCounts['guesthouse'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['villa'])):?><a href="/catalog?type=villa" class="accommodation-card"><div class="accommodation-icon">🏘️</div><h3 class="accommodation-title">Виллы</h3><p class="accommodation-desc">Просторное размещение для семьи и компании</p><small><?=gde_e($typeCounts['villa'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['cottage'])):?><a href="/catalog?type=cottage" class="accommodation-card"><div class="accommodation-icon">🌲</div><h3 class="accommodation-title">Коттеджи</h3><p class="accommodation-desc">Загородный отдых рядом с природой</p><small><?=gde_e($typeCounts['cottage'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['hostel'])):?><a href="/catalog?type=hostel" class="accommodation-card"><div class="accommodation-icon">🛏️</div><h3 class="accommodation-title">Хостелы</h3><p class="accommodation-desc">Практичные варианты размещения</p><small><?=gde_e($typeCounts['hostel'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['camping'])):?><a href="/catalog?type=camping" class="accommodation-card"><div class="accommodation-icon">⛺</div><h3 class="accommodation-title">Кемпинги</h3><p class="accommodation-desc">Отдых на открытом воздухе</p><small><?=gde_e($typeCounts['camping'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['sanatorium'])):?><a href="/catalog?type=sanatorium" class="accommodation-card"><div class="accommodation-icon">🌿</div><h3 class="accommodation-title">Санатории</h3><p class="accommodation-desc">Спокойный отдых и оздоровление</p><small><?=gde_e($typeCounts['sanatorium'])?> в каталоге</small></a><?php endif;?>
<?php if(!empty($typeCounts['pension'])):?><a href="/catalog?type=pension" class="accommodation-card"><div class="accommodation-icon">🏡</div><h3 class="accommodation-title">Пансионаты</h3><p class="accommodation-desc">Размещение для продолжительного отдыха</p><small><?=gde_e($typeCounts['pension'])?> в каталоге</small></a><?php endif;?>
                </div>
            </div>
        </section>
    </main>

    <!-- Подвал -->
<script src="/js/project-notice.js" defer></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
