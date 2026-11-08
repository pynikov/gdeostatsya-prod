<?php
require_once __DIR__ . '/includes/security.php';
// Устанавливаем кодировку UTF-8
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
mb_internal_encoding('UTF-8');

require_once __DIR__ . '/includes/config.php';

// Проверка авторизации
if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
    http_response_code(403);
    echo gde_json(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo gde_json(['error' => 'Метод не поддерживается']);
    exit;
}

// Получение параметров
$property_id = intval($_POST['property_id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$property_id) {
    http_response_code(400);
    echo gde_json(['error' => 'Не указан ID объекта']);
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

// Создание директории для загрузки
$upload_dir = "uploads/properties/{$property_id}/gallery/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

switch ($action) {
    case 'upload':
        handleFilePondUpload($pdo, $property_id, $upload_dir);
        break;
    
    case 'delete':
        handleImageDelete($pdo, $property_id, $upload_dir);
        break;
    
    case 'bulk_delete':
        handleBulkDelete($pdo, $property_id, $upload_dir);
        break;
    
    case 'update_order':
        handleUpdateOrder($pdo, $property_id);
        break;
    
    case 'update_caption':
        handleUpdateCaption($pdo, $property_id);
        break;
    
    case 'set_cover':
        handleSetCover($pdo, $property_id);
        break;
    
    default:
        http_response_code(400);
        echo gde_json(['error' => 'Неизвестное действие']);
        exit;
}

function handleImageUpload($pdo, $property_id, $upload_dir) {
    // Dropzone отправляет файлы по одному
    if (!isset($_FILES['images'])) {
        http_response_code(400);
        echo gde_json([
            'success' => false, 
            'error' => 'Файлы не загружены'
        ]);
        return;
    }
    
    // Проверяем количество уже загруженных изображений
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM property_images WHERE property_id = ?");
    $stmt->execute([$property_id]);
    $current_count = $stmt->fetchColumn();
    
    $files = $_FILES['images'];
    $uploaded_files = [];
    $errors = [];
    
    // Обработка множественной загрузки
    $file_count = is_array($files['name']) ? count($files['name']) : 1;
    
    // Проверяем лимит в 100 изображений
    if ($current_count + $file_count > 100) {
        echo gde_json(['success' => false, 'error' => 'Превышен лимит в 100 изображений. Сейчас загружено: ' . $current_count]);
        return;
    }
    
    for ($i = 0; $i < $file_count; $i++) {
        $file_name = is_array($files['name']) ? $files['name'][$i] : $files['name'];
        $file_tmp = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
        $file_size = is_array($files['size']) ? $files['size'][$i] : $files['size'];
        $file_error = is_array($files['error']) ? $files['error'][$i] : $files['error'];
        
        if ($file_error !== UPLOAD_ERR_OK) {
            $errors[] = "Ошибка загрузки файла {$file_name}";
            continue;
        }
        
        // Валидация файла
        $validation = validateImage($file_tmp, $file_size, $file_name);
        if ($validation !== true) {
            $errors[] = $validation;
            continue;
        }
        
        // Генерация уникального имени файла
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Создаем безопасное имя файла из оригинального названия
        $safe_original_name = sanitizeFileName($file_name);
        $unique_name = uniqid() . '_' . time() . '_' . $safe_original_name;
        $file_path = $upload_dir . $unique_name;
        
        // Перемещение файла
        if (move_uploaded_file($file_tmp, $file_path)) {
            // Обработка изображения (ресайз, оптимизация)
            processImage($file_path);
            
            // Получение следующего порядкового номера
            $stmt = $pdo->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 as next_order FROM property_images WHERE property_id = ?");
            $stmt->execute([$property_id]);
            $next_order = $stmt->fetchColumn();
            
            // Сохранение в базу данных
            $stmt = $pdo->prepare("
                INSERT INTO property_images (property_id, filename, original_name, file_path, file_size, mime_type, sort_order) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $mime_type = mime_content_type($file_path);
            $stmt->execute([
                $property_id,
                $unique_name,
                $file_name,
                $file_path,
                $file_size,
                $mime_type,
                $next_order
            ]);
            
            $image_id = $pdo->lastInsertId();
            
            $uploaded_files[] = [
                'id' => $image_id,
                'filename' => $unique_name,
                'original_name' => $file_name,
                'url' => $file_path,
                'sort_order' => $next_order,
                'caption' => '',
                'is_cover' => false
            ];
        } else {
            $errors[] = "Не удалось сохранить файл {$file_name}";
        }
    }
    
    echo gde_json([
        'success' => true,
        'uploaded' => $uploaded_files,
        'errors' => $errors
    ]);
}

function handleImageDelete($pdo, $property_id, $upload_dir) {
    try {
        $image_id = intval($_POST['image_id'] ?? 0);
        
        if (!$image_id) {
            http_response_code(400);
            echo gde_json(['success' => false, 'error' => 'Не указан ID изображения']);
            return;
        }
        
        // Получение информации об изображении
        $stmt = $pdo->prepare("SELECT * FROM property_images WHERE id = ? AND property_id = ?");
        $stmt->execute([$image_id, $property_id]);
        $image = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$image) {
            http_response_code(404);
            echo gde_json(['success' => false, 'error' => 'Изображение не найдено']);
            return;
        }
        
        // Удаление файла
        if (file_exists($image['file_path'])) {
            unlink($image['file_path']);
        }
        
        // Удаление миниатюры
        $thumb_path = str_replace('.', '_thumb.', $image['file_path']);
        if (file_exists($thumb_path)) {
            unlink($thumb_path);
        }
        
        // Удаление из базы данных
        $stmt = $pdo->prepare("DELETE FROM property_images WHERE id = ?");
        $stmt->execute([$image_id]);
        
        echo gde_json(['success' => true]);
        exit;
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['success' => false, 'error' => 'Ошибка сервера: ' . 'Ошибка обработки данных']);
        exit;
    }
}

function handleBulkDelete($pdo, $property_id, $upload_dir) {
    try {
        $image_ids = $_POST['image_ids'] ?? [];
        
        if (empty($image_ids) || !is_array($image_ids)) {
            http_response_code(400);
            echo gde_json(['success' => false, 'error' => 'Не указаны ID изображений']);
            exit;
        }
        
        $deleted_count = 0;
        $errors = [];
        
        foreach ($image_ids as $image_id) {
            $image_id = intval($image_id);
            if (!$image_id) continue;
            
            // Получение информации об изображении
            $stmt = $pdo->prepare("SELECT * FROM property_images WHERE id = ? AND property_id = ?");
            $stmt->execute([$image_id, $property_id]);
            $image = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$image) {
                $errors[] = "Изображение ID $image_id не найдено";
                continue;
            }
            
            // Удаление файла
            if (file_exists($image['file_path'])) {
                unlink($image['file_path']);
            }
            
            // Удаление миниатюры
            $thumb_path = str_replace('.', '_thumb.', $image['file_path']);
            if (file_exists($thumb_path)) {
                unlink($thumb_path);
            }
            
            // Удаление из базы данных
            $stmt = $pdo->prepare("DELETE FROM property_images WHERE id = ?");
            $stmt->execute([$image_id]);
            
            $deleted_count++;
        }
        
        if ($deleted_count > 0) {
            $message = "Удалено изображений: $deleted_count";
            if (!empty($errors)) {
                $message .= ". Ошибки: " . implode(', ', $errors);
            }
            echo gde_json(['success' => true, 'message' => $message, 'deleted_count' => $deleted_count]);
        } else {
            echo gde_json(['success' => false, 'error' => 'Не удалось удалить ни одного изображения']);
        }
        exit;
        
    } catch (Exception $e) {
        http_response_code(500);
        echo gde_json(['success' => false, 'error' => 'Ошибка сервера: ' . 'Ошибка обработки данных']);
        exit;
    }
}

