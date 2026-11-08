<?php
require_once __DIR__ . '/../includes/security.php';
require_once '../includes/config.php';

$pdo = getDBConnection();

// Получаем параметры фильтрации
$search_name = trim($_GET['name'] ?? '');
$search_query=trim($_GET['q']??'');
$search_city = trim($_GET['city'] ?? '');
$search_type = $_GET['type'] ?? '';
$stars_value = $_GET['stars'] ?? '';
$search_stars = is_string($stars_value) && preg_match('/^[0-5]$/', $stars_value) ? (int)$stars_value : -1;
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Строим SQL запрос с фильтрами
$where_conditions = ["status = 'active'"];
$params = [];

if($search_query!==''){$where_conditions[]='(name LIKE ? OR city LIKE ?)';$params[]='%'.$search_query.'%';$params[]='%'.$search_query.'%';}

if (!empty($search_name)) {
    $where_conditions[] = "name LIKE ?";
    $params[] = "%{$search_name}%";
}

if (!empty($search_city)) {
    $where_conditions[] = "city LIKE ?";
    $params[] = "%{$search_city}%";
}

if(in_array($search_type,['hotel','apartment','apart-hotel','guesthouse','hostel','villa','cottage','camping','sanatorium','pension'],true)){$where_conditions[]='type = ?';$params[]=$search_type;}

if ($search_stars >= 0) {
    $where_conditions[] = "official_stars = ?";
    $params[] = $search_stars;
}

$where_clause = implode(' AND ', $where_conditions);

// Получаем общее количество записей для пагинации
$count_sql = "SELECT COUNT(*) FROM properties WHERE {$where_clause}";
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total_properties = $count_stmt->fetchColumn();
$total_pages = ceil($total_properties / $per_page);

// Получаем данные для текущей страницы с первым изображением из галереи
$sql = "SELECT p.id, p.name, p.name_en, p.city, p.official_stars, p.short_description, p.price_from_rub, p.slug,
               p.type, p.opening_year, p.rooms_total, p.distance_to_center, p.amenities, p.breakfast,
               pi.file_path as main_image
        FROM properties p
        LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.sort_order = 1
        WHERE {$where_clause} 
        ORDER BY p.official_stars DESC, p.name ASC 
        LIMIT {$per_page} OFFSET {$offset}";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();

// Функции для обработки данных
function getPropertyTypeLabel($type) {
    $types = [
        'hotel' => ['Отель', '#3b82f6'],
        'apartment' => ['Апартаменты', '#10b981'],
        'apart-hotel' => ['Апарт-отель', '#8b5cf6'],
        'guesthouse' => ['Гостевой дом', '#f59e0b'],
        'hostel' => ['Хостел', '#ef4444'],
        'villa' => ['Вилла', '#ec4899'],
        'cottage' => ['Коттедж', '#84cc16'],
        'camping' => ['Кемпинг', '#06b6d4'],
        'sanatorium' => ['Санаторий', '#14b8a6'],
        'pension' => ['Пансионат', '#f97316']
    ];
    return $types[$type] ?? ['Размещение', '#6b7280'];
}

function getTopAmenities($amenities_json) {
    if (empty($amenities_json)) return [];
    
    $amenities = json_decode($amenities_json, true);
    if (!is_array($amenities)) return [];
    
    $amenity_icons = [
        'wifi' => '📶 Wi-Fi',
        'air_conditioning' => '❄️ Кондиционер',
        'minibar' => '🍾 Мини-бар',
        'safe' => '🔒 Сейф',
        'tv' => '📺 ТВ',
        'parking' => '🚗 Парковка',
        'pool' => '🏊 Бассейн',
        'gym' => '💪 Спортзал',
        'restaurant' => '🍽️ Ресторан',
        'room_service' => '🛎️ Обслуживание'
    ];
    
    $result = [];
    foreach ($amenities as $amenity) {
        if (isset($amenity_icons[$amenity]) && count($result) < 5) {
            $result[] = $amenity_icons[$amenity];
        }
    }
    
    return $result;
}

