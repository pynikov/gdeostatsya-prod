<?php
require_once __DIR__ . '/../includes/security.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Подключение к базе данных
$pdo = getDBConnection();

// Проверяем авторизацию гостя
$is_guest = isset($_SESSION['guest_id']) && !empty($_SESSION['guest_id']);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        handleGetReviews();
        break;
    case 'POST':
        if (!$is_guest) {
            http_response_code(401);
            echo gde_json(['error' => 'Необходима авторизация гостя']);
            exit;
        }
        handleCreateReview();
        break;
    case 'PUT':
        if (!$is_guest) {
            http_response_code(401);
            echo gde_json(['error' => 'Необходима авторизация гостя']);
            exit;
        }
        handleUpdateReview();
        break;
    case 'DELETE':
        if (!$is_guest) {
            http_response_code(401);
            echo gde_json(['error' => 'Необходима авторизация гостя']);
            exit;
        }
        handleDeleteReview();
        break;
    default:
        http_response_code(405);
        echo gde_json(['error' => 'Метод не поддерживается']);
        break;
}

function handleGetReviews() {
    global $pdo, $is_guest;
    
    $property_id = $_GET['property_id'] ?? null;
    $guest_reviews = $_GET['guest_reviews'] ?? false;
    $page = max(1, intval($_GET['page'] ?? 1));
    $limit = max(1, min(50, intval($_GET['limit'] ?? 10)));
    $offset = ($page - 1) * $limit;
    
    try {
        if ($guest_reviews && $is_guest) {
            // Получаем отзывы конкретного гостя
            $sql = "
                SELECT r.*, p.name as property_name, p.city,
                       CASE WHEN TIMESTAMPDIFF(DAY, r.created_at, NOW()) <= 7 THEN 1 ELSE 0 END as can_edit
                FROM guest_reviews r
                JOIN properties p ON r.property_id = p.id
                WHERE r.guest_id = ?
                ORDER BY r.created_at DESC
                LIMIT " . intval($limit) . " OFFSET " . intval($offset);
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_SESSION['guest_id']]);
            $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Получаем общее количество отзывов гостя
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM guest_reviews WHERE guest_id = ?");
            $stmt->execute([$_SESSION['guest_id']]);
            $total = $stmt->fetchColumn();
            
        } elseif ($property_id) {
            // Получаем отзывы для конкретного объекта
            $guest_id = $is_guest ? $_SESSION['guest_id'] : 0;
            $sql = "
                SELECT r.*, g.first_name, g.last_name,
                       CASE WHEN r.guest_id = ? THEN 1 ELSE 0 END as is_own_review,
                       CASE WHEN r.guest_id = ? AND TIMESTAMPDIFF(DAY, r.created_at, NOW()) <= 7 THEN 1 ELSE 0 END as can_edit
                FROM guest_reviews r
                JOIN guests g ON r.guest_id = g.id
                WHERE r.property_id = ?
                ORDER BY r.created_at DESC
                LIMIT " . intval($limit) . " OFFSET " . intval($offset);
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$guest_id, $guest_id, $property_id]);
            $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Получаем общее количество отзывов для объекта
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM guest_reviews WHERE property_id = ?");
            $stmt->execute([$property_id]);
            $total = $stmt->fetchColumn();
            
        } else {
            http_response_code(400);
            echo gde_json(['error' => 'Не указан property_id']);
            return;
        }
        
        echo gde_json([
            'success' => true,
            'reviews' => $reviews,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => intval($total),
                'pages' => ceil($total / $limit)
            ]
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при получении отзывов: ' . 'Ошибка обработки данных']);
    }
}