function handleUpdateOrder($pdo, $property_id) {
    $image_id = intval($_POST['image_id'] ?? 0);
    $sort_order = intval($_POST['sort_order'] ?? 0);


    if (!$image_id) {
        http_response_code(400);
        echo gde_json(['error' => 'Не указан ID изображения']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE property_images SET sort_order = ? WHERE id = ? AND property_id = ?");
    if ($stmt->execute([$sort_order, $image_id, $property_id])) {
        $affected = $stmt->rowCount();

        echo gde_json(['success' => true, 'affected_rows' => $affected]);
        exit;
    } else {
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка обновления порядка']);
        exit;
    }
}

function handleUpdateCaption($pdo, $property_id) {
    $image_id = intval($_POST['image_id'] ?? 0);
    $caption = trim($_POST['caption'] ?? '');
    
    if (!$image_id) {
        http_response_code(400);
        echo gde_json(['error' => 'Не указан ID изображения']);
        return;
    }
    
    $stmt = $pdo->prepare("UPDATE property_images SET caption = ? WHERE id = ? AND property_id = ?");
    $stmt->execute([$caption, $image_id, $property_id]);
    
    echo gde_json(['success' => true]);
}

function handleSetCover($pdo, $property_id) {
    $image_id = intval($_POST['image_id'] ?? 0);
    
    if (!$image_id) {
        http_response_code(400);
        echo gde_json(['error' => 'Не указан ID изображения']);
        return;
    }
    
    $pdo->beginTransaction();
    
    try {
        // Сброс текущей обложки
        $stmt = $pdo->prepare("UPDATE property_images SET is_cover = FALSE WHERE property_id = ?");
        $stmt->execute([$property_id]);
        
        // Установка новой обложки
        $stmt = $pdo->prepare("UPDATE property_images SET is_cover = TRUE WHERE id = ? AND property_id = ?");
        $stmt->execute([$image_id, $property_id]);
        
        $pdo->commit();
        echo gde_json(['success' => true]);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo gde_json(['error' => 'Ошибка установки обложки']);
    }
}

function validateImage($file_tmp, $file_size, $file_name) {
    // Проверка типа файла
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    $file_type = mime_content_type($file_tmp);
    
    if (!in_array($file_type, $allowed_types)) {
        return "Неподдерживаемый тип файла {$file_name}. Поддерживаются: JPEG, JPG, PNG, WebP";
    }
    
    // Проверка расширения файла
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_extensions)) {
        return "Неподдерживаемое расширение файла {$file_name}. Поддерживаются: jpg, jpeg, png, webp";
    }
    
    // Проверка на валидность изображения
    $image_info = getimagesize($file_tmp);
    if ($image_info === false) {
        return "Файл {$file_name} не является изображением";
    }
    
    return true;
}

