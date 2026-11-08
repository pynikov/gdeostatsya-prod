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

// Проверяем авторизацию
$is_guest = isset($_SESSION['guest_id']) && !empty($_SESSION['guest_id']);
$is_owner = isset($_SESSION['owner_id']) && !empty($_SESSION['owner_id']);

if (!$is_guest && !$is_owner) {
    http_response_code(401);
    echo gde_json(['error' => 'Необходима авторизация']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['conversations'])) {
            handleGetConversations();
        } elseif (isset($_GET['messages'])) {
            handleGetMessages();
        } else {
            http_response_code(400);
            echo gde_json(['error' => 'Неверный запрос']);
        }
        break;
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (isset($input['action']) && $input['action'] === 'create_conversation') {
            handleCreateConversation();
        } else {
            handleSendMessage();
        }
        break;
    default:
        http_response_code(405);
        echo gde_json(['error' => 'Метод не поддерживается']);
        break;
}

function handleGetConversations() {
    global $pdo, $is_guest, $is_owner;
    
    try {
        if ($is_guest) {
            $stmt = $pdo->prepare("
                SELECT c.*, p.name as property_name, p.city, CONCAT(o.first_name, ' ', o.last_name) as owner_name,
                       (SELECT COUNT(*) FROM chat_messages cm WHERE cm.conversation_id = c.id AND cm.sender_type = 'owner' AND cm.is_read = FALSE) as unread_count,
                       (SELECT cm.message FROM chat_messages cm WHERE cm.conversation_id = c.id ORDER BY cm.created_at DESC LIMIT 1) as last_message,
                       (SELECT cm.created_at FROM chat_messages cm WHERE cm.conversation_id = c.id ORDER BY cm.created_at DESC LIMIT 1) as last_message_time
                FROM chat_conversations c
                JOIN properties p ON c.property_id = p.id
                JOIN owners o ON c.owner_id = o.id
                WHERE c.guest_id = ?
                ORDER BY c.updated_at DESC
            ");
            $stmt->execute([$_SESSION['guest_id']]);
        } else {
            $stmt = $pdo->prepare("
                SELECT c.*, p.name as property_name, p.city, g.first_name, g.last_name,
                       (SELECT COUNT(*) FROM chat_messages cm WHERE cm.conversation_id = c.id AND cm.sender_type = 'guest' AND cm.is_read = FALSE) as unread_count,
                       (SELECT cm.message FROM chat_messages cm WHERE cm.conversation_id = c.id ORDER BY cm.created_at DESC LIMIT 1) as last_message,
                       (SELECT cm.created_at FROM chat_messages cm WHERE cm.conversation_id = c.id ORDER BY cm.created_at DESC LIMIT 1) as last_message_time
                FROM chat_conversations c
                JOIN properties p ON c.property_id = p.id
                JOIN guests g ON c.guest_id = g.id
                WHERE c.owner_id = ?
                ORDER BY c.updated_at DESC
            ");
            $stmt->execute([$_SESSION['owner_id']]);
        }
        
        $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo gde_json(['success' => true, 'conversations' => $conversations]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при получении разговоров: ' . 'Ошибка обработки данных']);
    }
}

function handleGetMessages() {
    global $pdo, $is_guest, $is_owner;
    
    $conversation_id = $_GET['conversation_id'] ?? null;
    if (!$conversation_id) {
        http_response_code(400);
        echo gde_json(['error' => 'Не указан ID разговора']);
        return;
    }
    
    try {
        // Проверяем, что пользователь имеет доступ к этому разговору
        if ($is_guest) {
            $stmt = $pdo->prepare("SELECT id FROM chat_conversations WHERE id = ? AND guest_id = ?");
            $stmt->execute([$conversation_id, $_SESSION['guest_id']]);
        } else {
            $stmt = $pdo->prepare("SELECT id FROM chat_conversations WHERE id = ? AND owner_id = ?");
            $stmt->execute([$conversation_id, $_SESSION['owner_id']]);
        }
        
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo gde_json(['error' => 'Доступ запрещен']);
            return;
        }
        
        // Получаем сообщения
        $stmt = $pdo->prepare("
            SELECT m.*, 
                   CASE 
                       WHEN m.sender_type = 'guest' THEN CONCAT(g.first_name, ' ', g.last_name)
                       ELSE CONCAT(o.first_name, ' ', o.last_name)
                   END as sender_name
            FROM chat_messages m
            LEFT JOIN guests g ON m.sender_type = 'guest' AND m.sender_id = g.id
            LEFT JOIN owners o ON m.sender_type = 'owner' AND m.sender_id = o.id
            WHERE m.conversation_id = ?
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$conversation_id]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // В демо чтение сообщений не изменяет состояние.
        
        echo gde_json(['success' => true, 'messages' => $messages]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при получении сообщений: ' . 'Ошибка обработки данных']);
    }
}

function handleSendMessage() {
    global $pdo, $is_guest, $is_owner;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['message']) || !isset($input['conversation_id'])) {
        http_response_code(400);
        echo gde_json(['error' => 'Некорректные данные']);
        return;
    }
    
    $conversation_id = $input['conversation_id'];
    $message = trim($input['message']);
    $property_id = $input['property_id'] ?? null;
    
    if (empty($message)) {
        http_response_code(400);
        echo gde_json(['error' => 'Сообщение не может быть пустым']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Если conversation_id = 0, создаем новый разговор
        if ($conversation_id == 0) {
            if (!$property_id || !$is_guest) {
                throw new Exception('Для создания нового разговора нужен ID объекта и авторизация гостя');
            }
            
            // Получаем владельца объекта
            $stmt = $pdo->prepare("SELECT owner_id FROM properties WHERE id = ?");
            $stmt->execute([$property_id]);
            $property = $stmt->fetch();
            
            if (!$property) {
                throw new Exception('Объект не найден');
            }
            
            // Проверяем, есть ли уже разговор
            $stmt = $pdo->prepare("
                SELECT id FROM chat_conversations 
                WHERE guest_id = ? AND property_id = ?
            ");
            $stmt->execute([$_SESSION['guest_id'], $property_id]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $conversation_id = $existing['id'];
            } else {
                // Создаем новый разговор
                $stmt = $pdo->prepare("
                    INSERT INTO chat_conversations (guest_id, property_id, owner_id)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$_SESSION['guest_id'], $property_id, $property['owner_id']]);
                $conversation_id = $pdo->lastInsertId();
            }
        } else {
            // Проверяем доступ к существующему разговору
            if ($is_guest) {
                $stmt = $pdo->prepare("SELECT id FROM chat_conversations WHERE id = ? AND guest_id = ?");
                $stmt->execute([$conversation_id, $_SESSION['guest_id']]);
            } else {
                $stmt = $pdo->prepare("SELECT id FROM chat_conversations WHERE id = ? AND owner_id = ?");
                $stmt->execute([$conversation_id, $_SESSION['owner_id']]);
            }
            
            if (!$stmt->fetch()) {
                throw new Exception('Доступ к разговору запрещен');
            }
        }
        
        // Добавляем сообщение
        $sender_type = $is_guest ? 'guest' : 'owner';
        $sender_id = $is_guest ? $_SESSION['guest_id'] : $_SESSION['owner_id'];
        
        $stmt = $pdo->prepare("
            INSERT INTO chat_messages (conversation_id, sender_type, sender_id, message)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$conversation_id, $sender_type, $sender_id, $message]);
        
        // Обновляем время последнего обновления разговора
        $stmt = $pdo->prepare("UPDATE chat_conversations SET updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$conversation_id]);
        
        $pdo->commit();
        
        echo gde_json([
            'success' => true, 
            'message' => 'Сообщение отправлено',
            'conversation_id' => $conversation_id
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при отправке сообщения: ' . 'Ошибка обработки данных']);
    }
}

function handleCreateConversation() {
    global $pdo, $is_guest, $is_owner;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['property_id'])) {
        http_response_code(400);
        echo gde_json(['error' => 'Не указан ID объекта']);
        return;
    }
    
    $property_id = intval($input['property_id']);
    $booking_request_id = null;
    if(isset($input['booking_request_id'])){
        $rawRequest=$input['booking_request_id'];
        if((!is_int($rawRequest)&&!is_string($rawRequest))||filter_var($rawRequest,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])===false){
            http_response_code(400);echo gde_json(['error'=>'Некорректный идентификатор заявки.']);return;
        }
        $booking_request_id=(int)$rawRequest;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Получаем информацию об объекте
        $stmt = $pdo->prepare("SELECT name, city, owner_id FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
        $property = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$property) {
            throw new Exception('Объект не найден');
        }
        
        if ($is_guest) {
            $guest_id = $_SESSION['guest_id'];
            $owner_id = $property['owner_id'];
            if($booking_request_id!==null&&!gde_booking_link_allowed($pdo,$booking_request_id,(int)$guest_id,$property_id)){
                $pdo->rollBack();http_response_code(403);echo gde_json(['error'=>'Заявка не найдена или недоступна.']);return;
            }
            
            // Проверяем, есть ли уже разговор для этого объекта
            $stmt = $pdo->prepare("
                SELECT id FROM chat_conversations 
                WHERE guest_id = ? AND property_id = ?
            ");
            $stmt->execute([$guest_id, $property_id]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Если есть заявка на бронирование, обновляем связь
                if ($booking_request_id) {
                    $stmt = $pdo->prepare("
                        UPDATE chat_conversations 
                        SET booking_request_id = ? 
                        WHERE id = ?
                    ");
                    $stmt->execute([$booking_request_id, $existing['id']]);
                }
                
                $conversation_id = $existing['id'];
            } else {
                // Создаем новый разговор
                $stmt = $pdo->prepare("
                    INSERT INTO chat_conversations (guest_id, owner_id, property_id, booking_request_id)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$guest_id, $owner_id, $property_id, $booking_request_id]);
                $conversation_id = $pdo->lastInsertId();
            }
        } else {
            throw new Exception('Только гости могут создавать разговоры');
        }
        
        $pdo->commit();
        
        echo gde_json([
            'success' => true,
            'conversation_id' => $conversation_id,
            'property_name' => $property['name'],
            'property_city' => $property['city']
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при создании разговора: ' . 'Ошибка обработки данных']);
    }
}
?>