function handleCreateReview() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['property_id']) || !isset($input['rating']) || !isset($input['review_text'])) {
        http_response_code(400);
        echo gde_json(['error' => 'Некорректные данные']);
        return;
    }
    
    $property_id = intval($input['property_id']);
    $rating = intval($input['rating']);
    $review_text = trim($input['review_text']);
    
    if ($rating < 1 || $rating > 5) {
        http_response_code(400);
        echo gde_json(['error' => 'Рейтинг должен быть от 1 до 5']);
        return;
    }
    
    if (empty($review_text)) {
        http_response_code(400);
        echo gde_json(['error' => 'Текст отзыва не может быть пустым']);
        return;
    }
    
    try {
        // Проверяем, что объект существует
        $stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo gde_json(['error' => 'Объект не найден']);
            return;
        }
        
        // Проверяем, что гость еще не оставлял отзыв для этого объекта
        $stmt = $pdo->prepare("SELECT id FROM guest_reviews WHERE guest_id = ? AND property_id = ?");
        $stmt->execute([$_SESSION['guest_id'], $property_id]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo gde_json(['error' => 'Вы уже оставляли отзыв для этого объекта']);
            return;
        }
        
        // Создаем отзыв
        $stmt = $pdo->prepare("
            INSERT INTO guest_reviews (guest_id, property_id, rating, review_text, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$_SESSION['guest_id'], $property_id, $rating, $review_text]);
        
        echo gde_json(['success' => true, 'message' => 'Отзыв успешно добавлен']);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при создании отзыва: ' . 'Ошибка обработки данных']);
    }
}

function handleUpdateReview() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['review_id']) || !isset($input['rating']) || !isset($input['review_text'])) {
        http_response_code(400);
        echo gde_json(['error' => 'Некорректные данные']);
        return;
    }
    
    $review_id = intval($input['review_id']);
    $rating = intval($input['rating']);
    $review_text = trim($input['review_text']);
    
    if ($rating < 1 || $rating > 5) {
        http_response_code(400);
        echo gde_json(['error' => 'Рейтинг должен быть от 1 до 5']);
        return;
    }
    
    if (empty($review_text)) {
        http_response_code(400);
        echo gde_json(['error' => 'Текст отзыва не может быть пустым']);
        return;
    }
    
    try {
        // Проверяем, что отзыв принадлежит текущему гостю и можно редактировать (не более 7 дней)
        $stmt = $pdo->prepare("
            SELECT id FROM guest_reviews 
            WHERE id = ? AND guest_id = ? AND TIMESTAMPDIFF(DAY, created_at, NOW()) <= 7
        ");
        $stmt->execute([$review_id, $_SESSION['guest_id']]);
        
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo gde_json(['error' => 'Отзыв не найден или срок редактирования истек (7 дней)']);
            return;
        }
        
        // Обновляем отзыв
        $stmt = $pdo->prepare("
            UPDATE guest_reviews 
            SET rating = ?, review_text = ?, updated_at = NOW()
            WHERE id = ? AND guest_id = ?
        ");
        $stmt->execute([$rating, $review_text, $review_id, $_SESSION['guest_id']]);
        
        echo gde_json(['success' => true, 'message' => 'Отзыв успешно обновлен']);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при обновлении отзыва: ' . 'Ошибка обработки данных']);
    }
}

function handleDeleteReview() {
    global $pdo;
    
    $review_id = intval($_GET['review_id'] ?? 0);
    
    if (!$review_id) {
        http_response_code(400);
        echo gde_json(['error' => 'Не указан ID отзыва']);
        return;
    }
    
    try {
        // Проверяем, что отзыв принадлежит текущему гостю и можно удалить (не более 7 дней)
        $stmt = $pdo->prepare("
            SELECT id FROM guest_reviews 
            WHERE id = ? AND guest_id = ? AND TIMESTAMPDIFF(DAY, created_at, NOW()) <= 7
        ");
        $stmt->execute([$review_id, $_SESSION['guest_id']]);
        
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo gde_json(['error' => 'Отзыв не найден или срок удаления истек (7 дней)']);
            return;
        }
        
        // Удаляем отзыв
        $stmt = $pdo->prepare("DELETE FROM guest_reviews WHERE id = ? AND guest_id = ?");
        $stmt->execute([$review_id, $_SESSION['guest_id']]);
        
        echo gde_json(['success' => true, 'message' => 'Отзыв успешно удален']);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при удалении отзыва: ' . 'Ошибка обработки данных']);
    }
}
?>
