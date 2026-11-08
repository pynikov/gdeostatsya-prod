<?php
require_once __DIR__ . '/../includes/security.php';
require_once dirname(__DIR__) . '/includes/config.php';

// Проверяем авторизацию владельца
$owner_logged_in = isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'];
if (!$owner_logged_in) {
    header('Location: /login.php');
    exit;
}

$owner_id = $_SESSION['owner_id'];
$pdo = getDBConnection();

// Получаем данные владельца
$stmt = $pdo->prepare("SELECT * FROM owners WHERE id = ?");
$stmt->execute([$owner_id]);
$owner_data = $stmt->fetch();

// Создаем новый объект если это POST запрос
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Блок 1 - основные поля
        $name = trim($_POST['name'] ?? '');
        $name_en = trim($_POST['name_en'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $official_stars = intval($_POST['official_stars'] ?? 0);
        $rooms_total = intval($_POST['rooms_total'] ?? 1);
        
        // Блок 3 - адрес
        $address_region = trim($_POST['address_region'] ?? '');
        $address_city = trim($_POST['address_city'] ?? '');
        $address_street = trim($_POST['address_street'] ?? '');
        $address_house = trim($_POST['address_house'] ?? '');
        
        // Валидация обязательных полей
        if (empty($name)) {
            throw new Exception('Название объекта обязательно для заполнения');
        }
        
        if (empty($type)) {
            throw new Exception('Тип объекта обязателен для заполнения');
        }
        
        if (empty($address_city)) {
            throw new Exception('Город обязателен для заполнения');
        }
        
        if (empty($address_street)) {
            throw new Exception('Улица обязательна для заполнения');
        }
        
        if (empty($address_house)) {
            throw new Exception('Номер дома обязателен для заполнения');
        }
        
        // Формируем полный адрес для совместимости
        $full_address = trim($address_street . ', ' . $address_house);
        
        // Генерируем уникальный slug
        $slug = createUniqueSlug($name, $address_city);
        
        // Создаем новый объект
        $stmt = $pdo->prepare("
            INSERT INTO properties (
                owner_id, name, name_en, type, official_stars, rooms_total, 
                address, city, address_country, address_region, address_city, 
                address_street, address_house, slug, status, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Россия', ?, ?, ?, ?, ?, 'active', NOW(), NOW())
        ");
        
        $stmt->execute([
            $owner_id, $name, $name_en, $type, $official_stars, $rooms_total,
            $full_address, $address_city, $address_region, $address_city,
            $address_street, $address_house, $slug
        ]);
        
        $new_property_id = $pdo->lastInsertId();
        
        // Создаем запись о завершении блока 1
        $block_data = gde_json([
            'completed_at' => date('Y-m-d H:i:s'),
            'fields_filled' => [
                'name' => !empty($name),
                'name_en' => !empty($name_en),
                'type' => !empty($type),
                'official_stars' => isset($official_stars),
                'rooms_total' => !empty($rooms_total)
            ]
        ]);
        
        $stmt = $pdo->prepare("
            INSERT INTO property_blocks (property_id, block_number, block_data, is_completed, updated_at) 
            VALUES (?, 1, ?, 0, NOW())
        ");
        $stmt->execute([$new_property_id, $block_data]);
        
        // Перенаправляем на редактирование созданного объекта с сообщением об успешном создании
        header("Location: property-edit.php?id={$new_property_id}&created=1");
        exit;
        
    } catch (Exception $e) {
        $error_message = 'Ошибка обработки данных';
    }
}

$page_title = 'Создание нового объекта - ГдеОстаться.ру';
include dirname(__DIR__) . '/includes/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/property-edit.css">

<main>
    <div class="property-edit-container">
        <div class="container">
            <div class="property-edit-header">
                <h1>🏨 Создание нового объекта</h1>
                <p>Заполните основную информацию о вашем объекте размещения</p>
                <a href="<?php echo BASE_URL; ?>/owners.php" class="btn btn-secondary">← Вернуться в кабинет</a>
            </div>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <div class="property-edit-content">
                <form method="POST" class="property-form">
                    <div class="form-section">
                        <h2>1.1 Основная информация</h2>
                        
                        <div class="form-group">
                            <label for="name">Название объекта *</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                   placeholder="Например: Отель 'Московский'">
                        </div>

                        <div class="form-group">
                            <label for="name_en">Название на английском</label>
                            <input type="text" id="name_en" name="name_en" 
                                   value="<?php echo htmlspecialchars($_POST['name_en'] ?? ''); ?>"
                                   placeholder="Например: Moscow Hotel">
                        </div>

                        <h3>1.2 Классификация</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="type">Тип объекта *</label>
                                <select id="type" name="type" required>
                                    <option value="">Выберите тип</option>
                                    <option value="hotel" <?php echo ($_POST['type'] ?? '') === 'hotel' ? 'selected' : ''; ?>>Гостиница</option>
                                    <option value="apartment" <?php echo ($_POST['type'] ?? '') === 'apartment' ? 'selected' : ''; ?>>Апартаменты</option>
                                    <option value="apart-hotel" <?php echo ($_POST['type'] ?? '') === 'apart-hotel' ? 'selected' : ''; ?>>Апарт-отель</option>
                                    <option value="guesthouse" <?php echo ($_POST['type'] ?? '') === 'guesthouse' ? 'selected' : ''; ?>>Гестхаус</option>
                                    <option value="hostel" <?php echo ($_POST['type'] ?? '') === 'hostel' ? 'selected' : ''; ?>>Хостел</option>
                                    <option value="villa" <?php echo ($_POST['type'] ?? '') === 'villa' ? 'selected' : ''; ?>>Вилла</option>
                                    <option value="cottage" <?php echo ($_POST['type'] ?? '') === 'cottage' ? 'selected' : ''; ?>>Коттедж</option>
                                    <option value="camping" <?php echo ($_POST['type'] ?? '') === 'camping' ? 'selected' : ''; ?>>Кемпинг</option>
                                    <option value="sanatorium" <?php echo ($_POST['type'] ?? '') === 'sanatorium' ? 'selected' : ''; ?>>Санаторий</option>
                                    <option value="pension" <?php echo ($_POST['type'] ?? '') === 'pension' ? 'selected' : ''; ?>>Пансионат</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="official_stars">Официальная звездность *</label>
                                <select id="official_stars" name="official_stars" required>
                                    <option value="0" <?php echo ($_POST['official_stars'] ?? 0) == 0 ? 'selected' : ''; ?>>0 звёзд</option>
                                    <option value="1" <?php echo ($_POST['official_stars'] ?? 0) == 1 ? 'selected' : ''; ?>>1 звезда</option>
                                    <option value="2" <?php echo ($_POST['official_stars'] ?? 0) == 2 ? 'selected' : ''; ?>>2 звезды</option>
                                    <option value="3" <?php echo ($_POST['official_stars'] ?? 0) == 3 ? 'selected' : ''; ?>>3 звезды</option>
                                    <option value="4" <?php echo ($_POST['official_stars'] ?? 0) == 4 ? 'selected' : ''; ?>>4 звезды</option>
                                    <option value="5" <?php echo ($_POST['official_stars'] ?? 0) == 5 ? 'selected' : ''; ?>>5 звёзд</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="rooms_total">Количество номеров в отеле *</label>
                            <input type="number" id="rooms_total" name="rooms_total" required min="1"
                                   value="<?php echo htmlspecialchars($_POST['rooms_total'] ?? '1'); ?>"
                                   placeholder="Например: 120">
                        </div>
                    </div>

                    <div class="form-section">
                        <h2>3.1 Полный адрес</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="address_region">Регион/область</label>
                                <input type="text" id="address_region" name="address_region" 
                                       value="<?php echo htmlspecialchars($_POST['address_region'] ?? ''); ?>"
                                       placeholder="Например: Московская область">
                            </div>
                            
                            <div class="form-group">
                                <label for="address_city">Город/населенный пункт *</label>
                                <input type="text" id="address_city" name="address_city" required
                                       value="<?php echo htmlspecialchars($_POST['address_city'] ?? ''); ?>"
                                       placeholder="Например: Москва">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="address_street">Улица *</label>
                                <input type="text" id="address_street" name="address_street" required
                                       value="<?php echo htmlspecialchars($_POST['address_street'] ?? ''); ?>"
                                       placeholder="Например: ул. Тверская">
                            </div>
                            
                            <div class="form-group">
                                <label for="address_house">Дом/корпус *</label>
                                <input type="text" id="address_house" name="address_house" required
                                       value="<?php echo htmlspecialchars($_POST['address_house'] ?? ''); ?>"
                                       placeholder="Например: 15">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            ✅ Создать объект и перейти к заполнению
                        </button>
                        <a href="<?php echo BASE_URL; ?>/owners.php" class="btn btn-secondary">
                            ❌ Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
