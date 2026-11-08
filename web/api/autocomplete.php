<?php
require_once __DIR__ . '/../includes/security.php';
require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

$type = $_GET['type'] ?? '';
$query = trim($_GET['q'] ?? '');

if (empty($type) || empty($query)) {
    echo gde_json([]);
    exit;
}

try {
    $pdo = getDBConnection();
    $suggestions = [];
    
    switch ($type) {
        case 'cities':
            // Получаем уникальные города
            $stmt = $pdo->prepare("
                SELECT DISTINCT city 
                FROM properties 
                WHERE status = 'active' 
                AND city LIKE ? 
                ORDER BY city 
                LIMIT 10
            ");
            $stmt->execute(['%' . $query . '%']);
            
            while ($row = $stmt->fetch()) {
                $suggestions[] = [
                    'value' => $row['city'],
                    'label' => $row['city']
                ];
            }
            break;
            
        case 'names':
            // Получаем названия отелей
            $stmt = $pdo->prepare("
                SELECT DISTINCT name 
                FROM properties 
                WHERE status = 'active' 
                AND name LIKE ? 
                ORDER BY name 
                LIMIT 10
            ");
            $stmt->execute(['%' . $query . '%']);
            
            while ($row = $stmt->fetch()) {
                $suggestions[] = [
                    'value' => $row['name'],
                    'label' => $row['name']
                ];
            }
            break;
            
        default:
            echo gde_json([]);
            exit;
    }
    
    echo gde_json($suggestions);
    
} catch (Exception $e) {

    echo gde_json([]);
}
?>