function getSpecialFeatures($property) {
    $features = [];
    
    $breakfast = json_decode($property['breakfast'] ?? '[]', true);
    if (is_array($breakfast) && !empty($breakfast['available'])) {
        $features[] = '🍳 Завтрак';
    }
    
    $amenities = json_decode($property['amenities'] ?? '[]', true);
    if (is_array($amenities)) {
        if (in_array('spa', $amenities)) $features[] = '🧘 SPA';
        if (in_array('kids_club', $amenities)) $features[] = '👶 Для детей';
        if (in_array('conference_room', $amenities)) $features[] = '💼 Конференц-зал';
        if (in_array('gym', $amenities)) $features[] = '💪 Фитнес';
    }
    
    return array_slice($features, 0, 4);
}

// Получаем уникальные города для фильтра
$cities_stmt = $pdo->prepare("SELECT DISTINCT city FROM properties WHERE status = 'active' ORDER BY city");
$cities_stmt->execute();
$cities = $cities_stmt->fetchAll(PDO::FETCH_COLUMN);

$page_title = 'Каталог отелей - ГдеОстаться.ру';
include '../includes/header.php';
?>

    <!-- Основной контент -->
    <main class="main gde-ui">
        <div class="container">
            <!-- Заголовок страницы -->
            <div class="page-header">
                <h1>🏨 Каталог отелей</h1>
                <p>Найдено вариантов размещения: <?php echo $total_properties; ?></p>
            </div>

            <!-- Фильтры -->
            <div class="catalog-filters">
                <form method="GET" action="<?php echo BASE_URL; ?>/catalog" class="filters-form">
                    <?php if(in_array($search_type,['hotel','apartment','apart-hotel','guesthouse','hostel','villa','cottage','camping','sanatorium','pension'],true)): ?><input type="hidden" name="type" value="<?=htmlspecialchars($search_type,ENT_QUOTES,'UTF-8')?>"><?php endif; ?>
                    <?php if($search_query!==''): ?><input type="hidden" name="q" value="<?=htmlspecialchars($search_query,ENT_QUOTES,'UTF-8')?>"><?php endif; ?>
                    <div class="filter-group">
                        <label for="name">🔍 Название отеля</label>
                        <div class="autocomplete-wrapper">
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="<?php echo htmlspecialchars($search_name); ?>" 
                                   placeholder="Введите название отеля"
                                   autocomplete="off"
                                   data-autocomplete="names">
                            <div class="autocomplete-suggestions" id="name-suggestions"></div>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label for="city">🏙️ Город</label>
                        <div class="autocomplete-wrapper">
                            <input type="text" 
                                   id="city" 
                                   name="city" 
                                   value="<?php echo htmlspecialchars($search_city); ?>" 
                                   placeholder="Введите название города"
                                   autocomplete="off"
                                   data-autocomplete="cities">
                            <div class="autocomplete-suggestions" id="city-suggestions"></div>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label for="stars">⭐ Звездность</label>
                        <select id="stars" name="stars">
                            <option value="" <?php echo $search_stars === -1 ? 'selected' : ''; ?>>Любая</option>
                            <option value="0" <?php echo $search_stars === 0 ? 'selected' : ''; ?>>
                                Категория не указана
                            </option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?php echo $i; ?>" 
                                        <?php echo $search_stars === $i ? 'selected' : ''; ?>>
                                    <?php echo str_repeat('⭐', $i); ?> (<?php echo $i; ?> звезд<?php echo $i > 1 ? ($i > 4 ? '' : 'ы') : 'а'; ?>)
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">🔍 Найти</button>
                        <a href="<?php echo BASE_URL; ?>/catalog" class="btn btn-secondary">🗑️ Сбросить</a>
                    </div>
                </form>
            </div>

            <!-- Результаты поиска -->
            <div class="catalog-results">
                <?php if (empty($properties)): ?>
                    <div class="no-results">
                        <div class="no-results-icon">🏨</div>
                        <h3>Ничего не найдено</h3>
                        <p>Попробуйте изменить параметры поиска или <a href="<?php echo BASE_URL; ?>/catalog">сбросить фильтры</a></p>
                    </div>
                <?php else: ?>
                    <div class="properties-list">
                        <?php foreach ($properties as $property): ?>
                            <?php
                            // Получаем главное изображение из таблицы property_images
                            $main_image = !empty($property['main_image']) ? BASE_URL . '/' . $property['main_image'] : BASE_URL . '/images/housing-XyGvEj587Mc.jpg';
                            
                            // Генерируем звезды
                            $stars_html = '';
                            for ($i = 1; $i <= 5; $i++) {
                                $stars_html .= $i <= $property['official_stars'] ? '⭐' : '☆';
                            }
                            
                            // Создаем SEO URL из slug или fallback на старый URL
                            if (!empty($property['slug'])) {
                                $seo_url = createSeoUrl($property['slug']);
                            } else {
                                $seo_url = BASE_URL . '/property.php?id=' . $property['id'];
                            }
                            
                            // Получаем дополнительные данные
                            $type_info = getPropertyTypeLabel($property['type']);
                            $top_amenities = getTopAmenities($property['amenities']);
                            $special_features = getSpecialFeatures($property);
                            ?>
                            <div class="property-item">
                                <div class="property-thumbnail">
                                    <img src="<?php echo htmlspecialchars($main_image); ?>" 
                                         alt="<?php echo htmlspecialchars($property['name']); ?>"
                                         data-gde-onerror="this.src='<?php echo BASE_URL; ?>/images/housing-XyGvEj587Mc.jpg'">
                                </div>
                                
                                <div class="property-content">
                                    <div class="property-header">
                                        <h3 class="property-title">
                                            <a href="<?php echo htmlspecialchars($seo_url); ?>">
                                                <?php echo htmlspecialchars($property['name']); ?>
                                            </a>
                                        </h3>
                                        <div class="property-meta">
                                            <div class="property-stars"><?php echo $stars_html; ?></div>
                                            <div class="property-type-badge" style="background-color: <?php echo $type_info[1]; ?>">
                                                <?php echo $type_info[0]; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($property['name_en'])): ?>
                                    <div class="property-title-en">
                                        <?php echo htmlspecialchars($property['name_en']); ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="property-location">
                                        📍 <?php echo htmlspecialchars($property['city']); ?>
                                    </div>
                                    
                                    <div class="property-stats">
                                        <?php if ($property['rooms_total']): ?>
                                            <span class="stat-item">🏨 <?php echo $property['rooms_total']; ?> номеров</span>
                                        <?php endif; ?>
                                        <?php if ($property['opening_year']): ?>
                                            <span class="stat-item">📅 <?php echo $property['opening_year']; ?> г.</span>
                                        <?php endif; ?>
                                        <?php if ($property['distance_to_center']): ?>
                                            <span class="stat-item">📍 <?php echo $property['distance_to_center']; ?> км до центра</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (!empty($top_amenities)): ?>
                                    <div class="property-amenities">
                                        <?php foreach ($top_amenities as $amenity): ?>
                                            <span class="amenity-tag"><?php echo $amenity; ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($special_features)): ?>
                                    <div class="property-features">
                                        <?php foreach ($special_features as $feature): ?>
                                            <span class="feature-tag"><?php echo $feature; ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="property-description">
                                        <?php echo htmlspecialchars($property['short_description'] ?? ''); ?>
                                    </div>
                                </div>
                                
                                <div class="property-actions">
                                    <div class="property-price">
                                        <?php if ($property['price_from_rub']): ?>
                                            <div class="price-amount">от <?php echo number_format($property['price_from_rub'], 0, ',', ' '); ?> ₽</div>
                                            <div class="price-period">за ночь</div>
                                        <?php else: ?>
                                            <div class="price-request">Цена по запросу</div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="property-buttons">
                                        <?php if (isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in']): ?>
                                        <button class="property-btn btn-favorite favorite-btn" 
                                                data-property-id="<?php echo $property['id']; ?>"
                                                title="Добавить в избранное">
                                            ❤️ Добавить в избранное
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?php echo htmlspecialchars($seo_url); ?>" class="property-btn btn-primary">
                                            Подробнее
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Пагинация -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php
                            $query_params = $_GET;
                            unset($query_params['page']);
                            $base_url = BASE_URL . '/catalog.php?' . http_build_query($query_params);
                            $base_url = rtrim($base_url, '?');
                            ?>
                            
                            <?php if ($page > 1): ?>
                                <a href="<?php echo $base_url; ?><?php echo !empty($query_params) ? '&' : '?'; ?>page=<?php echo $page - 1; ?>" 
                                   class="pagination-link">← Предыдущая</a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <?php if ($i === $page): ?>
                                    <span class="pagination-current"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="<?php echo $base_url; ?><?php echo !empty($query_params) ? '&' : '?'; ?>page=<?php echo $i; ?>" 
                                       class="pagination-link"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="<?php echo $base_url; ?><?php echo !empty($query_params) ? '&' : '?'; ?>page=<?php echo $page + 1; ?>" 
                                   class="pagination-link">Следующая →</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>



<style>
/* Стили для каталога */
.page-header {
    text-align: center;
    margin: 40px 0;
}

/* Автодополнение */
.autocomplete-wrapper {
    position: relative;
}

.autocomplete-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e5e7eb;
    border-top: none;
    border-radius: 0 0 8px 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
}