function processImage($file_path) {
    $image_info = getimagesize($file_path);
    if (!$image_info) return;
    
    $width = $image_info[0];
    $height = $image_info[1];
    $type = $image_info[2];
    
    // Создание ресурса изображения
    switch ($type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($file_path);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($file_path);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($file_path);
            break;
        default:
            return;
    }
    
    if (!$source) return;
    
    // Создание миниатюры (300x200)
    $thumb_width = 300;
    $thumb_height = 200;
    
    $thumb = imagecreatetruecolor($thumb_width, $thumb_height);
    
    // Сохранение прозрачности для PNG
    if ($type == IMAGETYPE_PNG) {
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
        $transparent = imagecolorallocatealpha($thumb, 255, 255, 255, 127);
        imagefill($thumb, 0, 0, $transparent);
    }
    
    imagecopyresampled($thumb, $source, 0, 0, 0, 0, $thumb_width, $thumb_height, $width, $height);
    
    // Сохранение миниатюры
    $thumb_path = str_replace('.', '_thumb.', $file_path);
    
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($thumb, $thumb_path, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($thumb, $thumb_path, 8);
            break;
        case IMAGETYPE_GIF:
            imagegif($thumb, $thumb_path);
            break;
    }
    
    imagedestroy($source);
    imagedestroy($thumb);
    
    // Оптимизация основного изображения если оно слишком большое
    if ($width > 1920 || $height > 1080) {
        $new_width = min($width, 1920);
        $new_height = ($height * $new_width) / $width;
        
        if ($new_height > 1080) {
            $new_height = 1080;
            $new_width = ($width * $new_height) / $height;
        }
        
        $resized = imagecreatetruecolor($new_width, $new_height);
        
        if ($type == IMAGETYPE_PNG) {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
            imagefill($resized, 0, 0, $transparent);
        }
        
        $source = imagecreatefromjpeg($file_path); // Перезагружаем источник
        imagecopyresampled($resized, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        
        // Сохранение оптимизированного изображения
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($resized, $file_path, 85);
                break;
            case IMAGETYPE_PNG:
                imagepng($resized, $file_path, 8);
                break;
            case IMAGETYPE_GIF:
                imagegif($resized, $file_path);
                break;
        }
        
        imagedestroy($source);
        imagedestroy($resized);
    }
}

