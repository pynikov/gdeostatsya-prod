<?php
require_once __DIR__ . '/../includes/security.php';
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';

header('Content-Type: application/json');

// Проверяем авторизацию
$is_guest = isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in'];
$is_owner = isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'];

if (!$is_guest && !$is_owner) {
    http_response_code(401);
    echo gde_json(['error' => 'Необходима авторизация']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGetMessages();
            break;
        case 'POST':
            handleSendMessage();
            break;
        case 'PUT':
            handleMarkAsRead();
            break;
        default:
            http_response_code(405);
            echo gde_json(['error' => 'Метод не поддерживается']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo gde_json(['error' => 'Ошибка сервера: ' . 'Ошибка обработки данных']);
}

function handleGetMessages() {
    global $pdo;
    
    $request_id = intval($_GET['request_id'] ?? 0);
    
    if (!$request_id) {
        http_response_code(400);
        echo gde_json(['error' => 'ID заявки не указан']);
        return;
    }
    
    // Проверяем доступ к заявке
    if (!hasAccessToRequest($request_id)) {
        http_response_code(403);
        echo gde_json(['error' => 'Нет доступа к этой заявке']);
        return;
    }
    
    // Получаем сообщения
    $stmt = $pdo->prepare("
        SELECT bm.*, 
               CASE 
                   WHEN bm.sender_type = 'guest' THEN CONCAT(g.first_name, ' ', g.last_name)
                   WHEN bm.sender_type = 'owner' THEN p.name
               END as sender_name
        FROM booking_messages bm
        LEFT JOIN guests g ON bm.sender_type = 'guest' AND bm.sender_id = g.id
        LEFT JOIN booking_requests br ON bm.booking_request_id = br.id
        LEFT JOIN properties prop ON br.property_id = prop.id
        LEFT JOIN owners o ON prop.owner_id = o.id
        LEFT JOIN properties p ON bm.sender_type = 'owner' AND p.id = br.property_id
        WHERE bm.booking_request_id = ?
        ORDER BY bm.created_at ASC
    ");
    $stmt->execute([$request_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Форматируем сообщения
    foreach ($messages as &$message) {
        $message['created_formatted'] = date('d.m.Y H:i', strtotime($message['created_at']));
        $message['is_mine'] = isMyMessage($message);
    }
    
    echo gde_json(['success' => true, 'messages' => $messages]);
}

function handleSendMessage() {
    global $pdo, $is_guest, $is_owner;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $request_id = intval($input['request_id'] ?? 0);
    $message = trim($input['message'] ?? '');
    
    if (!$request_id || !$message) {
        http_response_code(400);
        echo gde_json(['error' => 'Не заполнены обязательные поля']);
        return;
    }
    
    // Проверяем доступ к заявке
    if (!hasAccessToRequest($request_id)) {
        http_response_code(403);
        echo gde_json(['error' => 'Нет доступа к этой заявке']);
        return;
    }
    
    // Определяем тип отправителя
    if ($is_guest) {
        $sender_type = 'guest';
        $sender_id = $_SESSION['guest_id'];
        $unread_field = 'unread_by_owner';
    } else {
        $sender_type = 'owner';
        $sender_id = $_SESSION['owner_id'];
        $unread_field = 'unread_by_guest';
    }
    
    // Добавляем сообщение
    $stmt = $pdo->prepare("
        INSERT INTO booking_messages (booking_request_id, sender_type, sender_id, message)
        VALUES (?, ?, ?, ?)
    ");
    
    if ($stmt->execute([$request_id, $sender_type, $sender_id, $message])) {
        // Обновляем счетчик непрочитанных и время последнего сообщения
        $update_stmt = $pdo->prepare("
            UPDATE booking_requests 
            SET {$unread_field} = {$unread_field} + 1, 
                last_message_at = NOW(),
                status = CASE WHEN status = 'new' THEN 'in_discussion' ELSE status END
            WHERE id = ?
        ");
        $update_stmt->execute([$request_id]);
        
        echo gde_json(['success' => true, 'message' => 'Сообщение отправлено']);
    } else {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при отправке сообщения']);
    }
}

function handleMarkAsRead() {
    global $pdo, $is_guest, $is_owner;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $request_id = intval($input['request_id'] ?? 0);
    
    if (!$request_id) {
        http_response_code(400);
        echo gde_json(['error' => 'ID заявки не указан']);
        return;
    }
    
    // Проверяем доступ к заявке
    if (!hasAccessToRequest($request_id)) {
        http_response_code(403);
        echo gde_json(['error' => 'Нет доступа к этой заявке']);
        return;
    }
    
    // Определяем поле для обнуления
    if ($is_guest) {
        $unread_field = 'unread_by_guest';
        $sender_type = 'owner'; // Отмечаем как прочитанные сообщения от владельца
    } else {
        $unread_field = 'unread_by_owner';
        $sender_type = 'guest'; // Отмечаем как прочитанные сообщения от гостя
    }
    
    // Отмечаем сообщения как прочитанные
    $stmt = $pdo->prepare("
        UPDATE booking_messages 
        SET is_read = TRUE, read_at = NOW() 
        WHERE booking_request_id = ? AND sender_type = ? AND is_read = FALSE
    ");
    $stmt->execute([$request_id, $sender_type]);
    
    // Обнуляем счетчик непрочитанных
    $update_stmt = $pdo->prepare("UPDATE booking_requests SET {$unread_field} = 0 WHERE id = ?");
    $update_stmt->execute([$request_id]);
    
    echo gde_json(['success' => true]);
}

function hasAccessToRequest($request_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT br.guest_id, p.owner_id 
        FROM booking_requests br 
        JOIN properties p ON br.property_id = p.id 
        WHERE br.id = ?
    ");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch();
    
    if (!$request) {
        return false;
    }
    
    // Проверяем права доступа
    global $is_guest, $is_owner;
    
    if ($is_guest && $_SESSION['guest_id'] == $request['guest_id']) {
        return true;
    }
    
    if ($is_owner && $_SESSION['owner_id'] == $request['owner_id']) {
        return true;
    }
    
    return false;
}

function isMyMessage($message) {
    global $is_guest, $is_owner;
    
    if ($is_guest && $message['sender_type'] == 'guest' && $message['sender_id'] == $_SESSION['guest_id']) {
        return true;
    }
    
    if ($is_owner && $message['sender_type'] == 'owner' && $message['sender_id'] == $_SESSION['owner_id']) {
        return true;
    }
    
    return false;
}
?>
