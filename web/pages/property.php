<?php
require_once __DIR__ . '/../includes/security.php';
require_once dirname(__DIR__) . '/includes/config.php';

// Получение ID объекта по slug или по старому ID
$property_id = null;
$property = null;

try {
    $pdo = getDBConnection();
    
    if (isset($_GET['slug'])) {
        // Поиск по slug
        $slug = $_GET['slug'];
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE slug = ? AND status = 'active'");
        $stmt->execute([$slug]);
        $property = $stmt->fetch(PDO::FETCH_ASSOC);
    } elseif (isset($_GET['id'])) {
        // Поиск по старому ID (для совместимости)
        $property_id = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND status = 'active'");
        $stmt->execute([$property_id]);
        $property = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    if (!$property) {
        gde_deny('Объект не найден или больше не доступен в каталоге.',404);
    }
    
    $property_id = $property['id'];
    $sourceNotes=json_decode($property['source_notes']??'null',true)?:[];
    
    // Получение изображений
    $stmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ? ORDER BY sort_order");
    $stmt->execute([$property_id]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Получение отзывов
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE property_id = ?");
    $stmt->execute([$property_id]);
    $review_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $avg_rating = $review_data['avg_rating'] ? round($review_data['avg_rating'], 1) : 0;
    $total_reviews = $review_data['total_reviews'] ?: 0;
    
    // Проверка, находится ли отель в избранном у текущего гостя
    $is_favorite = false;
    if (isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in']) {
        $stmt = $pdo->prepare("SELECT id FROM favorites WHERE guest_id = ? AND property_id = ?");
        $stmt->execute([$_SESSION['guest_id'], $property_id]);
        $is_favorite = $stmt->fetch() ? true : false;
    }
    
    // Получение данных блока 10 из property_blocks
    $stmt = $pdo->prepare("SELECT block_data FROM property_blocks WHERE property_id = ? AND block_number = 10");
    $stmt->execute([$property_id]);
    $block10_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($block10_data) {
        $block10 = json_decode($block10_data['block_data'], true);
        // Переопределяем данные блока 10 из property_blocks
        $property['checkin_checkout'] = $block10['checkin_checkout'] ?? '';
        $property['early_late_policy'] = $block10['early_late_policy'] ?? '';
        $property['children_extra_beds'] = $block10['children_extra_beds'] ?? '';
        $property['pets_policy'] = $block10['pets_policy'] ?? '';
        $property['guest_documents'] = $block10['guest_documents'] ?? '';
        $property['deposits_fees'] = $block10['deposits_fees'] ?? '';
        
        // Для cancellation_prepayment используем данные из блока
        if (isset($block10['cancellation_prepayment'])) {
            $cancellation_prepayment = $block10['cancellation_prepayment'];
        } else {
            $cancellation_prepayment = json_decode($property['cancellation_prepayment'] ?: '[]', true);
        }
    } else {
        $cancellation_prepayment = json_decode($property['cancellation_prepayment'] ?: '[]', true);
    }

    // Декодирование JSON полей
    $amenities = json_decode($property['amenities'] ?: '[]', true);
    $phones = json_decode($property['phones'] ?: '[]', true);
    $emails = json_decode($property['emails'] ?: '[]', true);
    $messengers = json_decode($property['messengers'] ?: '[]', true);
    $socials = json_decode($property['socials'] ?: '[]', true);
    $poi_list = json_decode($property['poi_list'] ?: '[]', true);
    $nearby_list = json_decode($property['nearby_list'] ?: '[]', true);
    $parking_data = json_decode($property['parking_data'] ?: '[]', true);
    $room_categories = json_decode($property['room_categories'] ?: '[]', true);
    $outlets = json_decode($property['outlets'] ?: '[]', true);
    $breakfast = json_decode($property['breakfast'] ?: '[]', true);
    $room_service = json_decode($property['room_service'] ?: '[]', true);
    // Получение данных блока 8 из property_blocks
    $stmt = $pdo->prepare("SELECT block_data FROM property_blocks WHERE property_id = ? AND block_number = 8");
    $stmt->execute([$property_id]);
    $block8_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $services_infrastructure = [];
    if ($block8_data && $block8_data['block_data']) {
        $block8 = json_decode($block8_data['block_data'], true);
        // Если есть новая структура с полными данными
        if (isset($block8['services'])) {
            $services_infrastructure = $block8['services'];
        } else {
            // Fallback к старым данным из properties
            $services_infrastructure = json_decode($property['services_infrastructure'] ?: '[]', true);
        }
    } else {
        // Fallback к старым данным если блок 8 пустой
        $services_infrastructure = json_decode($property['services_infrastructure'] ?: '[]', true);
    }
    $gallery = json_decode($property['gallery'] ?: '[]', true);
    $payment_methods = json_decode($property['payment_methods'] ?: '[]', true);
    
} catch(PDOException $e) {
    die("Ошибка: " . 'Ошибка обработки данных');
}

// Переводы для категорий услуг
$service_categories = [
    'wellness' => 'Велнес и здоровье',
    'business' => 'Бизнес-услуги',
    'entertainment' => 'Развлечения',
    'transport' => 'Транспорт'
];

// Переводы для услуг
$service_translations = [
    'spa' => 'СПА-центр',
    'fitness' => 'Фитнес-зал',
    'sauna' => 'Сауна',
    'massage' => 'Массаж',
    'conference_rooms' => 'Конференц-залы',
    'business_center' => 'Бизнес-центр',
    'meeting_rooms' => 'Переговорные комнаты',
    'presentation_equipment' => 'Презентационное оборудование',
    'casino' => 'Казино',
    'night_club' => 'Ночной клуб',
    'live_music' => 'Живая музыка',
    'airport_shuttle' => 'Трансфер в аэропорт',
    'car_rental' => 'Прокат автомобилей',
    'taxi_service' => 'Такси'
];

// Переводы для типов заведений
$outlet_types = [
    'restaurant' => 'Ресторан',
    'bar' => 'Бар',
    'cafe' => 'Кафе',
    'lounge' => 'Лаунж',
    'buffet' => 'Буфет',
    'snack_bar' => 'Снек-бар'
];

// Переводы для политик отмены
$cancellation_types = [
    'free_cancellation' => 'Бесплатная отмена',
    'partial_refund' => 'Частичный возврат',
    'prepayment' => 'Предоплата',
    'no_refund' => 'Без возврата'
];

// Переводы для типов парковки
$parking_types = [
    'valet' => 'С парковщиком',
    'self' => 'Самостоятельная',
    'underground' => 'Подземная',
    'covered' => 'Крытая',
    'street' => 'Уличная'
];

// Переводы для типов объектов
$property_types = [
    'hotel' => 'Отель',
    'apartment' => 'Апартаменты',
    'guesthouse' => 'Гостевой дом',
    'hostel' => 'Хостел',
    'villa' => 'Вилла',
    'cottage' => 'Коттедж',
    'resort' => 'Курорт'
];

// Переводы для статусов
$status_translations = [
    'active' => 'Активный',
    'inactive' => 'Неактивный',
    'pending' => 'На модерации',
    'blocked' => 'Заблокирован'
];

// Переводы для типов завтраков
$breakfast_types = [
    'buffet' => 'Шведский стол',
    'continental' => 'Континентальный',
    'american' => 'Американский',
    'english' => 'Английский',
    'asian' => 'Азиатский',
    'vegetarian' => 'Вегетарианский',
    'a_la_carte' => 'По меню'
];

// Переводы для типов кейтеринга
$catering_types = [
    'buffet' => 'Фуршет',
    'served_dinner' => 'Банкет с обслуживанием',
    'cocktail' => 'Коктейль',
    'coffee_break' => 'Кофе-брейк',
    'bbq' => 'Барбекю',
    'picnic' => 'Пикник'
];

// Переводы для типов налогов
$tax_types = [
    'city_tax' => 'Городской налог',
    'tourist_tax' => 'Туристический сбор',
    'resort_fee' => 'Курортный сбор',
    'vat' => 'НДС',
    'service_charge' => 'Сервисный сбор'
];

// Переводы для мессенджеров
$messenger_types = [
    'whatsapp' => 'WhatsApp',
    'telegram' => 'Telegram',
    'viber' => 'Viber',
    'wechat' => 'WeChat',
    'facebook' => 'Facebook Messenger',
    'instagram' => 'Instagram Direct'
];

// Переводы для социальных сетей
$social_types = [
    'instagram' => 'Instagram',
    'facebook' => 'Facebook',
    'vk' => 'ВКонтакте',
    'twitter' => 'Twitter',
    'youtube' => 'YouTube',
    'tiktok' => 'TikTok',
    'linkedin' => 'LinkedIn'
];

// Функция для перевода любого термина
function translate($term, $dictionary) {
    return $dictionary[$term] ?? ucfirst(str_replace('_', ' ', $term));
}

// Маппинг удобств на иконки и названия
$amenity_icons = [
    'wifi' => ['icon' => 'wifi', 'name' => 'Wi-Fi'],
    'air_conditioning' => ['icon' => 'snowflake', 'name' => 'Кондиционер'],
    'minibar' => ['icon' => 'glass-martini', 'name' => 'Минибар'],
    'safe' => ['icon' => 'lock', 'name' => 'Сейф'],
    'tv' => ['icon' => 'tv', 'name' => 'Телевизор'],
    'telephone' => ['icon' => 'phone', 'name' => 'Телефон'],
    'room_service' => ['icon' => 'concierge-bell', 'name' => 'Обслуживание номеров'],
    'laundry' => ['icon' => 'tshirt', 'name' => 'Прачечная'],
    'concierge' => ['icon' => 'user-tie', 'name' => 'Консьерж'],
    'spa' => ['icon' => 'spa', 'name' => 'СПА'],
    'fitness' => ['icon' => 'dumbbell', 'name' => 'Фитнес-центр'],
    'pool' => ['icon' => 'swimming-pool', 'name' => 'Бассейн'],
    'restaurant' => ['icon' => 'utensils', 'name' => 'Ресторан'],
    'bar' => ['icon' => 'glass-cheers', 'name' => 'Бар'],
    'parking' => ['icon' => 'parking', 'name' => 'Парковка'],
    'airport_shuttle' => ['icon' => 'shuttle-van', 'name' => 'Трансфер'],
    'kitchen' => ['icon' => 'kitchen-set', 'name' => 'Кухня'],
    'washing_machine' => ['icon' => 'soap', 'name' => 'Стиральная машина'],
    'dishwasher' => ['icon' => 'sink', 'name' => 'Посудомоечная машина'],
    'iron' => ['icon' => 'iron', 'name' => 'Утюг'],
    'hair_dryer' => ['icon' => 'wind', 'name' => 'Фен'],
    'elevator' => ['icon' => 'elevator', 'name' => 'Лифт'],
    'security' => ['icon' => 'shield-alt', 'name' => 'Охрана'],
    'shared_kitchen' => ['icon' => 'utensils', 'name' => 'Общая кухня'],
    'common_area' => ['icon' => 'couch', 'name' => 'Общая зона'],
    'garden' => ['icon' => 'tree', 'name' => 'Сад'],
    'library' => ['icon' => 'book', 'name' => 'Библиотека'],
    'bicycle_rental' => ['icon' => 'bicycle', 'name' => 'Прокат велосипедов'],
    'tour_assistance' => ['icon' => 'map-marked-alt', 'name' => 'Помощь с экскурсиями'],
    'luggage_storage' => ['icon' => 'suitcase', 'name' => 'Камера хранения']
];

// Маппинг способов оплаты
$payment_icons = [
    'cash' => ['icon' => '💵', 'name' => 'Наличные'],
    'card_mir' => ['icon' => '💳', 'name' => 'Карта МИР'],
    'card_visa' => ['icon' => '💳', 'name' => 'Visa'],
    'card_mastercard' => ['icon' => '💳', 'name' => 'Mastercard'],
    'sbp' => ['icon' => '📱', 'name' => 'СБП'],
    'bank_transfer' => ['icon' => '🏦', 'name' => 'Безналичный расчёт'],
    'qr' => ['icon' => '📱', 'name' => 'QR-код']
];
// Устанавливаем заголовок страницы
$page_title = htmlspecialchars($property['name']) . ' - ' . htmlspecialchars($property['city']) . ' | ГдеОстаться.ру';

// Подключаем header
require_once dirname(__DIR__) . '/includes/header.php';
?>

    
    
    <link rel="stylesheet" href="/css/favorite-btn-fix.css?v=<?php echo time(); ?>">
    <style>
        /* Анимации */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Уникальные стили для страницы property */
        .property-page-content {
            animation: fadeInUp 0.8s ease;
            font-family: 'Montserrat', sans-serif;
        }
        
        /* Сетка без Bootstrap */
        .property-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 20px 0 20px;
        }
        
        .property-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
            align-items: flex-start;
        }
        
        .property-col-lg-8 {
            flex: 0 0 66.666667%;
            max-width: 66.666667%;
            padding: 0 15px;
        }
        
        .property-col-lg-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
            padding: 0 15px;
            position: relative;
        }
        
        .property-col-md-8, .property-col-md-4, .property-col-md-6, .property-col-md-3, .property-col-6 {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 0 15px;
        }
        
        @media (min-width: 768px) {
            .property-col-md-8 { flex: 0 0 66.666667%; max-width: 66.666667%; }
            .property-col-md-4 { flex: 0 0 33.333333%; max-width: 33.333333%; }
            .property-col-md-6 { flex: 0 0 50%; max-width: 50%; }
            .property-col-md-3 { flex: 0 0 25%; max-width: 25%; }
            .property-col-6 { flex: 0 0 50%; max-width: 50%; }
        }
        
        /* Утилиты */
        .property-text-center { text-align: center; }
        .property-text-muted { 
            color: #6c757d !important; 
            font-size: 0.95rem !important;
            font-weight: 400 !important;
        }
        .property-mb-0 { margin-bottom: 0 !important; }
        .property-mb-1 { margin-bottom: 0.25rem !important; }
        .property-mb-2 { margin-bottom: 0.5rem !important; }
        .property-mb-3 { margin-bottom: 1rem !important; }
        .property-mb-4 { margin-bottom: 1.5rem !important; }
        .property-mt-2 { margin-top: 0.5rem !important; }
        .property-mt-3 { margin-top: 1rem !important; }
        .property-mt-4 { margin-top: 1.5rem !important; }
        .property-ms-2 { margin-left: 0.5rem; }
        .property-me-2 { margin-right: 0.5rem; }
        .property-p-3 { padding: 1rem; }
        .property-flex { display: flex; }
        .property-align-center { align-items: center; }
        .property-align-end { align-items: flex-end; }
        .property-justify-between { justify-content: space-between; }
        
        /* Кнопки */
        .property-btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .property-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .property-btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .property-btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            box-shadow: 0 5px 20px rgba(52, 152, 219, 0.3);
            transition: all 0.3s ease;
        }
        
        .property-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
        }
        
        /* Улучшенные стили для кнопки "наверх" */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .back-to-top:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        
        .back-to-top:active {
            transform: translateY(-2px) scale(1.05);
        }
        
        .back-to-top::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 12px;
            height: 12px;
            border-top: 3px solid white;
            border-right: 3px solid white;
            transform: translate(-50%, -30%) rotate(-45deg);
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover::before {
            transform: translate(-50%, -35%) rotate(-45deg);
        }
        
        .property-btn-light {
            background-color: white;
            color: #2c3e50;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .property-btn-light:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .property-btn-lg {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }
        
        /* Стили для кнопки избранного перенесены в отдельный CSS файл */
        
        .property-w-100 { width: 100%; }
        
        /* Дополнительные стили */
        .property-lead { font-size: 1.25rem; font-weight: 300; }
        .property-h4 { font-size: 1.5rem; font-weight: 500; margin-bottom: 1rem; }
        .property-h5 { font-size: 1.25rem; font-weight: 500; margin-bottom: 0.5rem; }
        .property-border { border: 1px solid #dee2e6; }
        .property-rounded { border-radius: 0.25rem; }
        .property-bg-light { background-color: #f8f9fa; }
        .property-text-primary { color: #007bff; }
        .property-text-warning { color: #ffc107; }
        .property-fixed { position: fixed; }
        .property-rounded-circle { border-radius: 50%; }
        .property-bottom-0 { bottom: 0; }
        .property-end-0 { right: 0; }
        .property-m-4 { margin: 1.5rem; }
        
        .property-hero-section {
            position: relative;
            height: 500px;
            overflow: hidden;
            background: #2c3e50;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            margin: 0 0 20px 0;
        }
        
        .property-hero-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .property-hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.7) 100%);
            display: flex;
            align-items: flex-end;
            padding: 3rem;
        }
        
        .property-detail-header {
            color: white;
            width: 100%;
        }
        
        .property-detail-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .property-detail-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .property-rating-badge {
            background: var(--success-color);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .property-info-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 
                0 10px 40px rgba(0,0,0,0.08),
                0 2px 8px rgba(0,0,0,0.04),
                inset 0 1px 0 rgba(255,255,255,0.9);
            margin-top: 2rem;
            margin-bottom: 2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0,0,0,0.06);
            position: relative;
            overflow: hidden;
        }

        .property-info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #2ecc71, #f39c12, #e74c3c);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .property-info-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 
                0 20px 60px rgba(0,0,0,0.15),
                0 8px 20px rgba(0,0,0,0.08),
                inset 0 1px 0 rgba(255,255,255,0.9);
            border-color: rgba(52, 152, 219, 0.4);
        }

        .property-info-card:hover::before {
            opacity: 1;
        }
        
        /* Enhanced Typography for Info Cards */
        .property-info-card,
        .info-card {
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
            line-height: 1.6 !important;
        }
        
        .property-info-card h3,
        .info-card h3 {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            color: #2c3e50 !important;
            margin-bottom: 1.5rem !important;
            letter-spacing: -0.02em !important;
        }
        
        .property-info-card h4,
        .info-card h4 {
            font-size: 1.3rem !important;
            font-weight: 700 !important;
            color: #2c3e50 !important;
            margin-bottom: 1.25rem !important;
            letter-spacing: -0.01em !important;
        }
        
        .property-info-card h5,
        .info-card h5 {
            font-size: 1.15rem !important;
            font-weight: 600 !important;
            color: #34495e !important;
            margin-bottom: 1rem !important;
            margin-top: 1.5rem !important;
        }
        
        .property-info-card h6,
        .info-card h6 {
            font-size: 1.05rem !important;
            font-weight: 600 !important;
            color: #34495e !important;
            margin-bottom: 0.75rem !important;
            margin-top: 1.25rem !important;
        }
        
        .property-info-card p,
        .info-card p {
            font-size: 1rem !important;
            font-weight: 400 !important;
            color: #495057 !important;
            line-height: 1.7 !important;
            margin-bottom: 1rem !important;
        }
        
        .property-info-card li,
        .info-card li {
            font-size: 1rem !important;
            font-weight: 400 !important;
            color: #495057 !important;
            line-height: 1.6 !important;
            margin-bottom: 0.5rem !important;
        }
        
        .property-info-card small,
        .info-card small {
            font-size: 0.9rem !important;
            font-weight: 400 !important;
            color: #6c757d !important;
            line-height: 1.5 !important;
        }
        
        .property-info-card strong,
        .info-card strong {
            font-weight: 600 !important;
            color: #2c3e50 !important;
        }
        
        .property-info-card .text-muted,
        .property-info-card .property-text-muted {
            color: #6c757d !important;
            font-size: 0.95rem !important;
            font-weight: 400 !important;
        }
        
        /* Override any Bootstrap or other conflicting styles */
        .property-info-card *,
        .property-info-card h1,
        .property-info-card h2,
        .property-info-card h3,
        .property-info-card h4,
        .property-info-card h5,
        .property-info-card h6,
        .property-info-card p,
        .property-info-card div,
        .property-info-card span,
        .property-info-card li,
        .info-card *,
        .info-card h1,
        .info-card h2,
        .info-card h3,
        .info-card h4,
        .info-card h5,
        .info-card h6,
        .info-card p,
        .info-card div,
        .info-card span,
        .info-card li {
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        }
        
        .property-info-card .mb-0,
        .property-info-card .property-mb-0 {
            margin-bottom: 0 !important;
        }
        
        .property-info-card .mt-2,
        .property-info-card .property-mt-2 {
            margin-top: 0.5rem !important;
        }
        
        .property-info-card .mt-3,
        .property-info-card .property-mt-3 {
            margin-top: 1rem !important;
        }
        
        .property-info-card .text-center,
        .property-info-card .property-text-center {
            text-align: center !important;
        }
        
        /* Section titles with icons */
        .property-section-title {
            font-size: 1.4rem !important;
            font-weight: 700 !important;
            color: #2c3e50 !important;
            margin-bottom: 1.5rem !important;
            display: flex;
            align-items: center;
            letter-spacing: -0.02em;
        }
        
        .property-section-title i {
            font-size: 1.3rem;
            margin-right: 0.75rem;
            color: #3498db;
        }
        
        /* Sidebar titles */
        .property-sidebar-title {
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            color: #2c3e50 !important;
            margin-bottom: 1.5rem !important;
        }
        
        .property-sidebar-subtitle {
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            color: #34495e !important;
            margin-bottom: 1rem !important;
        }
        
        /* Policy sections */
        .property-policy-section h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
        }
        
        .property-policy-section h5 i {
            font-size: 1rem;
            margin-right: 0.5rem;
            color: #3498db;
        }
        
        .property-policy-section p {
            font-size: 1rem;
            color: #495057;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        /* Amenities and features lists */
        .property-info-card ul {
            padding-left: 0;
            list-style: none;
        }
        
        .property-info-card ul li {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 0.5rem;
            font-size: 1rem;
            color: #495057;
        }
        
        .property-info-card ul li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: 600;
        }
        
        /* Price and numeric values */
        .property-price {
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            color: #e74c3c !important;
        }
        
        .property-highlight {
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            color: #2c3e50 !important;
        }
        
        /* Specific section improvements */
        .property-sidebar-section {
            margin-bottom: 2rem;
        }
        
        .property-sidebar-section p {
            font-size: 1rem;
            color: #495057;
            line-height: 1.6;
            margin-bottom: 0.75rem;
        }
        
        .property-sidebar-section .badge {
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5rem 0.75rem;
        }
        
        /* Room categories and amenities */
        .property-room-category {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #3498db;
        }
        
        .property-room-category h6 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.75rem;
        }
        
        .property-room-category p {
            font-size: 0.95rem;
            color: #495057;
            line-height: 1.6;
            margin-bottom: 0.5rem;
        }
        
        /* Amenity lists */
        .property-amenity-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.5rem;
            margin: 1rem 0;
        }
        
        .property-amenity-item {
            font-size: 0.95rem;
            color: #495057;
            padding: 0.25rem 0;
            display: flex;
            align-items: center;
        }
        
        .property-amenity-item::before {
            content: '•';
            color: #28a745;
            font-weight: bold;
            margin-right: 0.5rem;
        }
        
        /* Payment and pricing info */
        .property-payment-info {
            background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
            border-radius: 8px;
            padding: 1.25rem;
            border-left: 4px solid #e74c3c;
            margin: 1rem 0;
        }
        
        .property-payment-info h6 {
            color: #e74c3c;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .property-payment-info p {
            font-size: 1rem;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        /* Contact info improvements */
        .property-contact-info {
            background: linear-gradient(135deg, #f0f8ff 0%, #ffffff 100%);
            border-radius: 8px;
            padding: 1.25rem;
            border-left: 4px solid #3498db;
            margin: 1rem 0;
        }
        
        /* Better spacing for content */
        .property-info-card > *:last-child {
            margin-bottom: 0;
        }
        
        .property-info-card > *:first-child {
            margin-top: 0;
        }
        
        /* FINAL OVERRIDE - Maximum specificity for typography */
        body .property-info-card h3.property-section-title,
        body .info-card h3 {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            color: #2c3e50 !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        body .property-info-card h4.property-sidebar-title,
        body .info-card h4 {
            font-size: 1.3rem !important;
            font-weight: 700 !important;
            color: #2c3e50 !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        body .property-info-card h5,
        body .info-card h5 {
            font-size: 1.15rem !important;
            font-weight: 600 !important;
            color: #34495e !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        body .property-info-card h6,
        body .info-card h6 {
            font-size: 1.05rem !important;
            font-weight: 600 !important;
            color: #34495e !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        body .property-info-card p,
        body .info-card p {
            font-size: 1rem !important;
            font-weight: 400 !important;
            color: #495057 !important;
            line-height: 1.7 !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        body .property-info-card strong,
        body .info-card strong {
            font-weight: 600 !important;
            color: #2c3e50 !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        body .property-info-card .property-text-muted,
        body .property-info-card .text-muted,
        body .info-card .property-text-muted,
        body .info-card .text-muted {
            color: #6c757d !important;
            font-size: 0.95rem !important;
            font-weight: 400 !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        /* Special styling for lead paragraphs */
        body .info-card .property-lead {
            font-size: 1.1rem !important;
            font-weight: 500 !important;
            color: #34495e !important;
            line-height: 1.6 !important;
            margin-bottom: 1.5rem !important;
            font-family: 'Montserrat', sans-serif !important;
        }
        
        /* Left align text in "About Us" block */
        .info-card:has(h3 i.fa-info-circle) {
            text-align: left !important;
        }
        
        .info-card:has(h3 i.fa-info-circle) h3 {
            text-align: left !important;
            justify-content: flex-start !important;
        }
        
        .info-card:has(h3 i.fa-info-circle) p {
            text-align: left !important;
        }
        
        /* Minimal Info Section - NO ICONS */
        .minimal-info-section {
            background: #ffffff;
            border: 2px solid #f1f3f4;
            border-radius: 8px;
            padding: 2rem;
            transition: all 0.3s ease;
        }
        
        .minimal-info-section:hover {
            border-color: #e1e5e9;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        
        /* Minimal Title */
        .minimal-title {
            font-size: 1.4rem !important;
            font-weight: 600 !important;
            color: #1a1a1a !important;
            margin: 0 0 1.5rem 0 !important;
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif !important;
            letter-spacing: -0.02em;
            position: relative;
            padding-bottom: 0.75rem;
        }
        
        .minimal-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: #2c3e50;
        }
        
        /* Minimal Info Table */
        .minimal-info-table {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        /* Info Row */
        .info-row {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 1rem;
            align-items: start;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f8f9fa;
            transition: all 0.2s ease;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-row:hover {
            background: #fafbfc;
            margin: 0 -1rem;
            padding: 0.75rem 1rem;
            border-radius: 6px;
        }
        
        /* Info Key */
        .info-key {
            font-size: 0.95rem !important;
            font-weight: 500 !important;
            color: #4a5568 !important;
            font-family: 'Montserrat', sans-serif !important;
            line-height: 1.4;
            text-align: left;
        }
        
        /* Info Separator */
        .info-separator {
            font-size: 1rem;
            color: #cbd5e0;
            font-weight: 300;
            text-align: center;
            min-width: 20px;
        }
        
        /* Info Value */
        .info-value {
            font-size: 0.95rem !important;
            font-weight: 400 !important;
            color: #1a202c !important;
            font-family: 'Montserrat', sans-serif !important;
            line-height: 1.5;
            text-align: right;
        }
        
        /* Info Detail */
        .info-detail {
            font-size: 0.85rem !important;
            color: #718096 !important;
            font-weight: 400 !important;
            font-family: 'Montserrat', sans-serif !important;
            line-height: 1.4;
        }
        
        .info-detail.success {
            color: #38a169 !important;
            font-weight: 500 !important;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .minimal-info-section {
                padding: 1.5rem;
            }
            
            .info-row {
                grid-template-columns: 1fr;
                gap: 0.5rem;
                text-align: left;
            }
            
            .info-separator {
                display: none;
            }
            
            .info-value {
                text-align: left;
                font-weight: 500 !important;
                color: #2d3748 !important;
            }
            
            .info-key {
                font-size: 0.9rem !important;
                color: #718096 !important;
            }
        }
        
        @media (max-width: 480px) {
            .minimal-info-section {
                padding: 1.25rem;
            }
            
            .minimal-title {
                font-size: 1.25rem !important;
            }
        }
        
        .property-section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            padding-bottom: 1rem;
        }
        
        .property-section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            border-radius: 2px;
        }
        
        .property-section-title i {
            background: linear-gradient(135deg, #3498db, #2ecc71);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.8rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            filter: drop-shadow(0 2px 4px rgba(52, 152, 219, 0.3));
        }
        
        .property-amenity-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            background: #f8f9fa;
            border-radius: 12px;
            margin-bottom: 0.75rem;
            transition: all 0.3s ease;
            border: 1px solid transparent;
            font-weight: 500;
        }
        
        .property-amenity-item:hover {
            background: #3498db;
            color: white;
            transform: translateX(8px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
            border-color: #3498db;
        }
        
        .property-amenity-item i {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 8px;
            margin-right: 1rem;
            font-size: 1.1rem;
            color: #3498db;
            transition: all 0.3s ease;
        }
        
        .property-amenity-item:hover i {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .property-price-display {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(231, 76, 60, 0.3);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .property-price-sticky-wrapper {
            /* Removed sticky positioning */
        }
        
        .property-price-display::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(45deg);
        }
        
        .property-price-amount {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 3px 10px rgba(0,0,0,0.2);
            position: relative;
            z-index: 1;
        }
        
        .property-price-period {
            font-size: 1.2rem;
            opacity: 0.95;
            font-weight: 300;
            position: relative;
            z-index: 1;
        }
        
        .property-contact-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .property-contact-item:hover {
            background: var(--light-bg);
            transform: translateX(5px);
        }
        
        .property-contact-item i {
            width: 40px;
            height: 40px;
            background: var(--secondary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        
        .property-room-category {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .property-room-category:hover {
            border-color: var(--secondary-color);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
        }
        
        .property-badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        /* Hotel Gallery Styles */
        .hotel-gallery {
            margin-bottom: 2rem;
            position: relative;
            z-index: 1001 !important;
        }
        
        /* Page Layout Styles */
        .property-page-layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .property-main-content {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .property-left-content {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .property-right-sidebar {
            min-width: 0;
            height: fit-content;
        }
        
        /* Sidebar Card Styles */
        .property-sidebar-card {
            padding: 1.5rem !important;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: 1px solid #e9ecef;
        }
        
        .property-sidebar-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
        }
        
        .property-sidebar-section {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .property-sidebar-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .property-sidebar-subtitle {
            font-size: 0.9rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .property-sidebar-subtitle i {
            color: #3498db;
            margin-right: 0.5rem;
            width: 16px;
        }
        
        .property-sidebar-info {
            background: #fff3cd;
            padding: 0.75rem;
            border-radius: 8px;
            border-left: 3px solid #ffc107;
        }
        
        .property-sidebar-amount {
            font-weight: 700;
            color: #856404;
            font-size: 1rem;
        }
        
        .property-sidebar-note {
            display: block;
            color: #856404;
            opacity: 0.8;
            margin-top: 0.25rem;
        }
        
        .property-sidebar-text {
            font-size: 0.85rem;
            color: #6c757d;
            line-height: 1.4;
        }
        
        .property-payment-methods {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .property-payment-method {
            display: flex;
            align-items: center;
            padding: 0.5rem;
            background: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #e9ecef;
            transition: all 0.2s ease;
        }
        
        .property-payment-method:hover {
            background: #e9ecef;
            transform: translateX(2px);
        }
        
        .property-payment-method i {
            color: #3498db;
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
        }
        
        .property-payment-method span {
            font-size: 0.85rem;
            font-weight: 500;
            color: #495057;
        }
        
        /* Service Category Styles */
        .property-service-category {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 12px;
            padding: 1rem;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: fit-content;
        }
        
        .property-service-category::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #007bff, #0056b3);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .property-service-category:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,123,255,0.15);
            border-color: rgba(0, 123, 255, 0.3);
        }
        
        .property-service-category:hover::before {
            opacity: 1;
        }
        
        .property-service-category h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Dining Services Grid */
        .property-dining-services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            align-items: stretch;
        }
        
        @media (max-width: 768px) {
            .property-dining-services-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .property-dining-service-card {
            height: 100%;
        }
        
        .property-dining-service-card .property-service-category {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .property-dining-service-card .property-service-items {
            flex: 1;
        }
        
        /* Parking Sidebar Styles */
        .parking-info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        
        .parking-info-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 8px;
            border: 1px solid #e9ecef;
            transition: all 0.2s ease;
        }
        
        .parking-info-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,123,255,0.1);
            border-color: rgba(0, 123, 255, 0.2);
        }
        
        .parking-info-icon {
            font-size: 1.2rem;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            border-radius: 50%;
            flex-shrink: 0;
        }
        
        .parking-info-content {
            flex: 1;
        }
        
        .parking-info-label {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 0.2rem;
        }
        
        .parking-info-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .parking-features {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .parking-feature-item {
            font-size: 0.85rem;
            color: #495057;
            padding: 0.4rem 0;
            border-bottom: 1px solid rgba(0, 123, 255, 0.1);
        }
        
        .parking-feature-item:last-child {
            border-bottom: none;
        }
        
        .parking-free-badge {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            border: 1px solid #c3e6cb;
        }
        
        .parking-pricing {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .parking-price-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .parking-price-item:last-child {
            border-bottom: none;
        }
        
        .parking-price-label {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .parking-price-value {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }
        
        .parking-terms {
            background: #fff3cd;
            padding: 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            color: #856404;
            margin-top: 0.75rem;
            border-left: 3px solid #ffc107;
        }
        
        /* POI (Points of Interest) Sidebar Styles */
        .poi-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .poi-item {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1rem;
            transition: all 0.2s ease;
            border-left: 4px solid #007bff;
        }
        
        .poi-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,123,255,0.15);
            border-left-color: #0056b3;
        }
        
        .poi-header {
            margin-bottom: 0.75rem;
        }
        
        .poi-name {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .poi-type-badge {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            font-size: 0.7rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            align-self: flex-start;
        }
        
        .poi-title {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            line-height: 1.3;
        }
        
        .poi-details {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        
        .poi-detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
        }
        
        .poi-icon {
            font-size: 0.9rem;
            width: 20px;
            text-align: center;
            opacity: 0.8;
        }
        
        .poi-text {
            color: #6c757d;
            font-weight: 500;
        }
        
        /* Responsive adjustments for POI */
        @media (max-width: 768px) {
            .poi-item {
                padding: 0.75rem;
            }
            
            .poi-title {
                font-size: 0.85rem;
            }
            
            .poi-detail-item {
                font-size: 0.75rem;
            }
        }
        
        /* Policies Sidebar Styles */
        .policies-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .policy-item {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1rem;
            transition: all 0.2s ease;
            border-left: 4px solid #28a745;
        }
        
        .policy-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.15);
            border-left-color: #1e7e34;
        }
        
        .policy-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }
        
        .policy-icon {
            font-size: 1.1rem;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            color: white;
            border-radius: 50%;
            flex-shrink: 0;
        }
        
        .policy-title {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            line-height: 1.3;
        }
        
        .policy-content {
            padding-left: 2.5rem;
        }
        
        .policy-text {
            font-size: 0.8rem;
            color: #495057;
            line-height: 1.5;
            margin-bottom: 0.5rem;
        }
        
        .policy-text:last-child {
            margin-bottom: 0;
        }
        
        .policy-note {
            font-size: 0.75rem;
            color: #6c757d;
            background: #f8f9fa;
            padding: 0.5rem;
            border-radius: 6px;
            border-left: 3px solid #28a745;
            margin-top: 0.5rem;
            font-style: italic;
        }
        
        /* Different colors for different policy types */
        .policy-item:nth-child(1) { border-left-color: #007bff; }
        .policy-item:nth-child(1) .policy-icon { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); }
        .policy-item:nth-child(1):hover { box-shadow: 0 3px 10px rgba(0, 123, 255, 0.15); border-left-color: #0056b3; }
        
        .policy-item:nth-child(2) { border-left-color: #fd7e14; }
        .policy-item:nth-child(2) .policy-icon { background: linear-gradient(135deg, #fd7e14 0%, #e55a00 100%); }
        .policy-item:nth-child(2):hover { box-shadow: 0 3px 10px rgba(253, 126, 20, 0.15); border-left-color: #e55a00; }
        
        .policy-item:nth-child(3) { border-left-color: #6f42c1; }
        .policy-item:nth-child(3) .policy-icon { background: linear-gradient(135deg, #6f42c1 0%, #5a2d91 100%); }
        .policy-item:nth-child(3):hover { box-shadow: 0 3px 10px rgba(111, 66, 193, 0.15); border-left-color: #5a2d91; }
        
        .policy-item:nth-child(4) { border-left-color: #20c997; }
        .policy-item:nth-child(4) .policy-icon { background: linear-gradient(135deg, #20c997 0%, #1aa179 100%); }
        .policy-item:nth-child(4):hover { box-shadow: 0 3px 10px rgba(32, 201, 151, 0.15); border-left-color: #1aa179; }
        
        .policy-item:nth-child(5) { border-left-color: #dc3545; }
        .policy-item:nth-child(5) .policy-icon { background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); }
        .policy-item:nth-child(5):hover { box-shadow: 0 3px 10px rgba(220, 53, 69, 0.15); border-left-color: #b02a37; }
        
        .policy-item:nth-child(6) { border-left-color: #ffc107; }
        .policy-item:nth-child(6) .policy-icon { background: linear-gradient(135deg, #ffc107 0%, #d39e00 100%); }
        .policy-item:nth-child(6):hover { box-shadow: 0 3px 10px rgba(255, 193, 7, 0.15); border-left-color: #d39e00; }
        
        /* Responsive adjustments for Policies */
        @media (max-width: 768px) {
            .policy-item {
                padding: 0.75rem;
            }
            
            .policy-title {
                font-size: 0.85rem;
            }
            
            .policy-text {
                font-size: 0.75rem;
            }
            
            .policy-content {
                padding-left: 2rem;
            }
        }
        
        /* Nearby Places Sidebar Styles */
        .nearby-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .nearby-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1rem;
            transition: all 0.2s ease;
            border-left: 4px solid #17a2b8;
        }
        
        .nearby-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(23, 162, 184, 0.15);
            border-left-color: #138496;
        }
        
        .nearby-content {
            flex: 1;
            margin-right: 1rem;
        }
        
        .nearby-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }
        
        .nearby-details {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }
        
        .nearby-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
        }
        
        .nearby-icon {
            font-size: 0.8rem;
            width: 16px;
            text-align: center;
            opacity: 0.8;
        }
        
        .nearby-text {
            color: #6c757d;
            font-weight: 500;
        }
        
        .nearby-distance {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1976d2;
            padding: 0.4rem 0.6rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.8rem;
            white-space: nowrap;
            border: 1px solid #bbdefb;
            transition: all 0.2s ease;
        }
        
        .nearby-item:hover .nearby-distance {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
            transform: scale(1.05);
        }
        
        /* Different colors for nearby items */
        .nearby-item:nth-child(odd) { border-left-color: #17a2b8; }
        .nearby-item:nth-child(even) { border-left-color: #6f42c1; }
        
        .nearby-item:nth-child(odd):hover { 
            box-shadow: 0 3px 10px rgba(23, 162, 184, 0.15); 
            border-left-color: #138496; 
        }
        
        .nearby-item:nth-child(even):hover { 
            box-shadow: 0 3px 10px rgba(111, 66, 193, 0.15); 
            border-left-color: #5a2d91; 
        }
        
        /* Responsive adjustments for Nearby */
        @media (max-width: 768px) {
            .nearby-item {
                padding: 0.75rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .nearby-content {
                margin-right: 0;
            }
            
            .nearby-name {
                font-size: 0.85rem;
            }
            
            .nearby-detail {
                font-size: 0.7rem;
            }
            
            .nearby-distance {
                align-self: flex-end;
                font-size: 0.75rem;
            }
        }
        
        /* Restaurants Grid */
        .property-restaurants-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            align-items: stretch;
        }
        
        @media (max-width: 768px) {
            .property-restaurants-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .property-restaurant-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .property-restaurant-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,123,255,0.15);
            border-color: rgba(0, 123, 255, 0.3);
        }
        
        .property-restaurant-card h5 {
            color: #2c3e50;
            margin-bottom: 0.75rem;
            font-size: 1rem;
            font-weight: 600;
        }
        
        .property-service-items {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }
        
        .property-service-item {
            background: transparent;
            color: #495057;
            padding: 0.5rem 0;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            position: relative;
            border-bottom: 1px solid rgba(0, 123, 255, 0.1);
        }
        
        .property-service-item:last-child {
            border-bottom: none;
        }
        
        .property-service-item::before {
            content: "●";
            color: #007bff;
            font-size: 0.8rem;
            flex-shrink: 0;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #007bff;
            display: block;
        }
        
        .property-service-item:hover {
            color: #007bff;
            transform: translateX(5px);
            padding-left: 0.3rem;
        }
        
        .property-service-item:hover::before {
            background: #0056b3;
            transform: scale(1.2);
        }
        
        /* Policy Section Styles */
        .property-policy-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #3498db;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .property-policy-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .property-policy-section h5 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .property-policy-section h5 i {
            color: #3498db;
            font-size: 1.1rem;
        }
        
        .property-policy-section p {
            color: #495057;
            line-height: 1.6;
            margin-bottom: 0.5rem;
        }
        

        
        /* Contact Items Styles */
        .property-contact-item {
            display: flex;
            align-items: flex-start;
            padding: 1.5rem 1.25rem;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 12px;
            margin-bottom: 1rem;
            border-left: 5px solid #3498db;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .property-contact-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(52, 152, 219, 0.3), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .property-contact-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-left-color: #2980b9;
        }
        
        .property-contact-item:hover::before {
            opacity: 1;
        }
        
        .property-contact-item i {
            font-size: 1.4rem;
            color: #3498db;
            margin-right: 1.25rem;
            margin-top: 0.2rem;
            min-width: 24px;
            transition: all 0.3s ease;
            text-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .property-contact-item:hover i {
            color: #2980b9;
            transform: scale(1.1);
        }
        
        .property-contact-item div {
            flex: 1;
            line-height: 1.5;
        }
        
        .property-contact-item strong {
            color: #2c3e50;
            font-weight: 700;
            font-size: 1.1rem;
            display: block;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }
        
        .property-contact-item div > *:not(strong) {
            color: #495057;
            font-size: 1rem;
            line-height: 1.4;
            font-weight: 500;
        }
        
        .property-contact-item small {
            color: #6c757d !important;
            font-size: 0.85rem !important;
            font-style: italic;
            font-weight: 400 !important;
        }
        
        .property-contact-item a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border-bottom: 1px solid transparent;
        }
        
        .property-contact-item a:hover {
            color: #2980b9;
            border-bottom-color: #2980b9;
            text-decoration: none;
        }
        
        /* Special styling for phone and email links */
        .property-contact-item.contact-phone a {
            color: #3498db;
            font-weight: 600;
            font-size: 1.05rem;
        }
        
        .property-contact-item.contact-email a {
            color: #e74c3c;
            font-weight: 600;
            font-size: 1.05rem;
        }
        
        .property-contact-item.contact-website a {
            color: #8e44ad;
            font-weight: 600;
            font-size: 1.05rem;
        }
        
        .property-contact-item.contact-messenger a {
            color: #28a745;
            font-weight: 600;
            font-size: 1.05rem;
        }
        
        /* Different border colors for different contact types */
        .property-contact-item.contact-phone {
            border-left-color: #3498db;
        }
        
        .property-contact-item.contact-email {
            border-left-color: #e74c3c;
        }
        
        .property-contact-item.contact-website {
            border-left-color: #9b59b6;
        }
        
        .property-contact-item.contact-phone:hover {
            border-left-color: #2980b9;
        }
        
        .property-contact-item.contact-email:hover {
            border-left-color: #c0392b;
        }
        
        .property-contact-item.contact-website:hover {
            border-left-color: #8e44ad;
        }
        
        /* Fallback for browsers that support :has() */
        .property-contact-item:has(i.fa-phone) {
            border-left-color: #3498db;
        }
        
        .property-contact-item:has(i.fa-envelope) {
            border-left-color: #e74c3c;
        }
        
        .property-contact-item:has(i.fa-globe) {
            border-left-color: #9b59b6;
        }
        
        .property-contact-item:has(i.fa-phone):hover {
            border-left-color: #2980b9;
        }
        
        .property-contact-item:has(i.fa-envelope):hover {
            border-left-color: #c0392b;
        }
        
        .property-contact-item:has(i.fa-globe):hover {
            border-left-color: #8e44ad;
        }
        
        /* Contact section header */
        .property-info-card h4.property-sidebar-title {
            color: #2c3e50;
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #e9ecef;
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .property-info-card h4.property-sidebar-title::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #3498db, #2ecc71);
            border-radius: 2px;
        }
        
        .property-info-card h4.property-sidebar-title i {
            margin-right: 0.75rem;
            color: #3498db;
            font-size: 1.2rem;
        }
        
        .property-info-card h5 {
            color: #2c3e50;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            margin-top: 2rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
            position: relative;
        }
        
        .property-info-card h5::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 40px;
            height: 2px;
            background: #28a745;
            border-radius: 1px;
        }
        
        /* Messenger specific styles */
        .property-contact-item.contact-messenger {
            border-left-color: #28a745;
        }
        
        .property-contact-item.contact-messenger:hover {
            border-left-color: #218838;
        }
        
        .property-contact-item.contact-messenger i.fa-telegram {
            color: #0088cc;
        }
        
        .property-contact-item.contact-messenger i.fa-whatsapp {
            color: #25d366;
        }
        

        
        .property-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            border: 1px solid #e9ecef;
        }
        
        .compact-info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin: 0;
        }
        
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 1.2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 1px solid #f0f0f0;
            text-align: center;
        }
        
        .info-card h3 {
            margin: 0 0 0.8rem 0;
            font-size: 1rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .info-card p {
            margin: 0;
            font-size: 0.9rem;
            color: #666;
        }
        
        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .amenity-compact {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #495057;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .amenity-compact:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-color: #007bff;
        }
        
        .amenity-compact::before {
            content: "✨";
            font-size: 1.1rem;
            color: #007bff;
        }
        
        /* Tabs for Room Categories */
        .room-tabs {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        
        .tab-buttons {
            display: flex;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 0.5rem;
            gap: 0.5rem;
            overflow-x: auto;
            border-bottom: none;
        }
        
        .tab-button {
            padding: 0.75rem 1.5rem;
            border: none;
            background: transparent;
            cursor: pointer;
            white-space: nowrap;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .tab-button:hover {
            background: rgba(255,255,255,0.7);
            color: #495057;
            transform: translateY(-1px);
        }
        
        .tab-button.active {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
            transform: translateY(-2px);
        }
        
        .tab-content {
            display: none;
            padding: 2rem;
            background: white;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .room-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .feature-group {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .feature-group:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-color: #007bff;
        }
        
        .feature-group h4 {
            color: #2c5aa0;
            margin: 0 0 1rem 0;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .feature-group p {
            margin: 0;
            color: #495057;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .service-category {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
        }
        
        .service-category h4 {
            margin: 0 0 0.5rem 0;
            font-size: 0.9rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .service-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
        }
        
        .service-item {
            font-size: 0.8rem;
            color: #666;
            background: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }
        
        /* Restaurants Compact */
        .restaurants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .restaurant-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
        }
        
        .restaurant-card h4 {
            margin: 0 0 0.5rem 0;
            font-size: 0.95rem;
            color: #2c3e50;
        }
        
        .restaurant-info {
            font-size: 0.8rem;
            color: #666;
            line-height: 1.3;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .compact-info-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .property-page-layout {
                grid-template-columns: minmax(0, 1fr);
                gap: 1rem;
            }
            
            .property-right-sidebar {
                order: 1;
            }
            
            .compact-info-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .tab-buttons {
                flex-direction: column;
            }
            
            .room-features {
                grid-template-columns: 1fr;
            }
        }
        
        .main-photo-container {
            position: relative;
            width: 100%;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            cursor: pointer;
        }
        
        .main-photo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .main-photo-container:hover .main-photo-img {
            transform: scale(1.02);
        }
        
        .photo-info {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Thumbnails Row */
        .thumbnails-row {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 5px 0;
            scrollbar-width: thin;
        }
        
        .thumbnails-row::-webkit-scrollbar {
            height: 6px;
        }
        
        .thumbnails-row::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .thumbnails-row::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .thumbnail-item {
            flex-shrink: 0;
            width: 80px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .thumbnail-item:hover {
            border-color: #007bff;
            transform: scale(1.05);
        }
        
        .thumbnail-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Simple Lightbox */
        .photo-lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 9999;
        }
        
        .lightbox-content {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .lightbox-content img {
            max-width: 95%;
            max-height: 95%;
            object-fit: contain;
        }
        
        .close-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            background: none;
            border: none;
            color: white;
            font-size: 40px;
            cursor: pointer;
            z-index: 10001;
        }
        
        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            font-size: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10001;
            transition: background 0.3s;
        }
        
        .nav-btn:hover {
            background: rgba(255,255,255,0.4);
        }
        
        .prev-btn {
            left: 30px;
        }
        
        .next-btn {
            right: 30px;
        }
        
        .photo-counter {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            z-index: 10001;
        }
        

        
        .property-map-container {
            height: 400px;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .property-nearby-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .property-nearby-item:last-child {
            border-bottom: none;
        }
        
        .property-nearby-distance {
            color: var(--light-text);
            font-weight: 500;
        }
        
        .property-service-category {
            margin-bottom: 2rem;
        }
        
        .property-service-category h4 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .property-service-items {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .property-service-item {
            background: var(--light-bg);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .property-policy-section {
            background: #fff3cd;
            border-left: 4px solid var(--warning-color);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .property-policy-section h5 {
            color: var(--warning-color);
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .property-detail-title {
                font-size: 2rem;
            }
            
            .property-hero-section {
                height: 300px;
            }
            

            
            .property-price-display {
                position: relative;
                top: auto;
                margin-top: 1rem;
                margin-bottom: 2rem;
            }
            
            .main-photo-container {
                height: 300px;
            }
            
            .thumbnail-item {
                width: 60px;
                height: 45px;
            }
        }
    .property-contact-item{min-width:0}.property-contact-item>div{min-width:0;max-width:100%}.property-contact-item noindex,.property-contact-item a{white-space:normal;overflow-wrap:anywhere;word-break:normal;max-width:100%;}
</style>
    
    <!-- Property Page Content -->
    <div class="property-page-content">
    <!-- Main Content with Hero and Sidebar -->
    <div class="property-container my-5">
        <div class="property-page-layout">
            <div class="property-main-content">
                <!-- Hero Section -->
                <div class="property-hero-section">
                <?php if (!empty($images[0])): ?>
                    <img src="<?php echo BASE_URL; ?>/<?php echo gde_e(gde_image_path($images[0]['file_path'])); ?>" alt="<?php echo htmlspecialchars($property['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                <?php elseif (!empty($gallery[0])): ?>
                    <img src="<?php echo gde_e('/'.gde_image_path($gallery[0])); ?>" alt="<?php echo htmlspecialchars($property['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                <?php endif; ?>
                <div class="property-hero-overlay">
                    <div class="property-detail-header">
                        <div class="property-row align-items-end">
                            <div class="property-col-md-8">
                                <h1 class="property-detail-title"><?php echo htmlspecialchars($property['name']); ?></h1>
                                <p class="property-detail-subtitle">
                                    📍 <?php echo htmlspecialchars($property['address']); ?>, <?php echo htmlspecialchars($property['city']); ?>
                                </p>
                            </div>
                            <div class="property-col-md-4 text-md-end">
                                <?php if ($avg_rating > 0): ?>
                                    <div class="property-rating-badge">
                                        ⭐ <?php echo $avg_rating; ?>/5
                                        <span class="property-ms-2">(<?php echo $total_reviews; ?> отзывов)</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            <!-- Left Content -->
            <div class="property-left-content">
                <!-- Quick Info Section -->
                <div class="property-section">
                    <div class="compact-info-grid">
                    <div class="info-card">
                        <h3>🏨 <?php echo htmlspecialchars($property_types[$property['type']] ?? ucfirst($property['type'])); ?></h3>
                        <?php if ($property['official_stars']): ?>
                            <div class="property-text-warning">
                                <?php for($i = 0; $i < $property['official_stars']; $i++): ?>
                                    ⭐
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if(!empty($property['rooms_total'])): ?><div class="info-card">
                        <h3>🚪 <?php echo htmlspecialchars($property['rooms_total']); ?> номеров</h3>
                        <?php if(!empty($property['floors_count'])): ?><p><?php echo htmlspecialchars($property['floors_count']); ?> этажей</p><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(!empty($property['opening_year'])): ?><div class="info-card">
                        <h3>📅 С <?php echo htmlspecialchars($property['opening_year']); ?> года</h3>
                        <p>Работаем для вас</p>
                    </div>
                    <?php endif; ?><?php if(!empty($property['distance_to_center'])): ?><div class="info-card">
                        <h3>📍 <?php echo htmlspecialchars($property['distance_to_center']); ?> км</h3>
                        <p>До центра</p>
                    </div><?php endif; ?>
                </div>
                </div>

                <!-- Description -->
                <div class="info-card">
                    <h3>ℹ️ О нас</h3>
                    <p class="property-lead"><?php echo gde_e(strip_tags($property['short_description']??'')); ?></p>
                    <p><?php echo nl2br(gde_e(strip_tags($property['full_description']??''))); ?></p>
                </div>

                <?php if(!empty($sourceNotes)): ?><section class="info-card property-sources" aria-label="Источники информации">
                    <h3>Информация об отеле</h3>
                    <?php if(!empty($sourceNotes['registry_url'])): ?>
                    <p>Гостиница в <a href="<?=gde_e(gde_safe_url($sourceNotes['registry_url']))?>" target="_blank" rel="noopener noreferrer">реестре средств размещения</a> · <?=gde_e($property['registry_number']??'')?>.</p>
                    <?php if(!empty($sourceNotes['url'])): ?><p>Стоимость, свободные номера и условия проживания — на <a href="<?=gde_e(gde_safe_url($sourceNotes['url']))?>" target="_blank" rel="noopener noreferrer">сайте гостиницы</a>.</p><?php endif; ?>
                    <?php else: ?>
                    <p>Адрес и описание — по открытым сведениям гостиницы. Стоимость и наличие номеров уточняйте на <a href="<?=gde_e(gde_safe_url($sourceNotes['url']??''))?>" target="_blank" rel="noopener noreferrer">официальном сайте</a>.</p>
                    <?php endif; ?>
                    <details><summary>Фотография и лицензия</summary><?php foreach(($sourceNotes['photos']??[]) as $credit): ?><p>Фото: <?=gde_e($credit['author']??'')?> · <a href="<?=gde_e(gde_safe_url($credit['source_url']??''))?>" target="_blank" rel="noopener noreferrer">Wikimedia Commons</a> · <a href="<?=gde_e(gde_safe_url($credit['license_url']??''))?>" target="_blank" rel="license noopener noreferrer"><?=gde_e($credit['license']??'')?></a>. Исходная фотография без изменений.</p><?php endforeach; ?></details>
                </section><?php endif; ?>
                <!-- Additional Property Information -->
                <div class="info-card minimal-info-section">
                    <h3 class="minimal-title">Дополнительная информация</h3>
                    
                    <div class="minimal-info-table">
                        <?php if (!empty($property['name_en'])): ?>
                        <div class="info-row">
                            <div class="info-key">Название на английском</div>
                            <div class="info-separator">—</div>
                            <div class="info-value"><?php echo htmlspecialchars($property['name_en']); ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($property['registry_number'])): ?>
                        <div class="info-row">
                            <div class="info-key">Реестровый номер</div>
                            <div class="info-separator">—</div>
                            <div class="info-value"><?php echo htmlspecialchars($property['registry_number']); ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <?php 
                        $staff_languages = json_decode($property['staff_languages'] ?? '[]', true);
                        if (!empty($staff_languages)): ?>
                        <div class="info-row">
                            <div class="info-key">Языки персонала</div>
                            <div class="info-separator">—</div>
                            <div class="info-value"><?php echo implode(', ', array_map(fn($code)=>htmlspecialchars(['ru'=>'Русский','en'=>'Английский','de'=>'Немецкий','fr'=>'Французский'][$code]??$code), $staff_languages)); ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($property['has_reception']): ?>
                        <div class="info-row">
                            <div class="info-key">Ресепшен</div>
                            <div class="info-separator">—</div>
                            <div class="info-value">
                                Есть ресепшен
                                <?php if (!empty($property['reception_hours'])): ?>
                                    <br><span class="info-detail">Часы работы: <?php echo htmlspecialchars($property['reception_hours']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php elseif(empty($sourceNotes['registry_id'])): ?>
                        <div class="info-row">
                            <div class="info-key">Заселение</div>
                            <div class="info-separator">—</div>
                            <div class="info-value">
                                Без ресепшен
                                <?php if ($property['self_checkin_enabled']): ?>
                                    <br><span class="info-detail success">Self-check-in доступен</span>
                                    <?php if (!empty($property['self_checkin_instructions'])): ?>
                                        <br><span class="info-detail"><?php echo nl2br(htmlspecialchars($property['self_checkin_instructions'])); ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Gallery -->
                <?php if (!empty($images) || !empty($gallery)): ?>
                <div class="info-card">
                    <h3>📸 Фотогалерея</h3>
                    <div class="hotel-gallery">
                        <?php 
                        $totalImages = !empty($images) ? count($images) : count($gallery);
                        $galleryImages = !empty($images) ? $images : array_map(function($img) { return ['file_path' => $img, 'caption' => '']; }, $gallery);
                        ?>
                        
                        <!-- Main Photo -->
                        <div class="main-photo-container">
                            <img src="<?php echo BASE_URL; ?>/<?php echo gde_e(gde_image_path($galleryImages[0]['file_path'])); ?>" 
                                 alt="Фото отеля" 
                                 class="main-photo-img"
                                 data-gde-onclick="openPhoto(0)">
                            <div class="photo-info">
                                <span class="photo-count"><?php echo $totalImages; ?> фото</span>
                            </div>
                        </div>
                        
                        <!-- Thumbnails Row -->
                        <div class="thumbnails-row">
                            <?php foreach($galleryImages as $index => $image): ?>
                                <div class="thumbnail-item" data-gde-onclick="openPhoto(<?php echo $index; ?>)">
                                    <img src="<?php echo BASE_URL; ?>/<?php echo gde_e(gde_image_path($image['file_path'])); ?>" 
                                         alt="Фото <?php echo $index + 1; ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Simple Lightbox -->
                        <div id="photo-lightbox" class="photo-lightbox" data-gde-onclick="closeLightbox()">
                            <div class="lightbox-content" data-gde-onclick="event.stopPropagation()">
                                <button class="close-btn" data-gde-onclick="closeLightbox()">&times;</button>
                                <button class="nav-btn prev-btn" data-gde-onclick="prevPhoto()">‹</button>
                                <img id="lightbox-img" src="/images/housing-XyGvEj587Mc.jpg" alt="Увеличенная демонстрационная иллюстрация">
                                <button class="nav-btn next-btn" data-gde-onclick="nextPhoto()">›</button>
                                <div class="photo-counter">
                                    <span id="current-num">1</span> / <?php echo $totalImages; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Amenities -->
                <?php if(!empty($amenities)): ?><div class="info-card">
                    <h3>🛎️ Удобства</h3>
                    <div class="amenities-grid">
                        <?php foreach($amenities as $amenity): ?>
                            <?php if (isset($amenity_icons[$amenity])): ?>
                                <div class="amenity-compact">
                                    <?php echo $amenity_icons[$amenity]['name']; ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php endif; ?>
                <!-- Room Categories -->
                <?php if (!empty($room_categories)): ?>
                <div class="room-tabs">
                    <div class="tab-buttons">
                        <?php foreach($room_categories as $index => $room): ?>
                            <button class="tab-button <?php echo $index === 0 ? 'active' : ''; ?>" data-gde-onclick="switchTab(<?php echo $index; ?>)">
                                <?php echo htmlspecialchars($room['name']); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <?php foreach($room_categories as $index => $room): ?>
                        <div class="tab-content <?php echo $index === 0 ? 'active' : ''; ?>" id="tab-<?php echo $index; ?>">
                            <h4 style="color: #2c5aa0; margin-bottom: 10px;">
                                <?php echo htmlspecialchars($room['name']); ?>
                                <?php if (!empty($room['floor_range'])): ?>
                                    <small style="color: #666; font-weight: normal;">(этаж <?php echo htmlspecialchars($room['floor_range']); ?>)</small>
                                <?php endif; ?>
                                <?php if (isset($room['has_balcony']) && $room['has_balcony']): ?>
                                    🏠
                                <?php endif; ?>
                            </h4>
                            
                            <?php if (!empty($room['description'])): ?>
                                <p style="margin-bottom: 15px; color: #555;">
                                    <?php echo htmlspecialchars($room['description']); ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="room-features">
                                    
                                <!-- Балкон/терраса -->
                                <?php if (isset($room['has_balcony']) && $room['has_balcony']): ?>
                                    <div class="feature-group">
                                        <h4>🏠 Балкон/терраса</h4>
                                        <p>Наличие балкона или террасы</p>
                                    </div>
                                <?php endif; ?>
                                    
                                <!-- Дополнительные места -->
                                <?php if (!empty($room['extra_bed']) && (isset($room['extra_bed']['description']) || isset($room['extra_bed']['price']))): ?>
                                    <div class="feature-group">
                                        <h4>🛏️ Дополнительные места</h4>
                                        <?php if (!empty($room['extra_bed']['description'])): ?>
                                            <p>
                                                <?php echo htmlspecialchars($room['extra_bed']['description']); ?>
                                                <?php if (!empty($room['extra_bed']['price'])): ?>
                                                    - <?php echo number_format($room['extra_bed']['price'], 0, ',', ' '); ?> ₽/ночь
                                                <?php endif; ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Оснащение в номере -->
                                <?php if (!empty($room['room_amenities']) && is_array($room['room_amenities'])): ?>
                                    <div class="feature-group">
                                        <h4>🏠 В номере</h4>
                                        <p><?php echo htmlspecialchars(implode(', ', $room['room_amenities'])); ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- В ванной -->
                                <?php if (!empty($room['bathroom_amenities']) && is_array($room['bathroom_amenities'])): ?>
                                    <div class="feature-group">
                                        <h4>🛁 В ванной</h4>
                                        <p><?php echo htmlspecialchars(implode(', ', $room['bathroom_amenities'])); ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Медиа -->
                                <?php if (!empty($room['media_info'])): ?>
                                    <div class="feature-group">
                                        <h4>📺 Медиа</h4>
                                        <p><?php echo htmlspecialchars($room['media_info']); ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Кухня/напитки -->
                                <?php if (!empty($room['kitchen_amenities']) && is_array($room['kitchen_amenities'])): ?>
                                    <div class="feature-group">
                                        <h4>🍽️ Кухня/напитки</h4>
                                        <p><?php echo htmlspecialchars(implode(', ', $room['kitchen_amenities'])); ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Безопасность -->
                                <?php if (!empty($room['safety_amenities']) && is_array($room['safety_amenities'])): ?>
                                    <div class="feature-group">
                                        <h4>🛡️ Безопасность</h4>
                                        <p><?php echo htmlspecialchars(implode(', ', $room['safety_amenities'])); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Services & Infrastructure -->
                <?php if (!empty($services_infrastructure)): ?>
                <div class="property-info-card">
                    <h3 class="property-section-title">
                        🛎️
                        <?php echo htmlspecialchars('Услуги и инфраструктура'); ?>
                    </h3>
                    <div class="property-row">
                        
                        <!-- 8.1 Ресепшен / экспресс чек-ин/аут -->
                        <?php if (!empty($services_infrastructure['reception_and_express']['reception_247']) || !empty($services_infrastructure['reception_and_express']['express_check_in_out'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>👨‍💼 <?php echo htmlspecialchars('Ресепшен'); ?></h4>
                                <div class="property-service-items">
                                    <?php if (!empty($services_infrastructure['reception_and_express']['reception_247'])): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars('Ресепшен 24/7'); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($services_infrastructure['reception_and_express']['express_check_in_out'])): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars('Экспресс чек-ин/аут'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.2 Камера хранения / сейфы -->
                        <?php if (!empty($services_infrastructure['storage_and_safes']['luggage_storage']) || !empty($services_infrastructure['storage_and_safes']['safes'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🧳 <?php echo htmlspecialchars('Хранение'); ?></h4>
                                <div class="property-service-items">
                                    <?php if (!empty($services_infrastructure['storage_and_safes']['luggage_storage'])): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars('Камера хранения багажа'); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($services_infrastructure['storage_and_safes']['safes'])): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars('Сейфы'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.3 Прачечная / химчистка -->
                        <?php if (!empty($services_infrastructure['laundry_dry_cleaning']['laundry']) || !empty($services_infrastructure['laundry_dry_cleaning']['dry_cleaning'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>👕 Прачечная</h4>
                                <div class="property-service-items">
                                    <?php if (!empty($services_infrastructure['laundry_dry_cleaning']['laundry'])): ?>
                                        <span class="property-service-item">Прачечная</span>
                                    <?php endif; ?>
                                    <?php if (!empty($services_infrastructure['laundry_dry_cleaning']['dry_cleaning'])): ?>
                                        <span class="property-service-item">Химчистка</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.4 Консьерж / экскурсии / билетная касса -->
                        <?php if (!empty($services_infrastructure['concierge_excursions_tickets']['available']) && !empty($services_infrastructure['concierge_excursions_tickets']['items'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🛎️ Консьерж</h4>
                                <div class="property-service-items">
                                    <?php foreach($services_infrastructure['concierge_excursions_tickets']['items'] as $item): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.5 Магазины/сувениры / банкомат / обмен валют -->
                        <?php if (!empty($services_infrastructure['shops_atm_exchange']['available']) && !empty($services_infrastructure['shops_atm_exchange']['items'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🛒 Магазины</h4>
                                <div class="property-service-items">
                                    <?php foreach($services_infrastructure['shops_atm_exchange']['items'] as $item): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.6 Фитнес-центр / классы -->
                        <?php if (!empty($services_infrastructure['fitness_and_classes']['available']) && !empty($services_infrastructure['fitness_and_classes']['items'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🏋️ Фитнес</h4>
                                <div class="property-service-items">
                                    <?php foreach($services_infrastructure['fitness_and_classes']['items'] as $item): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.7 СПА/велнесс -->
                        <?php if (!empty($services_infrastructure['spa_wellness']['items'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🧘 СПА/Велнесс</h4>
                                <div class="property-service-items">
                                    <?php foreach($services_infrastructure['spa_wellness']['items'] as $item): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.8 Детям -->
                        <?php if (!empty($services_infrastructure['for_kids']['items'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>👶 Для детей</h4>
                                <div class="property-service-items">
                                    <?php foreach($services_infrastructure['for_kids']['items'] as $item): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.9 Развлечения -->
                        <?php if (!empty($services_infrastructure['entertainment']['items'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🎵 Развлечения</h4>
                                <div class="property-service-items">
                                    <?php foreach($services_infrastructure['entertainment']['items'] as $item): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.10 Бизнес-зоны — конференц-залы -->
                        <?php if (!empty($services_infrastructure['business_areas']['available']) && !empty($services_infrastructure['business_areas']['venues'])): ?>
                        <div class="property-col-md-12 mb-3">
                            <div class="property-service-category">
                                <h4>💼 Конференц-залы</h4>
                                <div class="property-row">
                                    <?php foreach($services_infrastructure['business_areas']['venues'] as $venue): ?>
                                        <div class="property-col-md-6 mb-2">
                                            <div class="property-p-3 border rounded">
                                                <h5><?php echo htmlspecialchars($venue['name']); ?></h5>
                                                <?php if (!empty($venue['description'])): ?>
                                                    <p class="property-mb-1"><?php echo htmlspecialchars($venue['description']); ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($venue['capacity'])): ?>
                                                    <p class="property-mb-0">👥 До <?php echo gde_e($venue['capacity']); ?> человек</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.11 Интернет -->
                        <?php if (!empty($services_infrastructure['internet']['available']) && !empty($services_infrastructure['internet']['details'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>📶 Интернет</h4>
                                <div class="property-service-items">
                                    <span class="property-service-item"><?php echo htmlspecialchars($services_infrastructure['internet']['details']); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.12 Доступная среда (МГН) -->
                        <?php if (!empty($services_infrastructure['accessibility']['available']) && !empty($services_infrastructure['accessibility']['details'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>♿ Доступная среда</h4>
                                <div class="property-service-items">
                                    <?php if (is_array($services_infrastructure['accessibility']['details'])): ?>
                                        <?php foreach($services_infrastructure['accessibility']['details'] as $detail): ?>
                                            <span class="property-service-item"><?php echo htmlspecialchars($detail); ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($services_infrastructure['accessibility']['details']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.13 Безопасность -->
                        <?php if (!empty($services_infrastructure['security']['items'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🛡️ Безопасность</h4>
                                <div class="property-service-items">
                                    <?php foreach($services_infrastructure['security']['items'] as $item): ?>
                                        <span class="property-service-item"><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- 8.14 Политика курения -->
                        <?php if (!empty($services_infrastructure['smoking_policy']['policy'])): ?>
                        <div class="property-col-md-6 mb-3">
                            <div class="property-service-category">
                                <h4>🚭 Политика курения</h4>
                                <div class="property-service-items">
                                    <span class="property-service-item"><?php echo htmlspecialchars($services_infrastructure['smoking_policy']['policy']); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
                <?php endif; ?>

                <!-- Dining & Restaurants - Combined Block -->
                <?php 
                $banquet_catering = json_decode($property['banquet_catering'] ?: '[]', true);
                $has_dining = !empty($outlets) || 
                             (!empty($breakfast) && isset($breakfast['available']) && $breakfast['available']) ||
                             (!empty($room_service) && isset($room_service['available']) && $room_service['available']) ||
                             (!empty($banquet_catering) && isset($banquet_catering['available']) && $banquet_catering['available']);
                
                if ($has_dining): 
                ?>
                <div class="property-info-card">
                    <h3 class="property-section-title">
                        🍽️ <?php echo htmlspecialchars('Питание и рестораны'); ?>
                    </h3>
                    <div class="property-row">
                        
                        <!-- Restaurants & Outlets -->
                        <?php if (!empty($outlets)): ?>
                            <div class="property-col-md-12 mb-4">
                                <div class="property-service-category">
                                    <h4>🍽️ Рестораны и кафе</h4>
                                    <div class="property-restaurants-grid">
                                        <?php foreach($outlets as $outlet): ?>
                                            <div class="property-restaurant-card">
                                                <h5><?php echo htmlspecialchars($outlet['name']); ?></h5>
                                                <?php if (!empty($outlet['type'])): ?>
                                                    <p style="margin-bottom: 0.5rem;"><strong>Тип:</strong> <?php echo $outlet_types[$outlet['type']] ?? htmlspecialchars($outlet['type']); ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($outlet['cuisine'])): ?>
                                                    <p style="margin-bottom: 0.5rem;"><strong>Кухня:</strong> <?php echo htmlspecialchars($outlet['cuisine']); ?></p>
                                                <?php endif; ?>
                                                <p style="margin-bottom: 0;"><strong>Часы работы:</strong> <?php echo htmlspecialchars($outlet['hours']); ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Services Grid with Equal Heights -->
                        <div class="property-col-md-12">
                            <div class="property-dining-services-grid">
                                
                                <!-- Breakfast -->
                                <?php if (!empty($breakfast) && isset($breakfast['available']) && $breakfast['available']): ?>
                                    <div class="property-dining-service-card">
                                        <div class="property-service-category">
                                            <h4>☕ Завтрак</h4>
                                            <div class="property-service-items">
                                                <?php if (!empty($breakfast['type'])): ?>
                                                    <div class="property-service-item">Тип: <?php echo htmlspecialchars($breakfast['type']); ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($breakfast['hours'])): ?>
                                                    <div class="property-service-item">Часы: <?php echo htmlspecialchars($breakfast['hours']); ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if (isset($breakfast['price_rub']) && $breakfast['price_rub'] > 0): ?>
                                                    <div class="property-service-item">Цена: <?php echo number_format($breakfast['price_rub'], 0, ',', ' '); ?> ₽</div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($breakfast['children_policy'])): ?>
                                                    <div class="property-service-item">Детские условия: <?php echo htmlspecialchars($breakfast['children_policy']); ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($breakfast['notes'])): ?>
                                                    <div class="property-service-item">Примечания: <?php echo htmlspecialchars($breakfast['notes']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Room Service -->
                                <?php if (!empty($room_service) && isset($room_service['available']) && $room_service['available']): ?>
                                    <div class="property-dining-service-card">
                                        <div class="property-service-category">
                                            <h4>🛏️ Рум-сервис</h4>
                                            <div class="property-service-items">
                                                <?php if (!empty($room_service['hours'])): ?>
                                                    <div class="property-service-item">Часы обслуживания: <?php echo htmlspecialchars($room_service['hours']); ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($room_service['notes'])): ?>
                                                    <div class="property-service-item">Примечания: <?php echo htmlspecialchars($room_service['notes']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Banquet & Catering -->
                                <?php if (!empty($banquet_catering) && isset($banquet_catering['available']) && $banquet_catering['available']): ?>
                                    <div class="property-dining-service-card">
                                        <div class="property-service-category">
                                            <h4>🥂 Банкет и кейтеринг</h4>
                                            <div class="property-service-items">
                                                <?php if (!empty($banquet_catering['description'])): ?>
                                                    <div class="property-service-item">Описание: <?php echo htmlspecialchars($banquet_catering['description']); ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($banquet_catering['notes'])): ?>
                                                    <div class="property-service-item">Примечания: <?php echo htmlspecialchars($banquet_catering['notes']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
                <?php endif; ?>



                <!-- Location & Nearby -->
                <div class="property-info-card">
                    <h3 class="property-section-title">
                        📍
                        <?php echo htmlspecialchars('Расположение'); ?>
                    </h3>
                    
                    <!-- Interactive Map -->
                    <?php if(!empty($sourceNotes)): ?>
                    <div class="property-mt-2 text-center"><a class="property-btn property-btn-light" href="<?=gde_e('https://yandex.ru/maps/?text='.rawurlencode($property['city'].', '.$property['address']))?>" target="_blank" rel="noopener noreferrer">Посмотреть на карте ↗</a></div>
                    <?php else: ?>
                    <div id="property-map" class="property-map-container"></div>
                    <?php endif; ?>
                    <div class="property-mt-2 text-center">
                        <p class="property-mb-0"><strong><?php echo htmlspecialchars($property['address']); ?></strong></p>
                        <p class="property-text-muted"><?php echo htmlspecialchars($property['city']); ?>, <?php echo htmlspecialchars($property['region']); ?></p>
                    </div>

                    <!-- Расстояние до центра -->
                    <?php if (!empty($property['distance_to_center'])): ?>
                    <div class="property-mt-3 text-center">
                        <div class="property-distance-badge" style="display: inline-block; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 20px; padding: 8px 16px;">
                            📍
                            <strong>До центра: <?php echo number_format($property['distance_to_center'], 1); ?> км</strong>
                        </div>
                    </div>
                    <?php endif; ?>




                </div>



                <!-- Блок 5: Цены и условия оплаты -->

            </div>


            </div> <!-- End of property-main-content -->
            
            <!-- Right Sidebar -->
            <div class="property-right-sidebar">
                <!-- Price -->
                <div class="property-price-sticky-wrapper">
                    <div class="property-price-display mb-4">
                    <div class="property-price-amount">
                        <?php $nightlyPrice=$property['price_from_rub']?:$property['price_per_night'];echo $nightlyPrice?number_format((float)$nightlyPrice,0,',',' ').' ₽':'Цена по запросу'; ?>
                    </div>
                    <div class="property-price-period"><?php echo $nightlyPrice?'за ночь':'Даты и тариф — на сайте отеля'; ?></div>
                    <button class="property-btn property-btn-light property-btn-lg property-w-100 property-mt-3" 
                            data-gde-onclick="openBookingModal()" id="booking-btn">
                        📅
                        Забронировать
                    </button>
                    
                    <?php if (isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in']): ?>
                    <button class="property-btn property-btn-light property-btn-lg property-w-100 property-mt-2 favorite-btn <?php echo $is_favorite ? 'is-favorite' : ''; ?>" 
                            data-property-id="<?php echo $property_id; ?>"
                            data-is-favorite="<?php echo $is_favorite ? 'true' : 'false'; ?>">
                        <?php echo $is_favorite ? '❤️ Убрать из закладок' : '🤍 Добавить в закладки'; ?>
                    </button>
                    <button class="property-btn property-btn-light property-btn-lg property-w-100 property-mt-2" 
                            data-gde-onclick="startChat(<?php echo $property_id; ?>)">
                        💬 Написать отелю
                    </button>
                    <?php endif; ?>
                </div>
                </div>

                <!-- Contact Information -->
                <?php if(!empty($phones) || !empty($emails) || !empty($property['website']) || !empty($messengers)): ?>
                <div class="property-info-card">
                    <h4 class="property-sidebar-title">
                        📞
                        <?php echo htmlspecialchars('Контакты'); ?>
                    </h4>
                    
                    <?php foreach($phones as $phone): ?>
                        <div class="property-contact-item contact-phone">
                            📞
                            <div>
                                <strong><?php echo htmlspecialchars($phone['label'] ?? ''); ?></strong><br>
                                <noindex><a href="tel:<?php echo htmlspecialchars($phone['numberE164'] ?? ''); ?>" rel="nofollow noopener noreferrer">
                                    <?php echo htmlspecialchars($phone['numberE164'] ?? ''); ?>
                                    <?php if (!empty($phone['ext'])): ?>
                                        доб. <?php echo htmlspecialchars($phone['ext']); ?>
                                    <?php endif; ?>
                                </a></noindex>
                                <?php if (!empty($phone['hours'])): ?>
                                    <br><small><?php echo htmlspecialchars($phone['hours']); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php foreach($emails as $email): ?>
                        <div class="property-contact-item contact-email">
                            ✉️
                            <div>
                                <strong><?php echo htmlspecialchars($email['label'] ?? ''); ?></strong><br>
                                <noindex><a href="mailto:<?php echo htmlspecialchars($email['address'] ?? ''); ?>" rel="nofollow noopener noreferrer">
                                    <?php echo htmlspecialchars($email['address'] ?? ''); ?>
                                </a></noindex>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($property['website']): ?>
                        <div class="property-contact-item contact-website">
                            🌐
                            <div>
                                <strong>Веб-сайт</strong><br>
                                <noindex><a href="<?php echo gde_e(gde_safe_url($property['website'])); ?>" target="_blank" rel="nofollow noopener noreferrer">
                                    <?php echo gde_e(gde_safe_url($property['website'])); ?>
                                </a></noindex>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($messengers)): ?>
                        <h5 class="property-mt-4 mb-3">💬 Мессенджеры</h5>
                        <div class="property-messenger-list">
                            <?php foreach($messengers as $messenger): ?>
                                <div class="property-contact-item contact-messenger">
                                    <?php 
                                    $messenger_icons = [
                                        'whatsapp' => '💬',
                                        'telegram' => '💬',
                                        'viber' => '💬',
                                        'skype' => '💬'
                                    ];
                                    echo $messenger_icons[$messenger['type']] ?? '💬';
                                    ?>
                                    <div>
                                        <strong><?php echo htmlspecialchars($messenger['label'] ?? $messenger_types[$messenger['type']] ?? ucfirst($messenger['type'])); ?></strong>
                                        <br><noindex><a href="<?php echo gde_e(gde_safe_url($messenger['handleOrUrl'] ?? '')); ?>" target="_blank" rel="nofollow noopener noreferrer">
                                            Написать сообщение
                                        </a></noindex>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>


                </div>

                <?php endif; ?>

                <!-- Parking Information -->
                <?php if (!empty($parking_data)): ?>
                <div class="property-info-card property-sidebar-card">
                    <h4 class="property-sidebar-title">
                        🚗 Парковка
                    </h4>

                    <?php if (!empty($parking_data['type'])): ?>
                    <div class="property-sidebar-section">
                        <h6 class="property-sidebar-subtitle">
                            🚗 Тип парковки
                        </h6>
                        <div class="property-sidebar-text">
                            <?php echo gde_e(['private'=>'На территории объекта','public'=>'Общественная','street'=>'Уличная','underground'=>'Подземная'][$parking_data['type']]??$parking_data['type']); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="property-sidebar-section">
                        <div class="parking-info-grid">
                            <?php if (!empty($parking_data['spaces'])): ?>
                                <div class="parking-info-item">
                                    <div class="parking-info-icon">🅿️</div>
                                    <div class="parking-info-content">
                                        <div class="parking-info-label">Мест</div>
                                        <div class="parking-info-value"><?php echo gde_e($parking_data['spaces']); ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($parking_data['disabled_spaces'])): ?>
                                <div class="parking-info-item">
                                    <div class="parking-info-icon">♿</div>
                                    <div class="parking-info-content">
                                        <div class="parking-info-label">Для МГН</div>
                                        <div class="parking-info-value"><?php echo gde_e($parking_data['disabled_spaces']); ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($parking_data['clearance'])): ?>
                                <div class="parking-info-item">
                                    <div class="parking-info-icon">📏</div>
                                    <div class="parking-info-content">
                                        <div class="parking-info-label">Клиренс</div>
                                        <div class="parking-info-value"><?php echo gde_e($parking_data['clearance']); ?> м</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php 
                    $features = [];
                    if (!empty($parking_data['security'])) $features[] = 'Охрана';
                    if (!empty($parking_data['cctv'])) $features[] = 'Видеонаблюдение';
                    if (!empty($parking_data['reservation_required'])) $features[] = 'Требуется бронирование';
                    ?>
                    
                    <?php if (!empty($features)): ?>
                    <div class="property-sidebar-section">
                        <h6 class="property-sidebar-subtitle">
                            🛡️ Особенности
                        </h6>
                        <div class="parking-features">
                            <?php foreach ($features as $feature): ?>
                                <div class="parking-feature-item">✓ <?php echo gde_e($feature); ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="property-sidebar-section">
                        <h6 class="property-sidebar-subtitle">
                            💰 Стоимость
                        </h6>
                        
                        <?php if (!empty($parking_data['free'])): ?>
                            <div class="parking-free-badge">
                                ✅ Бесплатная парковка
                            </div>
                        <?php else: ?>
                            <div class="parking-pricing">
                                <?php if (!empty($parking_data['hourly_price'])): ?>
                                    <div class="parking-price-item">
                                        <span class="parking-price-label">Почасовая:</span>
                                        <span class="parking-price-value"><?php echo gde_e($parking_data['hourly_price']); ?> ₽/час</span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($parking_data['daily_price'])): ?>
                                    <div class="parking-price-item">
                                        <span class="parking-price-label">Суточная:</span>
                                        <span class="parking-price-value"><?php echo gde_e($parking_data['daily_price']); ?> ₽/сутки</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($parking_data['payment_terms'])): ?>
                                <div class="parking-terms">
                                    ℹ️ <?php echo htmlspecialchars($parking_data['payment_terms']); ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Key Points of Interest -->
                <?php 
                $poi_list = json_decode($property['poi_list'] ?? '[]', true) ?: [];
                if (!empty($poi_list)): 
                ?>
                <div class="property-info-card property-sidebar-card">
                    <h4 class="property-sidebar-title">
                        ✈️ Ключевые объекты
                    </h4>

                    <div class="poi-list">
                        <?php foreach($poi_list as $poi): ?>
                            <div class="poi-item">
                                <div class="poi-header">
                                    <div class="poi-name">
                                        <?php if (!empty($poi['type'])): ?>
                                            <span class="poi-type-badge"><?php echo htmlspecialchars($poi['type']); ?></span>
                                        <?php endif; ?>
                                        <span class="poi-title"><?php echo htmlspecialchars($poi['name']); ?></span>
                                    </div>
                                </div>
                                <div class="poi-details">
                                    <?php if (!empty($poi['distance_km'])): ?>
                                        <div class="poi-detail-item">
                                            <span class="poi-icon">🛣️</span>
                                            <span class="poi-text"><?php echo number_format($poi['distance_km'], 1); ?> км</span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($poi['travel_time_min'])): ?>
                                        <div class="poi-detail-item">
                                            <span class="poi-icon">⏰</span>
                                            <span class="poi-text"><?php echo gde_e($poi['travel_time_min']); ?> мин</span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($poi['transport_method'])): ?>
                                        <div class="poi-detail-item">
                                            <span class="poi-icon">🚗</span>
                                            <span class="poi-text"><?php echo htmlspecialchars($poi['transport_method']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Policies and Rules -->
                <?php if(!empty($cancellation_prepayment) || array_filter(array_map(fn($key)=>$property[$key]??'', ['checkin_checkout','children_extra_beds','pets_policy','guest_documents','deposits_fees']))): ?>
                <div class="property-info-card property-sidebar-card">
                    <h4 class="property-sidebar-title">
                        📋 Правила и условия
                    </h4>

                    <div class="policies-list">
                        <?php if ($property['checkin_checkout']): ?>
                        <div class="policy-item">
                            <div class="policy-header">
                                <div class="policy-icon">⏰</div>
                                <div class="policy-title">Время заезда и выезда</div>
                            </div>
                            <div class="policy-content">
                                <div class="policy-text"><?php echo htmlspecialchars($property['checkin_checkout']); ?></div>
                                <?php if ($property['early_late_policy']): ?>
                                    <div class="policy-note"><?php echo htmlspecialchars($property['early_late_policy']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($property['children_extra_beds']): ?>
                        <div class="policy-item">
                            <div class="policy-header">
                                <div class="policy-icon">👶</div>
                                <div class="policy-title">Дети и дополнительные кровати</div>
                            </div>
                            <div class="policy-content">
                                <div class="policy-text"><?php echo htmlspecialchars($property['children_extra_beds']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($property['pets_policy']): ?>
                        <div class="policy-item">
                            <div class="policy-header">
                                <div class="policy-icon">🐾</div>
                                <div class="policy-title">Домашние животные</div>
                            </div>
                            <div class="policy-content">
                                <div class="policy-text"><?php echo htmlspecialchars($property['pets_policy']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($property['guest_documents']): ?>
                        <div class="policy-item">
                            <div class="policy-header">
                                <div class="policy-icon">🆔</div>
                                <div class="policy-title">Документы гостей</div>
                            </div>
                            <div class="policy-content">
                                <div class="policy-text"><?php echo htmlspecialchars($property['guest_documents']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($cancellation_prepayment)): ?>
                        <div class="policy-item">
                            <div class="policy-header">
                                <div class="policy-icon">🚫</div>
                                <div class="policy-title">Отмена бронирования</div>
                            </div>
                            <div class="policy-content">
                                <?php foreach($cancellation_prepayment as $policy): ?>
                                    <div class="policy-text"><?php echo htmlspecialchars($policy['condition'] ?? ''); ?></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($property['deposits_fees']): ?>
                        <div class="policy-item">
                            <div class="policy-header">
                                <div class="policy-icon">💰</div>
                                <div class="policy-title">Залог и депозиты</div>
                            </div>
                            <div class="policy-content">
                                <div class="policy-text"><?php echo nl2br(htmlspecialchars($property['deposits_fees'])); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php endif; ?>

                <!-- Nearby Places -->
                <?php if (!empty($nearby_list)): ?>
                <div class="property-info-card property-sidebar-card">
                    <h4 class="property-sidebar-title">
                        🗺️ Рядом с нами
                    </h4>

                    <div class="nearby-list">
                        <?php foreach($nearby_list as $nearby): ?>
                            <div class="nearby-item">
                                <div class="nearby-content">
                                    <div class="nearby-name"><?php echo htmlspecialchars($nearby['name']); ?></div>
                                    <div class="nearby-details">
                                        <?php if (!empty($nearby['category'])): ?>
                                            <div class="nearby-detail">
                                                <span class="nearby-icon">🏷️</span>
                                                <span class="nearby-text"><?php echo htmlspecialchars($nearby['category']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($nearby['direction'])): ?>
                                            <div class="nearby-detail">
                                                <span class="nearby-icon">🧭</span>
                                                <span class="nearby-text"><?php echo htmlspecialchars($nearby['direction']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="nearby-distance">
                                    <?php echo htmlspecialchars($nearby['distance']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Payment Information -->
                <?php if(!empty($property['payment_conditions']) || !empty($payment_methods) || !empty((json_decode($property['tourist_tax']??'[]',true)?:[])['has_tourist_tax'])): ?>
                <div class="property-info-card property-sidebar-card">
                    <h4 class="property-sidebar-title">
                        💰
                        Цены и условия оплаты
                    </h4>

                    <!-- 5.1 Туристический сбор -->
                    <?php 
                    $tourist_tax = json_decode($property['tourist_tax'] ?? '{}', true) ?: [];
                    if (!empty($tourist_tax['has_tourist_tax'])): 
                    ?>
                    <div class="property-sidebar-section">
                        <h6 class="property-sidebar-subtitle">
                            🧾 Туристический сбор
                        </h6>
                        <div class="property-sidebar-info">
                            <span class="property-sidebar-amount">
                                <?php echo number_format($tourist_tax['amount_rub'] ?? 0, 0, ',', ' '); ?> ₽
                            </span>
                            <small class="property-sidebar-note">Оплачивается дополнительно</small>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 5.2 Условия предоплаты/депозит -->
                    <?php if (!empty($property['payment_conditions'])): ?>
                    <div class="property-sidebar-section">
                        <h6 class="property-sidebar-subtitle">
                            💳 Условия предоплаты
                        </h6>
                        <div class="property-sidebar-text">
                            <?php echo nl2br(htmlspecialchars($property['payment_conditions'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- 5.3 Способы оплаты -->
                    <?php if (!empty($payment_methods)): ?>
                    <div class="property-sidebar-section">
                        <h6 class="property-sidebar-subtitle">
                            💰 Способы оплаты
                        </h6>
                        <div class="property-payment-methods">
                            <?php 
                            foreach($payment_methods as $method): 
                                if (isset($payment_icons[$method])): 
                            ?>
                                <div class="property-payment-method">
                                    <?php echo $payment_icons[$method]['icon']; ?>
                                    <span><?php echo $payment_icons[$method]['name']; ?></span>
                                </div>
                            <?php 
                                endif; 
                            endforeach; 
                            ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php endif; ?>

                <!-- Reviews Section -->
                <div class="property-info-card property-sidebar-card">
                    <h4 class="property-sidebar-title">
                        ⭐ Отзывы гостей
                    </h4>
                    
                    <?php if ($total_reviews > 0): ?>
                        <div style="text-align: center; margin-bottom: 20px;">
                            <div style="font-size: 2.5rem; color: #f39c12; margin-bottom: 10px;">⭐</div>
                            <div style="font-size: 1.5rem; font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                                <?php echo $avg_rating; ?>/5
                            </div>
                            <div style="color: #718096; font-size: 0.9rem;">
                                На основе <?php echo $total_reviews; ?> отзыв<?php echo $total_reviews == 1 ? 'а' : ($total_reviews < 5 ? 'ов' : 'ов'); ?>
                            </div>
                        </div>
                        
                        <div id="reviews-preview" style="margin-bottom: 20px;">
                            <!-- Отзывы будут загружены через JavaScript -->
                        </div>
                        
                        <button class="property-btn property-btn-light property-w-100" data-gde-onclick="showAllReviews()">
                            Показать все отзывы
                        </button>
                    <?php else: ?>
                        <div style="text-align: center; padding: 20px; color: #718096;">
                            <div style="font-size: 2.5rem; margin-bottom: 10px;">⭐</div>
                            <p style="margin: 0;">Пока нет отзывов</p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in']): ?>
                        <button class="property-btn property-btn-primary property-w-100 property-mt-2" 
                                data-gde-onclick="openReviewModal()">
                            ✍️ Оставить отзыв
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Additional Info -->
            </div>
        </div> <!-- End of property-page-layout -->
    </div> <!-- End of property-container -->

    <!-- Back to top button -->
    <button id="backToTop" class="back-to-top" data-gde-onclick="scrollToTop()">
    </button>
    </div> <!-- End of property-page-content -->
    
    <!-- Leaflet для карты -->
    
    
    

    

    

    
    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
    // Gallery JavaScript - GLOBAL FUNCTIONS
    const photos = <?php 
        $totalImages = !empty($images) ? count($images) : count($gallery);
        $galleryImages = !empty($images) ? $images : array_map(function($img) { return ['file_path' => $img, 'caption' => '']; }, $gallery);
        foreach($galleryImages as &$safeImage)$safeImage['file_path']=gde_image_path($safeImage['file_path']);unset($safeImage);
        echo gde_json($galleryImages); 
    ?>;
    let currentIndex = 0;
    
    function openPhoto(index) {
        currentIndex = index;
        const lightbox = document.getElementById('photo-lightbox');
        const img = document.getElementById('lightbox-img');
        const counter = document.getElementById('current-num');
        
        if (lightbox && img && photos[index]) {
            img.src = '<?php echo BASE_URL; ?>/' + photos[index].file_path;
            counter.textContent = index + 1;
            lightbox.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeLightbox() {
        const lightbox = document.getElementById('photo-lightbox');
        if (lightbox) {
            lightbox.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
    
    function nextPhoto() {
        if (currentIndex < photos.length - 1) {
            openPhoto(currentIndex + 1);
        } else {
            openPhoto(0); // Loop to first
        }
    }
    
    function prevPhoto() {
        if (currentIndex > 0) {
            openPhoto(currentIndex - 1);
        } else {
            openPhoto(photos.length - 1); // Loop to last
        }
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('photo-lightbox');
        if (lightbox && lightbox.style.display === 'block') {
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                prevPhoto();
            } else if (e.key === 'ArrowRight') {
                nextPhoto();
            }
        }
    });
    
    // Tab functionality
    function switchTab(tabIndex) {
        // Hide all tab contents
        const tabContents = document.querySelectorAll('.tab-content');
        tabContents.forEach(content => content.classList.remove('active'));
        
        // Remove active class from all buttons
        const tabButtons = document.querySelectorAll('.tab-button');
        tabButtons.forEach(button => button.classList.remove('active'));
        
        // Show selected tab content
        const targetTab = document.getElementById('tab-' + tabIndex);
        if (targetTab) {
            targetTab.classList.add('active');
        }
        
        // Add active class to clicked button
        const targetButton = document.querySelectorAll('.tab-button')[tabIndex];
        if (targetButton) {
            targetButton.classList.add('active');
        }
    }
    
    // Инициализация компонентов
    document.addEventListener('DOMContentLoaded', function() {
        // Координаты для демонстрации (Москва)
        var lat = <?php echo (float)($property['latitude'] ?: 55.7558); ?>;
        var lng = <?php echo (float)($property['longitude'] ?: 37.6173); ?>;
        
        const mapBox=document.getElementById('property-map');if(mapBox)mapBox.innerHTML='<p style="padding:36px;background:#eef4ff;border-radius:12px">Демонстрационная карта. Адреса и координаты условные.</p>';
    });
    
    // Улучшенная функциональность кнопки "наверх"
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
    
    // Показать/скрыть кнопку при прокрутке
    window.addEventListener('scroll', function() {
        const backToTopButton = document.getElementById('backToTop');
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add('show');
        } else {
            backToTopButton.classList.remove('show');
        }
    });
    
    // Инициализация кнопки при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        const backToTopButton = document.getElementById('backToTop');
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add('show');
        }
        
        // Кнопки избранного обрабатываются в favorites.js
        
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
    });
    </script>

<!-- Модальное окно отзыва -->
<div id="reviewModal" class="booking-modal" style="display: none;">
    <div class="booking-modal-content">
        <div class="booking-modal-header">
            <h3>✍️ Оставить отзыв</h3>
            <span class="booking-modal-close" data-gde-onclick="closeReviewModal()">&times;</span>
        </div>
        <div class="booking-modal-body">
            <div class="booking-property-info">
                <h4><?php echo htmlspecialchars($property['name']); ?></h4>
                <p><?php echo htmlspecialchars($property['city']); ?></p>
            </div>

            <form id="reviewForm">
                <div class="booking-form-group">
                    <label for="rating">Оценка:</label>
                    <div class="rating-stars" style="display: flex; gap: 5px; margin-bottom: 10px;">
                        <span class="star" data-rating="1">⭐</span>
                        <span class="star" data-rating="2">⭐</span>
                        <span class="star" data-rating="3">⭐</span>
                        <span class="star" data-rating="4">⭐</span>
                        <span class="star" data-rating="5">⭐</span>
                    </div>
                    <input type="hidden" id="rating" name="rating" required>
                </div>

                <div class="booking-form-group">
                    <label for="review-text">Ваш отзыв:</label>
                    <textarea id="review-text" name="review_text" rows="5" required 
                              placeholder="Поделитесь своими впечатлениями о проживании..."></textarea>
                </div>

                <div class="booking-form-actions">
                    <button type="button" data-gde-onclick="closeReviewModal()" class="btn-cancel">Отмена</button>
                    <button type="submit" class="btn-submit">Отправить отзыв</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Модальное окно бронирования -->
<div id="bookingModal" class="booking-modal" style="display: none;">
    <div class="booking-modal-content">
        <div class="booking-modal-header">
            <h3>📅 Заявка на бронирование</h3>
            <span class="booking-modal-close" data-gde-onclick="closeBookingModal()">&times;</span>
        </div>
        <div class="booking-modal-body">
            <div class="booking-property-info">
                <h4><?php echo htmlspecialchars($property['name']); ?></h4>
                <p><?php echo htmlspecialchars($property['city']); ?></p>
            </div>
            
            <form id="bookingForm">
                <div class="booking-form-row">
                    <div class="booking-form-group">
                        <label for="checkin">Дата заезда:</label>
                        <input type="date" id="checkin" name="checkin" required>
                    </div>
                    <div class="booking-form-group">
                        <label for="checkout">Дата выезда:</label>
                        <input type="date" id="checkout" name="checkout" required>
                    </div>
                </div>
                
                <div class="booking-form-row">
                    <div class="booking-form-group">
                        <label for="adults">Взрослые:</label>
                        <select id="adults" name="adults" required>
                            <option value="1" selected>1 взрослый</option>
                            <option value="2">2 взрослых</option>
                            <option value="3">3 взрослых</option>
                            <option value="4">4 взрослых</option>
                            <option value="5">5 взрослых</option>
                            <option value="6">6 взрослых</option>
                        </select>
                    </div>
                    <div class="booking-form-group">
                        <label for="children">Дети:</label>
                        <select id="children" name="children">
                            <option value="0" selected>Без детей</option>
                            <option value="1">1 ребенок</option>
                            <option value="2">2 детей</option>
                            <option value="3">3 детей</option>
                            <option value="4">4 детей</option>
                        </select>
                    </div>
                </div>
                
                <div class="booking-guests-summary">
                    <span id="guestsSummary">Всего гостей: 1</span>
                </div>
                
                <div class="booking-form-group">
                    <label for="message">Сообщение (необязательно):</label>
                    <textarea id="message" name="message" rows="3" placeholder="Укажите особые пожелания или вопросы..."></textarea>
                </div>
                
                <div class="booking-form-actions">
                    <button type="button" data-gde-onclick="closeBookingModal()" class="btn-cancel">Отмена</button>
                    <button type="submit" class="btn-submit">Отправить заявку</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.booking-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { 
        opacity: 0;
        transform: translateY(-30px) scale(0.95);
    }
    to { 
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.booking-modal-content {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 20px;
    width: 90%;
    max-width: 550px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.1);
    animation: slideIn 0.4s ease-out;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.booking-modal-header {
    padding: 25px 25px 20px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 20px 20px 0 0;
    position: relative;
}

.booking-modal-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
    border-radius: 20px 20px 0 0;
    pointer-events: none;
}

.booking-modal-header h3 {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 600;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 1;
}

.booking-modal-close {
    font-size: 24px;
    cursor: pointer;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1;
    padding: 5px;
    border-radius: 50%;
    transition: all 0.2s ease;
    position: relative;
    z-index: 1;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.booking-modal-close:hover {
    color: white;
    background: rgba(255, 255, 255, 0.1);
    transform: scale(1.1);
}

.booking-modal-body {
    padding: 25px;
}

.booking-property-info {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    border: 1px solid rgba(0, 0, 0, 0.05);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.booking-property-info h4 {
    margin: 0 0 5px 0;
    color: #333;
}

.booking-property-info p {
    margin: 0;
    color: #666;
}

.booking-form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.booking-form-group {
    flex: 1;
    margin-bottom: 20px;
}

.booking-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2d3748;
    font-size: 0.95rem;
}

.booking-form-group input,
.booking-form-group select,
.booking-form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 15px;
    box-sizing: border-box;
    transition: all 0.3s ease;
    background: white;
    font-family: inherit;
}

.booking-form-group input:focus,
.booking-form-group select:focus,
.booking-form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-1px);
}

.booking-form-group input:hover,
.booking-form-group select:hover,
.booking-form-group textarea:hover {
    border-color: #cbd5e0;
}

.booking-guests-summary {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    padding: 16px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    border: 1px solid rgba(25, 118, 210, 0.1);
    box-shadow: 0 2px 8px rgba(25, 118, 210, 0.08);
    text-align: center;
}

.booking-guests-summary span {
    font-weight: 500;
    color: #1976d2;
}

.booking-form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid rgba(0, 0, 0, 0.08);
}

.btn-cancel {
    padding: 14px 28px;
    border: 2px solid #e2e8f0;
    background: white;
    color: #4a5568;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
}

.btn-cancel:hover {
    background: #f7fafc;
    border-color: #cbd5e0;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.btn-submit {
    padding: 14px 28px;
    border: none;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-submit:active {
    transform: translateY(0);
}
.btn-submit:disabled {
    background: linear-gradient(135deg, #cbd5e0 0%, #a0aec0 100%);
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

@media (max-width: 768px) {
    .booking-form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .booking-modal-content {
        width: 95%;
        margin: 10px;
        border-radius: 16px;
    }
    
    .booking-modal-header {
        padding: 20px;
        border-radius: 16px 16px 0 0;
    }
    
    .booking-modal-header h3 {
        font-size: 1.2rem;
    }
    
    .booking-modal-body {
        padding: 20px;
    }
    
    .booking-form-actions {
        flex-direction: column;
        gap: 12px;
    }
    
    .btn-cancel,
    .btn-submit {
        width: 100%;
        padding: 16px;
        font-size: 16px;
    }
}

.rating-stars .star {
    cursor: pointer;
    font-size: 1.5rem;
    transition: all 0.2s ease;
    opacity: 0.3;
}

.rating-stars .star:hover,
.rating-stars .star.active {
    opacity: 1;
    transform: scale(1.1);
}

.rating-stars .star.active {
    filter: drop-shadow(0 0 5px #f39c12);
}
</style>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
function openBookingModal() {
    <?php if (!isset($_SESSION['guest_logged_in']) || !$_SESSION['guest_logged_in']): ?>
        alert('Для создания заявки на бронирование необходимо войти в систему как гость.');
        return;
    <?php endif; ?>
    
    // Устанавливаем минимальную дату (завтра)
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const minDate = tomorrow.toISOString().split('T')[0];
    
    document.getElementById('checkin').min = minDate;
    document.getElementById('checkout').min = minDate;
    
    document.getElementById('bookingModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeBookingModal() {
    document.getElementById('bookingModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    document.getElementById('bookingForm').reset();
}

// Обработка изменения даты заезда
document.getElementById('checkin').addEventListener('change', function() {
    const checkinDate = new Date(this.value);
    const minCheckout = new Date(checkinDate);
    minCheckout.setDate(minCheckout.getDate() + 1);
    
    document.getElementById('checkout').min = minCheckout.toISOString().split('T')[0];
    
    // Если дата выезда раньше минимальной, сбрасываем её
    const checkoutInput = document.getElementById('checkout');
    if (checkoutInput.value && new Date(checkoutInput.value) <= checkinDate) {
        checkoutInput.value = '';
    }
});

// Обновление суммарной информации о гостях
function updateGuestsSummary() {
    const adults = parseInt(document.getElementById('adults').value);
    const children = parseInt(document.getElementById('children').value);
    const total = adults + children;
    
    let summary = `Всего гостей: ${total}`;
    if (children > 0) {
        summary += ` (${adults} взрослых, ${children} детей)`;
    }
    
    document.getElementById('guestsSummary').textContent = summary;
}

// Добавляем обработчики для селектов
document.getElementById('adults').addEventListener('change', updateGuestsSummary);
document.getElementById('children').addEventListener('change', updateGuestsSummary);

// Обработка отправки формы
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const adults = parseInt(document.getElementById('adults').value);
    const children = parseInt(document.getElementById('children').value);
    
    const formData = {
        property_id: <?php echo $property_id; ?>,
        check_in: document.getElementById('checkin').value,
        check_out: document.getElementById('checkout').value,
        adults_count: adults,
        children_count: children,
        guests_count: adults + children, // Для обратной совместимости
        message: document.getElementById('message').value
    };
    
    // Валидация
    if (!formData.check_in || !formData.check_out) {
        alert('Пожалуйста, выберите даты заезда и выезда');
        return;
    }
    
    const checkinDate = new Date(formData.check_in);
    const checkoutDate = new Date(formData.check_out);
    
    if (checkoutDate <= checkinDate) {
        alert('Дата выезда должна быть позже даты заезда');
        return;
    }
    
    // Отправляем заявку
    const submitBtn = document.querySelector('.btn-submit');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Отправляем...';
    
    fetch('/api/booking-requests.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Заявка успешно отправлена! Владелец отеля свяжется с вами в ближайшее время.');
            closeBookingModal();
        } else {
            alert('Ошибка: ' + (data.error || 'Неизвестная ошибка'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при отправке заявки');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Отправить заявку';
    });
});

// Закрытие модального окна по клику вне его
document.getElementById('bookingModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBookingModal();
    }
});

// Функции для отзывов
function openReviewModal() {
    document.getElementById('reviewModal').style.display = 'flex';
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
    document.getElementById('reviewForm').reset();
    document.getElementById('rating').value = '';
    document.querySelectorAll('.star').forEach(star => star.classList.remove('active'));
}

// Обработка рейтинга звездочками
document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.dataset.rating;
        document.getElementById('rating').value = rating;
        
        document.querySelectorAll('.star').forEach((s, index) => {
            if (index < rating) {
                s.classList.add('active');
            } else {
                s.classList.remove('active');
            }
        });
    });
    
    star.addEventListener('mouseenter', function() {
        const rating = this.dataset.rating;
        document.querySelectorAll('.star').forEach((s, index) => {
            if (index < rating) {
                s.style.opacity = '1';
            } else {
                s.style.opacity = '0.3';
            }
        });
    });
});

document.querySelector('.rating-stars').addEventListener('mouseleave', function() {
    const currentRating = document.getElementById('rating').value;
    document.querySelectorAll('.star').forEach((s, index) => {
        if (index < currentRating) {
            s.style.opacity = '1';
        } else {
            s.style.opacity = '0.3';
        }
    });
});

// Отправка отзыва
document.getElementById('reviewForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        property_id: <?php echo $property_id; ?>,
        rating: document.getElementById('rating').value,
        review_text: document.getElementById('review-text').value
    };
    
    if (!formData.rating) {
        alert('Пожалуйста, поставьте оценку');
        return;
    }
    
    const submitBtn = document.querySelector('#reviewForm .btn-submit');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Отправляем...';
    
    fetch('/api/reviews.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Отзыв успешно отправлен!');
            closeReviewModal();
            location.reload(); // Перезагружаем страницу для обновления отзывов
        } else {
            alert('Ошибка: ' + (data.error || 'Неизвестная ошибка'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при отправке отзыва');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Отправить отзыв';
    });
});

// Функция для начала чата
function startChat(propertyId) {
    // Перенаправляем в личный кабинет на вкладку чата с параметром объекта
    window.location.href = '/guest-dashboard#chat';
}

// Закрытие модального окна отзыва по клику вне его
document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReviewModal();
    }
});
</script>

<?php
// Подключаем footer
require_once dirname(__DIR__) . '/includes/footer.php';
?>
