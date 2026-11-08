<?php
require_once __DIR__ . '/../includes/security.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';

header('Content-Type: application/json');

// Проверяем авторизацию
$is_guest = (isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in']) || (isset($_SESSION['guest_id']) && !empty($_SESSION['guest_id']));
$is_owner = (isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in']) || (isset($_SESSION['owner_id']) && !empty($_SESSION['owner_id']));

if (!$is_guest && !$is_owner) {
    http_response_code(401);
    echo gde_json(['error' => 'Необходима авторизация']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGetRequests();
            break;
        case 'POST':
            handleCreateRequest();
            break;
        case 'PUT':
            handleUpdateRequest();
            break;
        case 'DELETE':
            handleDeleteRequest();
            break;
        default:
            http_response_code(405);
            echo gde_json(['error' => 'Метод не поддерживается']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo gde_json(['error' => 'Ошибка сервера: ' . 'Ошибка обработки данных']);
}

function handleGetRequests() {
    global $pdo, $is_guest, $is_owner;
    
    // Если запрашивается конкретная заявка по ID
    if (isset($_GET['id'])) {
        handleGetSingleRequest();
        return;
    }
    
    // Пагинация
    $page = max(1, intval($_GET['page'] ?? 1));
    $user_type = $is_guest ? 'guest' : 'owner';
    $user_id = $is_guest ? $_SESSION['guest_id'] : $_SESSION['owner_id'];
    $limit = (int)getUserSetting($user_type, $user_id, 'pagination_limit', getSystemSetting('default_pagination_limit', 10));
    $offset = ($page - 1) * $limit;
    
    // Отладка

    // Фильтры
    $status_filter = $_GET['status'] ?? 'all';
    $property_filter = intval($_GET['property_id'] ?? 0);
    
    if ($is_guest) {
        // Получаем заявки гостя
        $where_conditions = ["br.guest_id = ?"];
        $params = [$_SESSION['guest_id']];
        
        if ($status_filter !== 'all') {
            $where_conditions[] = "br.status = ?";
            $params[] = $status_filter;
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        // Подсчет общего количества
        $count_sql = "
            SELECT COUNT(*) as total
            FROM booking_requests br
            WHERE $where_clause
        ";
        $count_stmt = $pdo->prepare($count_sql);
        $count_stmt->execute($params);
        $total = $count_stmt->fetch()['total'];
        
        // Получение данных с пагинацией
        $stmt = $pdo->prepare("
            SELECT br.*, p.name as property_name, p.city, pi.file_path as property_image,
                   DATE_FORMAT(br.expires_at, '%d.%m.%Y %H:%i') as expires_formatted,
                   DATE_FORMAT(br.payment_deadline, '%d.%m.%Y %H:%i') as payment_deadline_formatted,
                   CASE 
                       WHEN br.expires_at IS NOT NULL AND NOW() > br.expires_at AND br.status IN ('new', 'in_discussion') THEN 'expired'
                       WHEN br.payment_deadline IS NOT NULL AND NOW() > br.payment_deadline AND br.status = 'confirmed' THEN 'payment_overdue'
                       ELSE br.status
                   END as effective_status
            FROM booking_requests br
            JOIN properties p ON br.property_id = p.id
            LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.sort_order = 1
            WHERE $where_clause
            ORDER BY br.created_at DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute($params);
        
    } elseif ($is_owner) {
        // Получаем заявки владельца
        $where_conditions = ["p.owner_id = ?"];
        $params = [$_SESSION['owner_id']];
        
        if ($status_filter !== 'all') {
            $where_conditions[] = "br.status = ?";
            $params[] = $status_filter;
        }
        
        if ($property_filter > 0) {
            $where_conditions[] = "br.property_id = ?";
            $params[] = $property_filter;
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        // Подсчет общего количества
        $count_sql = "
            SELECT COUNT(*) as total
            FROM booking_requests br
            JOIN properties p ON br.property_id = p.id
            WHERE $where_clause
        ";
        $count_stmt = $pdo->prepare($count_sql);
        $count_stmt->execute($params);
        $total = $count_stmt->fetch()['total'];
        
        // Получение данных с пагинацией
        $stmt = $pdo->prepare("
            SELECT br.*, p.name as property_name, p.city, 
                   g.first_name, g.last_name, g.email as guest_email, g.phone as guest_phone,
                   DATE_FORMAT(br.expires_at, '%d.%m.%Y %H:%i') as expires_formatted,
                   DATE_FORMAT(br.payment_deadline, '%d.%m.%Y %H:%i') as payment_deadline_formatted,
                   CASE 
                       WHEN br.expires_at IS NOT NULL AND NOW() > br.expires_at AND br.status IN ('new', 'in_discussion') THEN 'expired'
                       WHEN br.payment_deadline IS NOT NULL AND NOW() > br.payment_deadline AND br.status = 'confirmed' THEN 'payment_overdue'
                       ELSE br.status
                   END as effective_status
            FROM booking_requests br
            JOIN properties p ON br.property_id = p.id
            JOIN guests g ON br.guest_id = g.id
            WHERE $where_clause
            ORDER BY br.created_at DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute($params);
    }
    
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Форматируем даты и добавляем вычисляемые поля
    foreach ($requests as &$request) {
        $request['check_in_formatted'] = date('d.m.Y', strtotime($request['check_in_desired']));
        $request['check_out_formatted'] = date('d.m.Y', strtotime($request['check_out_desired']));
        $request['created_formatted'] = date('d.m.Y H:i', strtotime($request['created_at']));
        
        // Вычисляем количество ночей
        $checkin = new DateTime($request['check_in_desired']);
        $checkout = new DateTime($request['check_out_desired']);
        $request['nights_count'] = $checkin->diff($checkout)->days;
        
        // Общее количество гостей
        $request['total_guests'] = ($request['adults_count'] ?? 1) + ($request['children_count'] ?? 0);
        
        // Проверяем истечение заявки
        if ($request['expires_at'] && new DateTime() > new DateTime($request['expires_at']) && in_array($request['status'], ['new', 'in_discussion'])) {
            $request['is_expired'] = true;
        }
        
        // Проверяем просрочку оплаты
        if ($request['payment_deadline'] && new DateTime() > new DateTime($request['payment_deadline']) && $request['status'] === 'confirmed') {
            $request['is_payment_overdue'] = true;
        }
    }
    
    $pagination = [
        'current_page' => $page,
        'total_pages' => ceil($total / $limit),
        'total_items' => $total,
        'items_per_page' => $limit
    ];
    
    echo gde_json(['success' => true, 'requests' => $requests, 'pagination' => $pagination]);
}

function handleCreateRequest() {
    global $pdo, $is_guest;
    
    // Только гости могут создавать заявки
    if (!$is_guest) {
        http_response_code(403);
        echo gde_json(['error' => 'Только гости могут создавать заявки']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $property_id = intval($input['property_id'] ?? 0);
    $check_in = $input['check_in'] ?? '';
    $check_out = $input['check_out'] ?? '';
    $adults_count = intval($input['adults_count'] ?? 1);
    $children_count = intval($input['children_count'] ?? 0);
    $guests_count = $adults_count + $children_count; // Для обратной совместимости
    $message = trim($input['message'] ?? '');
    
    // Валидация
    if (!$property_id || !$check_in || !$check_out) {
        http_response_code(400);
        echo gde_json(['error' => 'Не заполнены обязательные поля']);
        return;
    }
    
    // Проверяем даты
    $checkin_date = DateTime::createFromFormat('Y-m-d', $check_in);
    $checkout_date = DateTime::createFromFormat('Y-m-d', $check_out);
    $today = new DateTime();
    
    if (!$checkin_date || !$checkout_date) {
        http_response_code(400);
        echo gde_json(['error' => 'Неверный формат дат']);
        return;
    }
    
    if ($checkin_date <= $today) {
        http_response_code(400);
        echo gde_json(['error' => 'Дата заезда должна быть в будущем']);
        return;
    }
    
    if ($checkout_date <= $checkin_date) {
        http_response_code(400);
        echo gde_json(['error' => 'Дата выезда должна быть позже даты заезда']);
        return;
    }
    
    // Проверяем существование объекта
    $stmt = $pdo->prepare("SELECT id, name FROM properties WHERE id = ? AND status = 'active'");
    $stmt->execute([$property_id]);
    $property = $stmt->fetch();
    
    if (!$property) {
        http_response_code(404);
        echo gde_json(['error' => 'Объект не найден']);
        return;
    }
    
    // Получаем время истечения заявки
    $expiration_hours = getSystemSetting('booking_expiration_hours', 3);
    $expires_at = date('Y-m-d H:i:s', strtotime("+{$expiration_hours} hours"));
    
    // Создаем заявку
    $stmt = $pdo->prepare("
        INSERT INTO booking_requests (property_id, guest_id, check_in_desired, check_out_desired, guests_count, adults_count, children_count, initial_message, expires_at, unread_by_owner)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
    ");
    
    if ($stmt->execute([$property_id, $_SESSION['guest_id'], $check_in, $check_out, $guests_count, $adults_count, $children_count, $message, $expires_at])) {
        $request_id = $pdo->lastInsertId();
        
        // Если есть сообщение, добавляем его в чат
        if ($message) {
            $msg_stmt = $pdo->prepare("
                INSERT INTO booking_messages (booking_request_id, sender_type, sender_id, message)
                VALUES (?, 'guest', ?, ?)
            ");
            $msg_stmt->execute([$request_id, $_SESSION['guest_id'], $message]);
            
            // Обновляем время последнего сообщения
            $update_stmt = $pdo->prepare("UPDATE booking_requests SET last_message_at = NOW() WHERE id = ?");
            $update_stmt->execute([$request_id]);
        }
        
        echo gde_json([
            'success' => true, 
            'message' => 'Заявка успешно отправлена!',
            'request_id' => $request_id
        ]);
    } else {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при создании заявки']);
    }
}

function handleUpdateRequest() {
    global $pdo, $is_guest, $is_owner;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $request_id = intval($input['request_id'] ?? 0);
    $action = $input['action'] ?? '';
    
    if (!$request_id) {
        http_response_code(400);
        echo gde_json(['error' => 'ID заявки не указан']);
        return;
    }
    
    // Получаем заявку
    $stmt = $pdo->prepare("
        SELECT br.*, p.owner_id 
        FROM booking_requests br 
        JOIN properties p ON br.property_id = p.id 
        WHERE br.id = ?
    ");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch();
    
    if (!$request) {
        http_response_code(404);
        echo gde_json(['error' => 'Заявка не найдена']);
        return;
    }
    
    // Проверяем права доступа
    $can_update = false;
    if ($is_guest && $_SESSION['guest_id'] == $request['guest_id']) {
        $can_update = true;
    } elseif ($is_owner && $_SESSION['owner_id'] == $request['owner_id']) {
        $can_update = true;
    }
    
    if (!$can_update) {
        http_response_code(403);
        echo gde_json(['error' => 'Нет прав для изменения этой заявки']);
        return;
    }
    
    switch ($action) {
        case 'confirm':
            if (!$is_owner) {
                http_response_code(403);
                echo gde_json(['error' => 'Только владелец может подтверждать заявки']);
                return;
            }
            $new_status = 'confirmed';
            
            // Устанавливаем дедлайн оплаты
            $payment_timeout_hours = getSystemSetting('payment_timeout_hours', 3);
            $payment_deadline = date('Y-m-d H:i:s', strtotime("+{$payment_timeout_hours} hours"));
            
            $stmt = $pdo->prepare("
                UPDATE booking_requests 
                SET status = ?, confirmed_at = NOW(), payment_deadline = ?, updated_at = NOW() 
                WHERE id = ?
            ");
            if ($stmt->execute([$new_status, $payment_deadline, $request_id])) {
                echo gde_json(['success' => true, 'message' => 'Заявка подтверждена. Дедлайн оплаты: ' . date('d.m.Y H:i', strtotime($payment_deadline))]);
            } else {
                http_response_code(500);
                echo gde_json(['error' => 'Ошибка при подтверждении заявки']);
            }
            return;
            
        case 'cancel':
            $new_status = 'cancelled';
            break;
            
        case 'mark_read_guest':
            if (!$is_guest) {
                http_response_code(403);
                echo gde_json(['error' => 'Доступ запрещен']);
                return;
            }
            $stmt = $pdo->prepare("UPDATE booking_requests SET unread_by_guest = 0 WHERE id = ?");
            $stmt->execute([$request_id]);
            echo gde_json(['success' => true]);
            return;
            
        case 'mark_read_owner':
            if (!$is_owner) {
                http_response_code(403);
                echo gde_json(['error' => 'Доступ запрещен']);
                return;
            }
            $stmt = $pdo->prepare("UPDATE booking_requests SET unread_by_owner = 0 WHERE id = ?");
            $stmt->execute([$request_id]);
            echo gde_json(['success' => true]);
            return;
            
        default:
            http_response_code(400);
            echo gde_json(['error' => 'Неизвестное действие']);
            return;
    }
    
    // Обновляем статус
    $stmt = $pdo->prepare("UPDATE booking_requests SET status = ?, updated_at = NOW() WHERE id = ?");
    if ($stmt->execute([$new_status, $request_id])) {
        echo gde_json(['success' => true, 'message' => 'Статус заявки обновлен']);
    } else {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при обновлении заявки']);
    }
}

function handleDeleteRequest() {
    global $pdo, $is_guest;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $request_id = intval($input['request_id'] ?? 0);
    
    if (!$request_id) {
        http_response_code(400);
        echo gde_json(['error' => 'ID заявки не указан']);
        return;
    }
    
    // Получаем заявку
    $stmt = $pdo->prepare("
        SELECT br.*, p.owner_id 
        FROM booking_requests br 
        JOIN properties p ON br.property_id = p.id 
        WHERE br.id = ?
    ");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch();
    
    if (!$request) {
        http_response_code(404);
        echo gde_json(['error' => 'Заявка не найдена']);
        return;
    }
    
    // Проверяем права доступа (только гость может удалять свои заявки)
    if (!$is_guest || $_SESSION['guest_id'] != $request['guest_id']) {
        http_response_code(403);
        echo gde_json(['error' => 'Нет прав для удаления этой заявки']);
        return;
    }
    
    // Удаляем заявку (сообщения удалятся автоматически по CASCADE)
    $stmt = $pdo->prepare("DELETE FROM booking_requests WHERE id = ?");
    if ($stmt->execute([$request_id])) {
        echo gde_json(['success' => true, 'message' => 'Заявка удалена']);
    } else {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при удалении заявки']);
    }
}

// Функция для получения системной настройки
function getSystemSetting($key, $default = null) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        
        return $result ? $result['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Функция для получения пользовательской настройки
function getUserSetting($user_type, $user_id, $key, $default = null) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT setting_value 
            FROM user_settings 
            WHERE user_type = ? AND user_id = ? AND setting_key = ?
        ");
        $stmt->execute([$user_type, $user_id, $key]);
        $result = $stmt->fetch();
        
        return $result ? $result['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function handleGetSingleRequest() {
    global $pdo, $is_guest, $is_owner;
    
    $request_id = intval($_GET['id']);
    
    if (!$request_id) {
        http_response_code(400);
        echo gde_json(['error' => 'ID заявки не указан']);
        return;
    }
    
    try {
        // Получаем заявку с информацией об объекте
        $stmt = $pdo->prepare("
            SELECT br.*, 
                   p.name as property_name, 
                   p.city as property_city,
                   p.owner_id,
                   CONCAT(g.first_name, ' ', g.last_name) as guest_name,
                   g.email as guest_email,
                   CONCAT(o.first_name, ' ', o.last_name) as owner_name
            FROM booking_requests br
            JOIN properties p ON br.property_id = p.id
            JOIN guests g ON br.guest_id = g.id
            JOIN owners o ON p.owner_id = o.id
            WHERE br.id = ?
        ");
        $stmt->execute([$request_id]);
        $request = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$request) {
            http_response_code(404);
            echo gde_json(['error' => 'Заявка не найдена']);
            return;
        }
        
        // Проверяем права доступа
        $has_access = false;
        if ($is_guest && $_SESSION['guest_id'] == $request['guest_id']) {
            $has_access = true;
        } elseif ($is_owner && $_SESSION['owner_id'] == $request['owner_id']) {
            $has_access = true;
        }
        
        if (!$has_access) {
            http_response_code(403);
            echo gde_json(['error' => 'Нет прав для просмотра этой заявки']);
            return;
        }
        
        // Форматируем даты
        $request['created_formatted'] = date('d.m.Y H:i', strtotime($request['created_at']));
        $request['check_in_formatted'] = date('d.m.Y', strtotime($request['check_in_desired']));
        $request['check_out_formatted'] = date('d.m.Y', strtotime($request['check_out_desired']));
        
        echo gde_json([
            'success' => true,
            'request' => $request
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при получении заявки: ' . 'Ошибка обработки данных']);
    }
}
?>
