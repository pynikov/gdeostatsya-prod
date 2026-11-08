<?php
require_once __DIR__ . '/../includes/security.php';
require_once dirname(__DIR__) . '/includes/config.php';

// Устанавливаем заголовки для JSON ответа
header('Content-Type: application/json');

// Проверяем авторизацию владельца
$owner_logged_in = isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'];
if (!$owner_logged_in) {
    http_response_code(403);
    echo gde_json(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

// Проверяем метод запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo gde_json(['success' => false, 'error' => 'Метод не разрешен']);
    exit;
}

// Получаем данные из запроса
$input = json_decode(file_get_contents('php://input'), true);
$property_id = isset($input['property_id']) ? (int)$input['property_id'] : 0;

if (!$property_id) {
    echo gde_json(['success' => false, 'error' => 'Не указан ID объекта']);
    exit;
}

$owner_id = $_SESSION['owner_id'];
$pdo = getDBConnection();

try {
    // Начинаем транзакцию
    $pdo->beginTransaction();
    
    // Проверяем, что объект принадлежит текущему владельцу
    $stmt = $pdo->prepare("SELECT id, name FROM properties WHERE id = ? AND owner_id = ?");
    $stmt->execute([$property_id, $owner_id]);
    $property = $stmt->fetch();
    
    if (!$property) {
        $pdo->rollBack();
        echo gde_json(['success' => false, 'error' => 'Объект не найден или не принадлежит вам']);
        exit;
    }
    
    // Получаем все изображения для удаления файлов
    $stmt = $pdo->prepare("SELECT file_path FROM property_images WHERE property_id = ?");
    $stmt->execute([$property_id]);
    $images = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Удаляем файлы изображений
    foreach ($images as $image_path) {
        $full_path = dirname(__DIR__) . '/' . $image_path;
        if (file_exists($full_path)) {
            unlink($full_path);
        }
    }
    
    // Удаляем папку с изображениями объекта
    $property_folder = dirname(__DIR__) . '/uploads/properties/' . $property_id;
    if (is_dir($property_folder)) {
        // Рекурсивно удаляем папку и все её содержимое
        function deleteDirectory($dir) {
            if (!is_dir($dir)) return false;
            
            $files = array_diff(scandir($dir), array('.', '..'));
            foreach ($files as $file) {
                $path = $dir . '/' . $file;
                if (is_dir($path)) {
                    deleteDirectory($path);
                } else {
                    unlink($path);
                }
            }
            return rmdir($dir);
        }
        
        deleteDirectory($property_folder);
    }
    
    // Функция для проверки существования таблицы
    function tableExists($pdo, $tableName) {
        try {
            $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
            $stmt->execute([$tableName]);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    // Удаляем записи из связанных таблиц (только если таблицы существуют)
    
    // 1. Удаляем изображения из базы данных
    if (tableExists($pdo, 'property_images')) {
        $stmt = $pdo->prepare("DELETE FROM property_images WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 2. Удаляем блоки данных объекта
    if (tableExists($pdo, 'property_blocks')) {
        $stmt = $pdo->prepare("DELETE FROM property_blocks WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 3. Удаляем отзывы
    if (tableExists($pdo, 'reviews')) {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 4. Удаляем бронирования
    if (tableExists($pdo, 'bookings')) {
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 5. Удаляем избранное
    if (tableExists($pdo, 'favorites')) {
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 6. Удаляем просмотры
    if (tableExists($pdo, 'property_views')) {
        $stmt = $pdo->prepare("DELETE FROM property_views WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 7. Удаляем категории комнат (если есть такая таблица)
    if (tableExists($pdo, 'room_categories')) {
        $stmt = $pdo->prepare("DELETE FROM room_categories WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 8. Удаляем удобства объекта (если есть такая таблица)
    if (tableExists($pdo, 'property_amenities')) {
        $stmt = $pdo->prepare("DELETE FROM property_amenities WHERE property_id = ?");
        $stmt->execute([$property_id]);
    }
    
    // 9. Наконец, удаляем сам объект
    $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ? AND owner_id = ?");
    $stmt->execute([$property_id, $owner_id]);
    
    // Подтверждаем транзакцию
    $pdo->commit();
    
    echo gde_json([
        'success' => true, 
        'message' => 'Объект "' . $property['name'] . '" успешно удален'
    ]);
    
} catch (Exception $e) {
    // Откатываем транзакцию в случае ошибки
    $pdo->rollBack();
    

    echo gde_json([
        'success' => false, 
        'error' => 'Ошибка при удалении объекта: ' . 'Ошибка обработки данных'
    ]);
}
?>