function sanitizeFileName($filename) {
    // Получаем имя файла без расширения и расширение отдельно
    $pathinfo = pathinfo($filename);
    $name = $pathinfo['filename'];
    $extension = isset($pathinfo['extension']) ? '.' . $pathinfo['extension'] : '';
    
    // Транслитерация русских символов
    $transliteration = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
        'е' => 'e', 'ё' => 'yo', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
        'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
        'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'ts', 'ч' => 'ch',
        'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
        'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
        'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D',
        'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I',
        'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N',
        'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T',
        'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'Ts', 'Ч' => 'Ch',
        'Ш' => 'Sh', 'Щ' => 'Sch', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '',
        'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya'
    ];
    
    // Применяем транслитерацию
    $name = strtr($name, $transliteration);
    
    // Заменяем пробелы и специальные символы на подчеркивания
    $name = preg_replace('/[^a-zA-Z0-9\-_]/', '_', $name);
    
    // Убираем множественные подчеркивания
    $name = preg_replace('/_+/', '_', $name);
    
    // Убираем подчеркивания в начале и конце
    $name = trim($name, '_');
    
    // Ограничиваем длину имени файла
    if (mb_strlen($name) > 50) {
        $name = mb_substr($name, 0, 50);
    }
    
    // Если имя пустое, генерируем случайное
    if (empty($name)) {
        $name = 'image_' . uniqid();
    }
    
    return $name . $extension;
}

function handleFilePondUpload($pdo, $property_id, $upload_dir) {
    // FilePond отправляет файлы с именем поля из HTML (name="images")
    $file = null;
    
    // Проверяем все возможные имена полей
    $possible_names = ['images', 'filepond', 'file'];
    foreach ($possible_names as $name) {
        if (isset($_FILES[$name]) && $_FILES[$name]['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES[$name];
            break;
        }
    }
    
    // Если не найден, берем первый доступный файл
    if (!$file) {
        foreach ($_FILES as $uploaded_file) {
            if (is_array($uploaded_file) && isset($uploaded_file['error']) && $uploaded_file['error'] === UPLOAD_ERR_OK) {
                $file = $uploaded_file;
                break;
            }
        }
    }
    
    if (!$file) {
        http_response_code(400);

        echo 'Файл не загружен';
        return;
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo 'Ошибка загрузки файла';
        return;
    }
    
    // Валидация файла
    $validation = validateImage($file['tmp_name'], $file['size'], $file['name']);
    if ($validation !== true) {
        http_response_code(400);
        echo $validation;
        return;
    }
    
    // Проверяем количество уже загруженных изображений
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM property_images WHERE property_id = ?");
    $stmt->execute([$property_id]);
    $current_count = $stmt->fetchColumn();
    
    if ($current_count >= 50) {
        http_response_code(400);
        echo 'Превышен лимит в 50 изображений';
        return;
    }
    
    // Генерируем уникальное имя файла
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $unique_name = uniqid() . '_' . time() . '.' . $file_extension;
    $file_path = $upload_dir . $unique_name;
    
    // Перемещаем файл
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        // Получаем следующий порядковый номер
        $stmt = $pdo->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM property_images WHERE property_id = ?");
        $stmt->execute([$property_id]);
        $next_order = $stmt->fetchColumn();
        
        // Сохраняем в базу данных
        $stmt = $pdo->prepare("
            INSERT INTO property_images (property_id, original_name, filename, file_path, file_size, mime_type, sort_order) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $relative_path = "uploads/properties/{$property_id}/gallery/" . $unique_name;
        $mime_type = mime_content_type($file_path);
        
        try {
            $stmt->execute([
                $property_id,
                sanitizeFileName($file['name']),
                $unique_name,
                $relative_path,
                $file['size'],
                $mime_type,
                $next_order
            ]);
            
            $image_id = $pdo->lastInsertId();
            
            // FilePond ожидает простой текстовый ответ с ID файла
            echo $image_id;
        } catch (Exception $e) {

            http_response_code(500);
            echo 'Ошибка сохранения в базу данных: ' . 'Ошибка обработки данных';
        }
    } else {
        http_response_code(500);
        echo 'Не удалось сохранить файл';
    }
}
?>
