<?php
require_once __DIR__ . '/../includes/security.php';
// Запуск сессии
if (session_status() == PHP_SESSION_NONE) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}

// Конфигурация базы данных
$privateConfig=getenv('GDE_DATABASE_CONFIG')?:dirname(__DIR__,2).'/private/database.php';
if(!is_file($privateConfig)){http_response_code(503);exit('Конфигурация демонстрации недоступна.');}
require $privateConfig;

// Базовый URL сайта
define('BASE_URL', rtrim(getenv('GDE_BASE_URL')?:'https://gdeostatsya.wdsr.ru','/'));

// Подключение к базе данных
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4", PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        throw new RuntimeException("Demo storage unavailable.",0,$e);
    }
}

// Функция для получения базового URL
function getBaseUrl() { return BASE_URL; }

// Функция для получения корневого пути (без протокола и хоста)
function getBasePath() {
    return '';
}

// Функция для создания SEO-дружественного URL из сохраненного slug
function createSeoUrl($slug) {
    return '/' . ltrim($slug, '/');
}

// Функция для генерации slug из названия и города
function generateSlug($name, $city = '') {
    // Транслитерация русских символов
    $transliteration = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo',
        'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm',
        'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
        'ф' => 'f', 'х' => 'h', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch',
        'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
        'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ё' => 'Yo',
        'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I', 'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M',
        'Н' => 'N', 'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U',
        'Ф' => 'F', 'Х' => 'H', 'Ц' => 'Ts', 'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sch',
        'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya'
    ];
    
    // Очищаем название от кавычек и лишних символов
    $clean_name = str_replace(['"', "'", '«', '»'], '', $name);
    
    // Транслитерируем
    $slug = strtr($clean_name, $transliteration);
    
    // Приводим к нижнему регистру и заменяем пробелы и спецсимволы на дефисы
    $slug = strtolower($slug);
    $slug = preg_replace('/[^a-z0-9\-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    // Добавляем город если есть
    if ($city) {
        $city_slug = strtr(strtolower($city), $transliteration);
        $city_slug = preg_replace('/[^a-z0-9\-]/', '-', $city_slug);
        $city_slug = preg_replace('/-+/', '-', $city_slug);
        $city_slug = trim($city_slug, '-');
        
        return $city_slug . '/' . $slug;
    }
    
    return $slug;
}

// Функция для создания уникального slug
function createUniqueSlug($name, $city = '', $property_id = null) {
    $pdo = getDBConnection();
    
    // Создаем базовый slug
    $base_slug = generateSlug($name, $city);
    $slug = $base_slug;
    $counter = 1;
    
    // Проверяем уникальность slug'а
    while (true) {
        $check_stmt = $pdo->prepare("SELECT id FROM properties WHERE slug = ?" . ($property_id ? " AND id != ?" : ""));
        $params = [$slug];
        if ($property_id) {
            $params[] = $property_id;
        }
        $check_stmt->execute($params);
        
        if ($check_stmt->rowCount() == 0) {
            break; // Slug уникален
        }
        
        // Если не уникален, добавляем счетчик
        $slug = $base_slug . '-' . $counter;
        $counter++;
    }
    
    return $slug;
}

// Начинаем сессию только если она еще не активна
if (session_status() === PHP_SESSION_NONE) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}
?>