.autocomplete-suggestion {
    padding: 12px 16px;
    cursor: pointer;
    border-bottom: 1px solid #f3f4f6;
    transition: background-color 0.2s;
}

.autocomplete-suggestion:hover,
.autocomplete-suggestion.active {
    background-color: #f8fafc;
}

.autocomplete-suggestion:last-child {
    border-bottom: none;
}

.autocomplete-suggestion.highlighted {
    background-color: #3b82f6;
    color: white;
}

.autocomplete-no-results {
    padding: 12px 16px;
    color: #6b7280;
    font-style: italic;
    text-align: center;
}

.page-header h1 {
    font-size: 2.5rem;
    color: #1f2937;
    margin-bottom: 10px;
}

.page-header p {
    font-size: 1.1rem;
    color: #6b7280;
}

/* Фильтры */
.catalog-filters {
    background: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 40px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.filters-form {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    align-items: end;
}

.filter-group {
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.filter-group label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}

.filter-group input,
.filter-group select {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.2s;
}

.filter-group input:focus,
.filter-group select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-actions {
    display: flex;
    gap: 10px;
}

.filter-actions .btn {
    padding: 12px 24px !important;
    font-size: 16px !important;
    border-radius: 8px !important;
}

.property-btn {
    padding: 14px 27px;
    border: none;
    border-radius: 12px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.property-btn.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.property-btn.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    transform: translateY(-1px);
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
    border: 2px solid #e5e7eb;
}

.btn-secondary:hover {
    background: #e5e7eb;
}

.btn-outline {
    background: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
    padding: 8px 16px;
    font-size: 14px;
}

.btn-outline:hover {
    background: #3b82f6;
    color: white;
}

.property-btn.btn-favorite {
    background: linear-gradient(135deg, #ec4899, #be185d);
    color: white;
    font-size: 21px;
    padding: 15px 27px;
    margin-bottom: 12px;
}

.property-btn.btn-favorite:hover {
    background: linear-gradient(135deg, #db2777, #9d174d);
    transform: translateY(-1px);
}

.property-btn.btn-favorite.is-favorite {
    background: linear-gradient(135deg, #10b981, #059669);
}

.property-btn.btn-favorite.is-favorite:hover {
    background: linear-gradient(135deg, #059669, #047857);
}

.property-buttons {
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 100%;
}

/* Список объектов */
.properties-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 40px;
}

.property-item {
    background: white;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.2s ease;
    display: flex;
    align-items: stretch;
    height: 300px;
}

.property-item:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.property-thumbnail {
    width: 250px;
    min-width: 250px;
    height: 250px;
    overflow: hidden;
    position: relative;
}

.property-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.property-item:hover .property-thumbnail img {
    transform: scale(1.05);
}

.property-content {
    flex: 1;
    padding: 12px 8px 12px 16px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    gap: 4px;
}

.property-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: -18px;
}

.property-title {
    margin: 0 16px 0 0;
    font-size: 22px;
    font-weight: 700;
    flex: 1;
    line-height: 1.2;
}

.property-title a {
    color: #1f2937;
    text-decoration: none;
    transition: color 0.3s ease;
}

.property-title a:hover {
    color: #3b82f6;
}

.property-title-en {
    font-size: 16px;
    font-style: italic;
    color: #6b7280;
    margin-top: -2px;
    margin-bottom: 4px;
    line-height: 1.2;
}

.property-stars {
    font-size: 14px;
    color: #fbbf24;
    white-space: nowrap;
}

.property-location {
    color: #6b7280;
    font-size: 11px;
    margin-bottom: 3px;
    display: flex;
    align-items: center;
}

.property-description {
    color: #4b5563;
    line-height: 1.3;
    font-size: 13px;
    flex: 1;
}

/* Новые элементы */
.property-meta {
    display: flex;
    align-items: center;
    gap: 8px;
}

.property-type-badge {
    font-size: 9px;
    padding: 2px 6px;
    border-radius: 4px;
    color: white;
    font-weight: 600;
    text-transform: uppercase;
}

.property-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-bottom: 3px;
}

.stat-item {
    font-size: 12px;
    color: #6b7280;
    background: #f3f4f6;
    padding: 3px 8px;
    border-radius: 4px;
    white-space: nowrap;
}

.property-amenities {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-bottom: 3px;
}

.amenity-tag {
    font-size: 11px;
    color: #059669;
    background: #ecfdf5;
    padding: 1px 5px;
    border-radius: 4px;
    border: 1px solid #d1fae5;
}

.property-features {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-bottom: 3px;
}

.feature-tag {
    font-size: 11px;
    color: #7c3aed;
    background: #f3e8ff;
    padding: 1px 5px;
    border-radius: 4px;
    border: 1px solid #e9d5ff;
}

.property-actions {
    width: 264px;
    min-width: 264px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border-left: 1px solid #e5e7eb;
}

.property-price {
    text-align: center;
}

.price-amount {
    font-size: 24px;
    font-weight: 700;
    color: #059669;
    display: block;
    margin-bottom: 4px;
}

.price-period {
    font-size: 16px;
    color: #6b7280;
}

.price-request {
    font-size: 14px;
    color: #6b7280;
    font-style: italic;
}

/* Пагинация */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin: 40px 0;
}

.pagination-link,
.pagination-current {
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
}

.pagination-link {
    background: white;
    color: #374151;
    border: 2px solid #e5e7eb;
}

.pagination-link:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.pagination-current {
    background: #3b82f6;
    color: white;
    border: 2px solid #3b82f6;
}

/* Нет результатов */
.no-results {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
}

.no-results-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.no-results h3 {
    font-size: 1.5rem;
    color: #374151;
    margin-bottom: 10px;
}

.no-results a {
    color: #3b82f6;
    text-decoration: none;
}

.no-results a:hover {
    text-decoration: underline;
}

/* Адаптивность */
@media (max-width: 768px) {
    .filters-form {
        grid-template-columns: minmax(0, 1fr);
    }
    
    .filter-actions {
        grid-column: 1;
        justify-content: stretch;
    }
    
    .filter-actions .btn {
        flex: 1;
        padding: 12px 24px !important;
        font-size: 16px !important;
        border-radius: 8px !important;
    }
    
    .property-item {
        flex-direction: column;
        min-height: auto;
    }
    
    .property-thumbnail {
        width: 100%;
        height: 200px;
    }
    
    .property-actions {
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        border-left: none;
        border-top: 1px solid #e5e7eb;
    }
    
    .pagination {
        flex-wrap: wrap;
    }
}

@media (max-width: 480px) {
    .filter-actions .btn {
        min-width: 0;
        padding: 12px 10px !important;
    }
    .property-thumbnail {
        height: 160px;
    }
    
    .property-content {
        padding: 16px;
    }
    
    .property-actions {
        padding: 16px;
        flex-direction: column;
        gap: 12px;
    }
    
    .property-title {
        font-size: 1.1rem;
    }
}
</style>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
// Автодополнение
class Autocomplete {
    constructor(input, suggestionsContainer) {
        this.input = input;
        this.suggestionsContainer = suggestionsContainer;
        this.type = input.dataset.autocomplete;
        this.currentFocus = -1;
        this.suggestions = [];
        this.debounceTimer = null;
        
        this.init();
    }
    
    init() {
        this.input.addEventListener('input', (e) => {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.handleInput(e.target.value);
            }, 300);
        });
        
        this.input.addEventListener('keydown', (e) => {
            this.handleKeydown(e);
        });
        
        this.input.addEventListener('blur', (e) => {
            // Задержка для обработки клика по предложению
            setTimeout(() => {
                this.hideSuggestions();
            }, 150);
        });
        
        document.addEventListener('click', (e) => {
            if (!this.input.contains(e.target) && !this.suggestionsContainer.contains(e.target)) {
                this.hideSuggestions();
            }
        });
    }
    
    async handleInput(value) {
        if (value.length < 2) {
            this.hideSuggestions();
            return;
        }
        
        try {
            const response = await fetch(`<?php echo BASE_URL; ?>/api/autocomplete.php?type=${this.type}&q=${encodeURIComponent(value)}`);
            const suggestions = await response.json();
            this.showSuggestions(suggestions);
        } catch (error) {
            console.error('Autocomplete error:', error);
            this.hideSuggestions();
        }
    }
    
    showSuggestions(suggestions) {
        this.suggestions = suggestions;
        this.currentFocus = -1;
        
        if (suggestions.length === 0) {
            this.suggestionsContainer.innerHTML = '<div class="autocomplete-no-results">Ничего не найдено</div>';
            this.suggestionsContainer.style.display = 'block';
            return;
        }
        
        const html = suggestions.map((suggestion, index) => 
            `<div class="autocomplete-suggestion" data-index="${index}" data-value="${gdeEscapeHtml(suggestion.value)}">
                ${gdeEscapeHtml(suggestion.label)}
            </div>`
        ).join('');
        
        this.suggestionsContainer.innerHTML = html;
        this.suggestionsContainer.style.display = 'block';
        
        // Добавляем обработчики клика
        this.suggestionsContainer.querySelectorAll('.autocomplete-suggestion').forEach(item => {
            item.addEventListener('click', (e) => {
                this.selectSuggestion(e.target.dataset.value);
            });
        });
    }
    
    hideSuggestions() {
        this.suggestionsContainer.style.display = 'none';
        this.currentFocus = -1;
    }
    
    selectSuggestion(value) {
        this.input.value = value;
        this.hideSuggestions();
        this.input.focus();
    }
    
    handleKeydown(e) {
        const suggestions = this.suggestionsContainer.querySelectorAll('.autocomplete-suggestion');
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            this.currentFocus++;
            if (this.currentFocus >= suggestions.length) this.currentFocus = 0;
            this.setActive(suggestions);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            this.currentFocus--;
            if (this.currentFocus < 0) this.currentFocus = suggestions.length - 1;
            this.setActive(suggestions);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (this.currentFocus > -1 && suggestions[this.currentFocus]) {
                this.selectSuggestion(suggestions[this.currentFocus].dataset.value);
            }
        } else if (e.key === 'Escape') {
            this.hideSuggestions();
        }
    }
    
    setActive(suggestions) {
        suggestions.forEach((suggestion, index) => {
            suggestion.classList.toggle('highlighted', index === this.currentFocus);
        });
    }
}

// Инициализация автодополнения
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const nameSuggestions = document.getElementById('name-suggestions');
    const cityInput = document.getElementById('city');
    const citySuggestions = document.getElementById('city-suggestions');
    
    if (nameInput && nameSuggestions) {
        new Autocomplete(nameInput, nameSuggestions);
    }
    
    if (cityInput && citySuggestions) {
        new Autocomplete(cityInput, citySuggestions);
    }
    
    // Инициализация кнопок избранного
    // Favorite indicators are loaded once by the shared read-only script.
});

// Функция для показа уведомлений
function showNotification(message, type = 'success') {
    // Удаляем существующие уведомления
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Создаем новое уведомление
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    
    // Стили для уведомления
    const backgroundColor = type === 'success' ? '#48bb78' : '#f56565';
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${backgroundColor};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-weight: 500;
        max-width: 300px;
        word-wrap: break-word;
        animation: slideIn 0.3s ease-out;
    `;
    
    // Добавляем CSS анимацию, если её еще нет
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Добавляем уведомление на страницу
    document.body.appendChild(notification);
    
    // Автоматически удаляем уведомление через 3 секунды
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 3000);
}
</script>

<?php include '../includes/footer.php'; ?>
