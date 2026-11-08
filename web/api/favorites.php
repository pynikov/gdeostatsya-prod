<?php
require_once __DIR__ . '/../includes/security.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';

header('Content-Type: application/json');

// Проверяем авторизацию гостя
if (!isset($_SESSION['guest_logged_in']) || !$_SESSION['guest_logged_in']) {
    http_response_code(401);
    echo gde_json(['error' => 'Необходима авторизация']);
    exit;
}

$guest_id = $_SESSION['guest_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'POST') {
        // Добавить в избранное
        $input = json_decode(file_get_contents('php://input'), true);
        $property_id = intval($input['property_id'] ?? 0);
        
        if (!$property_id) {
            http_response_code(400);
            echo gde_json(['error' => 'Не указан ID объекта']);
            exit;
        }
        
        // Проверяем, существует ли объект
        $stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo gde_json(['error' => 'Объект не найден']);
            exit;
        }
        
        // Добавляем в избранное (или игнорируем, если уже есть)
        $stmt = $pdo->prepare("INSERT IGNORE INTO favorites (guest_id, property_id) VALUES (?, ?)");
        $stmt->execute([$guest_id, $property_id]);
        
        echo gde_json(['success' => true, 'message' => 'Добавлено в избранное']);
        
    } elseif ($method === 'DELETE') {
        // Удалить из избранного
        $property_id = intval($_GET['property_id'] ?? 0);
        
        if (!$property_id) {
            http_response_code(400);
            echo gde_json(['error' => 'Не указан ID объекта']);
            exit;
        }
        
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE guest_id = ? AND property_id = ?");
        $stmt->execute([$guest_id, $property_id]);
        
        echo gde_json(['success' => true, 'message' => 'Удалено из избранного']);
        
    } elseif ($method === 'GET') {
        // Получить список избранного или проверить статус
        if (isset($_GET['property_id'])) {
            // Проверить, в избранном ли объект
            $property_id = intval($_GET['property_id']);
            $stmt = $pdo->prepare("SELECT id FROM favorites WHERE guest_id = ? AND property_id = ?");
            $stmt->execute([$guest_id, $property_id]);
            $is_favorite = $stmt->fetch() ? true : false;
            
            echo gde_json(['is_favorite' => $is_favorite]);
        } else {
            // Получить все избранные объекты с первым изображением
            $stmt = $pdo->prepare("
                SELECT p.*, f.created_at as favorite_date,
                       (SELECT pi.file_path FROM property_images pi 
                        WHERE pi.property_id = p.id 
                        ORDER BY pi.sort_order ASC, pi.id ASC 
                        LIMIT 1) as main_image
                FROM favorites f 
                JOIN properties p ON f.property_id = p.id 
                WHERE f.guest_id = ? 
                ORDER BY f.created_at DESC
            ");
            $stmt->execute([$guest_id]);
            $favorites = $stmt->fetchAll();
            
            echo gde_json(['favorites' => $favorites]);
        }
    } else {
        http_response_code(405);
        echo gde_json(['error' => 'Метод не поддерживается']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo gde_json(['error' => 'Ошибка сервера: ' . 'Ошибка обработки данных']);
}
?>
