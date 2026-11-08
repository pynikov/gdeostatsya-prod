<?php
require_once __DIR__ . '/includes/security.php';
// Устанавливаем кодировку UTF-8
header('Content-Type: application/json; charset=utf-8');
mb_internal_encoding('UTF-8');

require_once __DIR__ . '/includes/config.php';

// Проверка авторизации
if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
    http_response_code(403);

    echo gde_json(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

$property_id = intval($_GET['property_id'] ?? 0);

if (!$property_id) {
    http_response_code(400);
    echo gde_json(['success' => false, 'error' => 'Не указан ID объекта']);
    exit;
}

// Проверка прав доступа к объекту
$pdo = getDBConnection();
$owner_id = $_SESSION['owner_id'];
$stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND owner_id = ?");
$stmt->execute([$property_id, $owner_id]);
if (!$stmt->fetch()) {
    http_response_code(403);
    echo gde_json(['success' => false, 'error' => 'Нет доступа к этому объекту']);
    exit;
}

// Получение изображений галереи
$stmt = $pdo->prepare("
    SELECT id, filename, original_name, file_path, caption, sort_order, is_cover
    FROM property_images 
    WHERE property_id = ? 
    ORDER BY sort_order ASC, id ASC
");
$stmt->execute([$property_id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Преобразование boolean значений
foreach ($images as &$image) {
    $image['is_cover'] = (bool)$image['is_cover'];
    $image['id'] = (int)$image['id'];
    $image['sort_order'] = (int)$image['sort_order'];
}

echo gde_json([
    'success' => true,
    'images' => $images
]);
?>
