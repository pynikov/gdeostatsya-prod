<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'owner') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: owners.php');
    exit;
}

$property_id = intval($_POST['property_id'] ?? 0);
$block = intval($_POST['block'] ?? 0);

if (!$property_id || !$block) {
    $_SESSION['error'] = 'Неверные параметры запроса';
    header('Location: property-edit.php?id=' . $property_id);
    exit;
}

// Проверка прав доступа к объекту
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND owner_id = ?");
$stmt->execute([$property_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    $_SESSION['error'] = 'Нет доступа к этому объекту';
    header('Location: owners.php');
    exit;
}

try {
    switch ($block) {
        case 1:
            saveBlock1($pdo, $property_id, $_POST);
            break;
        case 2:
            saveBlock2($pdo, $property_id, $_POST);
            break;
        case 3:
            saveBlock3($pdo, $property_id, $_POST);
            break;
        case 4:
            saveBlock4($pdo, $property_id, $_POST);
            break;
        case 5:
            saveBlock5($pdo, $property_id, $_POST);
            break;
        case 6:
            saveBlock6($pdo, $property_id, $_POST);
            break;
        case 7:
            saveBlock7($pdo, $property_id, $_POST);
            break;
        case 8:
            saveBlock8($pdo, $property_id, $_POST);
            break;
        case 9:
            saveBlock9($pdo, $property_id, $_POST);
            break;
        case 10:
            saveBlock10($pdo, $property_id, $_POST);
            break;
        default:
            throw new Exception('Неизвестный блок');
    }
    
    $_SESSION['success'] = "Блок {$block} успешно сохранен";
} catch (Exception $e) {
    $_SESSION['error'] = 'Ошибка сохранения: ' . 'Ошибка обработки данных';
}

header('Location: property-edit.php?id=' . $property_id);
exit;

// Функция сохранения блока 9: Описание и медиа
function saveBlock9($pdo, $property_id, $data) {
    // Валидация обязательных полей
    $short_description = trim($data['short_description'] ?? '');
    $full_description = trim($data['full_description'] ?? '');
    
    if (empty($short_description)) {
        throw new Exception('Краткое описание обязательно для заполнения');
    }
    
    if (empty($full_description)) {
        throw new Exception('Детальное описание обязательно для заполнения');
    }
    
    // Валидация длины краткого описания
    $short_text_length = mb_strlen(strip_tags($short_description));
    if ($short_text_length < 100) {
        throw new Exception('Краткое описание слишком короткое (минимум 100 символов)');
    }
    
    if ($short_text_length > 1000) {
        throw new Exception('Краткое описание слишком длинное (максимум 1000 символов)');
    }
    
    // Валидация длины детального описания
    $full_text_length = mb_strlen(strip_tags($full_description));
    if ($full_text_length < 200) {
        throw new Exception('Детальное описание слишком короткое (минимум 200 символов)');
    }
    
    // Проверка наличия хотя бы одного изображения
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM property_images WHERE property_id = ?");
    $stmt->execute([$property_id]);
    $image_count = $stmt->fetchColumn();
    
    if ($image_count == 0) {
        throw new Exception('Необходимо загрузить хотя бы одно изображение в галерею');
    }
    
    // Обновление данных в базе
    $stmt = $pdo->prepare("
        UPDATE properties 
        SET short_description = ?, 
            full_description = ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    
    $stmt->execute([
        $short_description,
        $full_description,
        $property_id
    ]);
    
    // Обновление JSON галереи на основе данных из property_images
    updateGalleryJson($pdo, $property_id);
}

// Функция обновления JSON галереи
function updateGalleryJson($pdo, $property_id) {
    $stmt = $pdo->prepare("
        SELECT filename, original_name, file_path, caption, sort_order, is_cover
        FROM property_images 
        WHERE property_id = ? 
        ORDER BY sort_order ASC, id ASC
    ");
    $stmt->execute([$property_id]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $gallery = [];
    foreach ($images as $image) {
        $gallery[] = [
            'url' => $image['file_path'],
            'caption' => $image['caption'] ?: '',
            'sortOrder' => (int)$image['sort_order'],
            'is_cover' => (bool)$image['is_cover']
        ];
    }
    
    // Обновляем JSON поле gallery
    $stmt = $pdo->prepare("UPDATE properties SET gallery = ? WHERE id = ?");
    $stmt->execute([gde_json($gallery), $property_id]);
}

// Заглушки для других блоков (будут реализованы позже)
function saveBlock1($pdo, $property_id, $data) {
    // Получаем данные из формы
    $name = trim($data['name'] ?? '');
    $city = trim($data['city'] ?? '');
    $address = trim($data['address'] ?? '');
    $type = trim($data['type'] ?? '');
    $official_stars = intval($data['official_stars'] ?? 0);
    $short_description = trim($data['short_description'] ?? '');
    
    if (empty($name)) {
        throw new Exception('Название объекта обязательно для заполнения');
    }
    
    // Генерируем уникальный slug
    $slug = createUniqueSlug($name, $city, $property_id);
    
    // Обновляем данные в базе
    $stmt = $pdo->prepare("
        UPDATE properties 
        SET name = ?, city = ?, address = ?, type = ?, 
            official_stars = ?, short_description = ?, slug = ?, updated_at = NOW()
        WHERE id = ?
    ");
    
    $stmt->execute([
        $name, $city, $address, $type, 
        $official_stars, $short_description, $slug, $property_id
    ]);
    
    // Обновляем блок в property_blocks
    $stmt = $pdo->prepare("
        INSERT INTO property_blocks (property_id, block_number, is_completed, updated_at) 
        VALUES (?, 1, 1, NOW()) 
        ON DUPLICATE KEY UPDATE is_completed = 1, updated_at = NOW()
    ");
    $stmt->execute([$property_id]);
}

function saveBlock2($pdo, $property_id, $data) {
    throw new Exception('Блок 2 еще не реализован');
}

function saveBlock3($pdo, $property_id, $data) {
    throw new Exception('Блок 3 еще не реализован');
}

function saveBlock4($pdo, $property_id, $data) {
    throw new Exception('Блок 4 еще не реализован');
}

function saveBlock5($pdo, $property_id, $data) {
    throw new Exception('Блок 5 еще не реализован');
}

function saveBlock6($pdo, $property_id, $data) {
    throw new Exception('Блок 6 еще не реализован');
}

function saveBlock7($pdo, $property_id, $data) {
    throw new Exception('Блок 7 еще не реализован');
}

function saveBlock8($pdo, $property_id, $data) {
    throw new Exception('Блок 8 еще не реализован');
}

// Функция сохранения блока 10: Правила и политики
function saveBlock10($pdo, $property_id, $data) {
    // Подготовка данных
    $checkin_checkout = trim($data['checkin_checkout'] ?? '');
    $early_late_policy = trim($data['early_late_policy'] ?? '');
    $children_extra_beds = trim($data['children_extra_beds'] ?? '');
    $pets_policy = trim($data['pets_policy'] ?? '');
    $guest_documents = trim($data['guest_documents'] ?? '');
    $deposits_fees = trim($data['deposits_fees'] ?? '');
    
    // Обработка условий отмены
    $cancellation_conditions = [];
    if (isset($data['cancellation']) && is_array($data['cancellation'])) {
        foreach ($data['cancellation'] as $condition) {
            if (!empty(trim($condition['condition'] ?? ''))) {
                $cancellation_conditions[] = [
                    'condition' => trim($condition['condition']),
                    'order' => intval($condition['order'] ?? 1)
                ];
            }
        }
        
        // Сортировка по порядку
        usort($cancellation_conditions, function($a, $b) {
            return $a['order'] - $b['order'];
        });
    }
    
    // Обновление данных в базе
    $stmt = $pdo->prepare("
        UPDATE properties 
        SET checkin_checkout = ?, 
            early_late_policy = ?,
            children_extra_beds = ?,
            pets_policy = ?,
            guest_documents = ?,
            cancellation_prepayment = ?,
            deposits_fees = ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    
    $stmt->execute([
        $checkin_checkout ?: null,
        $early_late_policy ?: null,
        $children_extra_beds ?: null,
        $pets_policy ?: null,
        $guest_documents ?: null,
        !empty($cancellation_conditions) ? gde_json($cancellation_conditions) : null,
        $deposits_fees ?: null,
        $property_id
    ]);
}
?>
