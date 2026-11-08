<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/config.php';

$property_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$property_id) {
    header("HTTP/1.0 404 Not Found");
    die("Объект не найден");
}

try {
    $pdo = getDBConnection();
    
    // Получаем данные объекта
    $stmt = $pdo->prepare("SELECT name, city FROM properties WHERE id = ? AND status = 'active'");
    $stmt->execute([$property_id]);
    $property = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$property) {
        header("HTTP/1.0 404 Not Found");
        die("Объект не найден");
    }
    
    // Создаем SEO URL
    $seo_url = createSeoUrl($property['name'], $property_id, $property['city']);
    
    // Перенаправляем на SEO URL
    header("Location: " . $seo_url, true, 301);
    exit;
    
} catch (Exception $e) {
    header("HTTP/1.0 500 Internal Server Error");
    die("Ошибка сервера");
}
?>
