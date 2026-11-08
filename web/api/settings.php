<?php
require_once __DIR__ . '/../includes/security.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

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
        handleGetSettings();
        break;
    case 'POST':
        handleUpdateSettings();
        break;
    default:
        http_response_code(405);
        echo gde_json(['error' => 'Метод не поддерживается']);
        break;
}

function handleGetSettings() {
    global $pdo, $is_guest, $is_owner;
    
    $user_type = $is_guest ? 'guest' : 'owner';
    $user_id = $is_guest ? $_SESSION['guest_id'] : $_SESSION['owner_id'];
    
    try {
        // Получаем системные настройки
        $stmt = $pdo->query("SELECT setting_key, setting_value, description FROM system_settings");
        $system_settings = [];
        while ($row = $stmt->fetch()) {
            $system_settings[$row['setting_key']] = [
                'value' => $row['setting_value'],
                'description' => $row['description']
            ];
        }
        
        // Получаем пользовательские настройки
        $stmt = $pdo->prepare("
            SELECT setting_key, setting_value 
            FROM user_settings 
            WHERE user_type = ? AND user_id = ?
        ");
        $stmt->execute([$user_type, $user_id]);
        $user_settings = [];
        while ($row = $stmt->fetch()) {
            $user_settings[$row['setting_key']] = $row['setting_value'];
        }
        
        // Объединяем настройки с значениями по умолчанию
        $settings = [
            'pagination_limit' => $user_settings['pagination_limit'] ?? $system_settings['default_pagination_limit']['value'],
            'system' => $system_settings,
            'user' => $user_settings
        ];
        
        echo gde_json(['success' => true, 'settings' => $settings]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при получении настроек: ' . 'Ошибка обработки данных']);
    }
}

function handleUpdateSettings() {
    global $pdo, $is_guest, $is_owner;
    
    $user_type = $is_guest ? 'guest' : 'owner';
    $user_id = $is_guest ? $_SESSION['guest_id'] : $_SESSION['owner_id'];
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['settings'])) {
        http_response_code(400);
        echo gde_json(['error' => 'Некорректные данные']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        foreach ($input['settings'] as $key => $value) {
            // Валидация настроек
            if (!validateSetting($key, $value)) {
                throw new Exception("Некорректное значение для настройки: $key");
            }
            
            // Обновляем или создаем пользовательскую настройку
            $stmt = $pdo->prepare("
                INSERT INTO user_settings (user_type, user_id, setting_key, setting_value)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                setting_value = VALUES(setting_value),
                updated_at = CURRENT_TIMESTAMP
            ");
            $stmt->execute([$user_type, $user_id, $key, $value]);
        }
        
        $pdo->commit();
        echo gde_json(['success' => true, 'message' => 'Настройки сохранены']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка при сохранении настроек: ' . 'Ошибка обработки данных']);
    }
}

function validateSetting($key, $value) {
    global $pdo;
    
    switch ($key) {
        case 'pagination_limit':
            $value = intval($value);
            if ($value < 5 || $value > 100) {
                return false;
            }
            break;
        default:
            // Для неизвестных настроек проверяем базовые ограничения
            if (strlen($value) > 1000) {
                return false;
            }
            break;
    }
    
    return true;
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
?>
