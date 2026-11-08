<?php
require_once __DIR__ . '/../../includes/security.php';
require_once dirname(dirname(__DIR__)) . '/includes/config.php';

// Проверяем авторизацию
if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
    http_response_code(403);
    echo gde_json(['error' => 'Доступ запрещен']);
    exit;
}

// Только POST запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo gde_json(['error' => 'Метод не разрешен']);
    exit;
}

$owner_id = $_SESSION['owner_id'];
$pdo = getDBConnection();

header('Content-Type: application/json');

// Проверяем тип запроса
$isPasswordChange = isset($_POST['change_password']) && $_POST['change_password'] === '1';

if ($isPasswordChange) {
    // Обработка смены пароля
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Валидация полей пароля
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        echo gde_json(['error' => 'Заполните все поля для смены пароля']);
        exit;
    }
    
    if (strlen($new_password) < 6) {
        echo gde_json(['error' => 'Новый пароль должен содержать минимум 6 символов']);
        exit;
    }
    
    if ($new_password !== $confirm_password) {
        echo gde_json(['error' => 'Новые пароли не совпадают']);
        exit;
    }
    
    // Проверяем текущий пароль
    $stmt = $pdo->prepare("SELECT password FROM owners WHERE id = ?");
    $stmt->execute([$owner_id]);
    $current_hash = $stmt->fetchColumn();
    
    if (md5($current_password) !== $current_hash) {
        echo gde_json(['error' => 'Неверный текущий пароль']);
        exit;
    }
    
    // Обновляем пароль
    $new_hash = md5($new_password);
    $stmt = $pdo->prepare("UPDATE owners SET password = ?, updated_at = NOW() WHERE id = ?");
    
    if ($stmt->execute([$new_hash, $owner_id])) {
        echo gde_json(['success' => 'Пароль успешно изменен']);
    } else {
        echo gde_json(['error' => 'Ошибка при изменении пароля']);
    }
    exit;
    
} else {
    // Обработка обновления профиля
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $inn = trim($_POST['inn'] ?? '');
    
    // Валидация профиля
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($company_name) || empty($inn)) {
        echo gde_json(['error' => 'Пожалуйста, заполните все обязательные поля']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo gde_json(['error' => 'Введите корректный email адрес']);
        exit;
    }
    
    // Валидация ИНН
    if (!preg_match('/^\d{12}$/', $inn)) {
        echo gde_json(['error' => 'ИНН должен содержать ровно 12 цифр']);
        exit;
    }
    
    // Проверяем, не занят ли email другим владельцем
    $stmt = $pdo->prepare("SELECT id FROM owners WHERE email = ? AND id != ?");
    $stmt->execute([$email, $owner_id]);
    if ($stmt->fetch()) {
        echo gde_json(['error' => 'Этот email уже используется другим владельцем']);
        exit;
    }
    
    // Проверяем, не занят ли ИНН другим владельцем
    $stmt = $pdo->prepare("SELECT id FROM owners WHERE inn = ? AND id != ?");
    $stmt->execute([$inn, $owner_id]);
    if ($stmt->fetch()) {
        echo gde_json(['error' => 'Этот ИНН уже используется другим владельцем']);
        exit;
    }
}

// Обновляем только профиль (без пароля)
try {
    $stmt = $pdo->prepare("UPDATE owners SET first_name = ?, last_name = ?, middle_name = ?, email = ?, phone = ?, company_name = ?, inn = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$first_name, $last_name, $middle_name, $email, $phone, $company_name, $inn, $owner_id]);
    
    // Обновляем данные в сессии
    $_SESSION['owner_email'] = $email;
    
    echo gde_json(['success' => 'Профиль успешно обновлен']);
    exit;
} catch (PDOException $e) {
    echo gde_json(['error' => 'Ошибка при сохранении данных: ' . 'Ошибка обработки данных']);
    exit;
}
?>
