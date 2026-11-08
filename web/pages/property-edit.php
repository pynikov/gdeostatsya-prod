<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/property-progress.php';
require_once dirname(__DIR__) . '/includes/config.php';

// Проверяем авторизацию владельца
$owner_logged_in = isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'];
if (!$owner_logged_in) {
    header('Location: /login.php');
    exit;
}

$owner_id = $_SESSION['owner_id'];
$property_id = $_GET['id'] ?? null;

if (!$property_id) {
    header('Location: /owners.php');
    exit;
}

$pdo = getDBConnection();

// Получаем объект и проверяем права доступа
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
$stmt->execute([$property_id, $owner_id]);
$property = $stmt->fetch();

if (!$property) {
    gde_deny('Объект не найден или недоступен в этом кабинете.',404);
}

// Получаем данные владельца
$stmt = $pdo->prepare("SELECT * FROM owners WHERE id = ?");
$stmt->execute([$owner_id]);
$owner_data = $stmt->fetch();

// Проверяем, был ли объект только что создан
$success_message = '';


// Функция для расчета процента заполненности блока
function calculateBlockCompletion($property, $block_number) {
    return gde_property_block_completion($property, (int)$block_number);
}

function getBlockStatusIcon($completion) {
    if ($completion['percentage'] == 100) {
        return '●'; // Полностью заполнен - зеленый круг
    } elseif ($completion['has_required_missing']) {
        return '●'; // Есть незаполненные обязательные поля - красный круг
    } elseif ($completion['percentage'] >= 75) {
        return '●'; // Почти заполнен (75%+) - светло-зеленый круг
    } elseif ($completion['percentage'] >= 50) {
        return '●'; // Частично заполнен (50-74%) - желтый круг
    } elseif ($completion['percentage'] > 0) {
        return '●'; // Начато заполнение (1-49%) - оранжевый круг
    } else {
        return '○'; // Пустой - серый круг
    }
}

// Функция для получения CSS класса статуса блока
function getBlockStatusClass($completion) {
    if ($completion['percentage'] == 100) {
        return 'property-block-status-icon property-block-status-completed';
    } elseif ($completion['has_required_missing']) {
        return 'property-block-status-icon property-block-status-missing';
    } elseif ($completion['percentage'] >= 75) {
        return 'property-block-status-icon property-block-status-mostly';
    } elseif ($completion['percentage'] >= 50) {
        return 'property-block-status-icon property-block-status-partial';
    } elseif ($completion['percentage'] > 0) {
        return 'property-block-status-icon property-block-status-started';
    } else {
        return 'property-block-status-icon property-block-status-empty';
    }
}

// Функция для генерации HTML блока статуса
function renderBlockStatus($property, $block_number) {
    $completion = calculateBlockCompletion($property, $block_number);
    $status_class = getBlockStatusClass($completion);
    $status_icon = getBlockStatusIcon($completion);
    
    return sprintf(
        '<span class="%s">%s</span>
         <span class="completion-percentage %s" 
               data-block="%d"
               data-percentage="%d"
               data-missing-required="%s"
               data-filled-optional="%d"
               data-total-optional="%d"
               title="Нажмите для подробной информации">
            %d%%
         </span>',
        $status_class,
        $status_icon,
        $status_class,
        $block_number,
        $completion['percentage'],
        htmlspecialchars(gde_json($completion['missing_required'])),
        $completion['filled_optional'],
        $completion['total_optional'],
        $completion['percentage']
    );
}

// Обработка сохранения блока 1
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_1') {
    $name = trim($_POST['name']);
    $name_en = trim($_POST['name_en']);
    $type = $_POST['type'];
    $official_stars = (int)$_POST['official_stars'];
    $registry_number = trim($_POST['registry_number']);
    $opening_year = $_POST['opening_year'] ? (int)$_POST['opening_year'] : null;
    $floors_count = $_POST['floors_count'] ? (int)$_POST['floors_count'] : null;
    $rooms_total = (int)$_POST['rooms_total'];
    $staff_languages = gde_json($_POST['staff_languages'] ?? []);
    $has_reception = (int)$_POST['has_reception'];
    $reception_hours = trim($_POST['reception_hours']);
    $self_checkin_enabled = isset($_POST['self_checkin_enabled']) ? 1 : 0;
    $self_checkin_instructions = trim($_POST['self_checkin_instructions']);
    
    // Обновляем основную таблицу properties
    $stmt = $pdo->prepare("
        UPDATE properties SET 
            name = ?, name_en = ?, type = ?, official_stars = ?, registry_number = ?, 
            opening_year = ?, floors_count = ?, rooms_total = ?, staff_languages = ?,
            has_reception = ?, reception_hours = ?, self_checkin_enabled = ?, self_checkin_instructions = ?
        WHERE id = ? AND owner_id = ?
    ");
    
    if ($stmt->execute([
        $name, $name_en, $type, $official_stars, $registry_number,
        $opening_year, $floors_count, $rooms_total, $staff_languages,
        $has_reception, $reception_hours, 
        $self_checkin_enabled, $self_checkin_instructions,
        $property['id'], $owner_id
    ])) {
        // Сохраняем информацию о блоке
        $block_data = [
            'completed_at' => date('Y-m-d H:i:s'),
            'fields_filled' => [
                'name' => !empty($name),
                'name_en' => !empty($name_en),
                'type' => !empty($type),
                'official_stars' => isset($official_stars),
                'registry_number' => !empty($registry_number),
                'opening_year' => !empty($opening_year),
                'floors_count' => !empty($floors_count),
                'rooms_total' => !empty($rooms_total),
                'staff_languages' => !empty($_POST['staff_languages']),
                'has_reception' => isset($has_reception),
                'reception_hours' => !empty($reception_hours),
                'self_checkin_enabled' => $self_checkin_enabled,
                'self_checkin_instructions' => !empty($self_checkin_instructions)
            ]
        ];
        
        $stmt = $pdo->prepare("
            INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
            VALUES (?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE 
            block_data = VALUES(block_data), 
            is_completed = VALUES(is_completed)
        ");
        $stmt->execute([$property['id'], 1, gde_json($block_data)]);
        
        // Обновляем данные объекта
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
        $stmt->execute([$property_id, $owner_id]);
        $property = $stmt->fetch();
        
        $success_message = "Блок 1 успешно сохранен!";
        
        // Если это AJAX запрос, возвращаем JSON
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo gde_json(['success' => true, 'message' => $success_message]);
            exit;
        }
    }
}

// Обработка сохранения блока 2
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_2') {
    // Обработка телефонов
    $phones = [];
    if (isset($_POST['phones'])) {
        foreach ($_POST['phones'] as $index => $phone_data) {
            if (!empty($phone_data['numberE164'])) {
                // Нормализация номера в E.164
                $number = preg_replace('/[^\d+]/', '', $phone_data['numberE164']);
                if (preg_match('/^8(\d{10})$/', $number, $matches)) {
                    $number = '+7' . $matches[1];
                } elseif (preg_match('/^(\d{11})$/', $number, $matches)) {
                    $number = '+' . $matches[1];
                } elseif (!preg_match('/^\+\d{11,15}$/', $number)) {
                    continue; // Пропускаем некорректные номера
                }
                
                $phones[] = [
                    'label' => trim($phone_data['label'] ?? ''),
                    'numberE164' => $number,
                    'ext' => trim($phone_data['ext'] ?? ''),
                    'isPrimary' => isset($phone_data['isPrimary']) && $phone_data['isPrimary'] == $index,
                    'hours' => trim($phone_data['hours'] ?? '')
                ];
            }
        }
    }
    
    // Обработка email адресов
    $emails = [];
    if (isset($_POST['emails'])) {
        foreach ($_POST['emails'] as $index => $email_data) {
            if (!empty($email_data['address']) && filter_var($email_data['address'], FILTER_VALIDATE_EMAIL)) {
                $emails[] = [
                    'label' => trim($email_data['label'] ?? ''),
                    'address' => trim($email_data['address']),
                    'public' => isset($email_data['public']),
                    'isPrimary' => isset($email_data['isPrimary']) && $email_data['isPrimary'] == $index
                ];
            }
        }
    }
    
    // Обработка сайта
    $website = '';
    if (!empty($_POST['website'])) {
        $website = trim($_POST['website']);
        if (!preg_match('/^https?:\/\//', $website)) {
            $website = 'https://' . $website;
        }
        if (!filter_var($website, FILTER_VALIDATE_URL)) {
            $website = '';
        }
    }
    
    // Обработка мессенджеров
    $messengers = [];
    if (isset($_POST['messengers'])) {
        foreach ($_POST['messengers'] as $messenger_data) {
            if (!empty($messenger_data['handleOrUrl']) && !empty($messenger_data['type'])) {
                $handle = trim($messenger_data['handleOrUrl']);
                
                // Нормализация для WhatsApp
                if ($messenger_data['type'] === 'whatsapp') {
                    if (preg_match('/^\+?7(\d{10})$/', $handle, $matches)) {
                        $handle = 'https://wa.me/7' . $matches[1];
                    } elseif (!preg_match('/^https:\/\/wa\.me\//', $handle)) {
                        $handle = 'https://wa.me/' . ltrim($handle, '+');
                    }
                }
                
                // Нормализация для Telegram
                if ($messenger_data['type'] === 'telegram') {
                    if (preg_match('/^@?([a-zA-Z0-9_]+)$/', $handle, $matches)) {
                        $handle = 'https://t.me/' . $matches[1];
                    } elseif (!preg_match('/^https:\/\/t\.me\//', $handle)) {
                        continue;
                    }
                }
                
                $messengers[] = [
                    'type' => $messenger_data['type'],
                    'handleOrUrl' => $handle,
                    'label' => trim($messenger_data['label'] ?? '')
                ];
            }
        }
    }
    
    // Обработка соцсетей
    $socials = [];
    if (isset($_POST['socials'])) {
        foreach ($_POST['socials'] as $social_data) {
            if (!empty($social_data['url']) && !empty($social_data['type'])) {
                $url = trim($social_data['url']);
                
                // Валидация доменов
                $valid = false;
                if ($social_data['type'] === 'vk' && (strpos($url, 'vk.com') !== false || strpos($url, 'vkontakte.ru') !== false)) {
                    $valid = true;
                } elseif ($social_data['type'] === 'ok' && strpos($url, 'ok.ru') !== false) {
                    $valid = true;
                }
                
                if ($valid && filter_var($url, FILTER_VALIDATE_URL)) {
                    $socials[] = [
                        'type' => $social_data['type'],
                        'url' => $url,
                        'label' => trim($social_data['label'] ?? '')
                    ];
                }
            }
        }
    }
    
    // Сохранение в базу данных
    $stmt = $pdo->prepare("
        UPDATE properties SET 
            phones = ?, emails = ?, website = ?, messengers = ?, socials = ?
        WHERE id = ? AND owner_id = ?
    ");
    
    if ($stmt->execute([
        gde_json($phones), gde_json($emails), $website, 
        gde_json($messengers), gde_json($socials),
        $property['id'], $owner_id
    ])) {
        // Сохраняем информацию о блоке
        $block_data = [
            'completed_at' => date('Y-m-d H:i:s'),
            'fields_filled' => [
                'phones' => !empty($phones),
                'emails' => !empty($emails),
                'website' => !empty($website),
                'messengers' => !empty($messengers),
                'socials' => !empty($socials)
            ]
        ];
        
        $stmt = $pdo->prepare("
            INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
            VALUES (?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE 
            block_data = VALUES(block_data), 
            is_completed = VALUES(is_completed)
        ");
        $stmt->execute([$property['id'], 2, gde_json($block_data)]);
        
        // Обновляем данные объекта
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
        $stmt->execute([$property_id, $owner_id]);
        $property = $stmt->fetch();
        
        $success_message = "Блок 2 успешно сохранен!";
        
        // Если это AJAX запрос, возвращаем JSON
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo gde_json(['success' => true, 'message' => $success_message]);
            exit;
        }
    }
}

// Обработка сохранения блока 3
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_3') {
    // Обработка адреса
    $address_country = 'Россия'; // Фиксированно
    $address_region = trim($_POST['address_region'] ?? '');
    $address_city = trim($_POST['address_city'] ?? '');
    $address_street = trim($_POST['address_street'] ?? '');
    $address_house = trim($_POST['address_house'] ?? '');
    $address_postal_code = trim($_POST['address_postal_code'] ?? '');
    
    // Валидация обязательных полей адреса
    if (empty($address_region) || empty($address_city) || empty($address_street) || empty($address_house)) {
        $error_message = "Заполните все обязательные поля адреса!";
    } else {
        // Обработка расстояния до центра
        $distance_to_center = null;
        if (!empty($_POST['distance_to_center'])) {
            $distance = floatval($_POST['distance_to_center']);
            if ($distance >= 0) {
                $distance_to_center = $distance;
            }
        }
        
        // Обработка ключевых объектов
        $poi_list = [];
        if (isset($_POST['poi'])) {
            foreach ($_POST['poi'] as $index => $poi_data) {
                if (!empty($poi_data['name'])) {
                    $poi_list[] = [
                        'type' => trim($poi_data['type'] ?? ''),
                        'name' => trim($poi_data['name']),
                        'distance_km' => !empty($poi_data['distance_km']) ? floatval($poi_data['distance_km']) : null,
                        'travel_time_min' => !empty($poi_data['travel_time_min']) ? intval($poi_data['travel_time_min']) : null,
                        'transport_method' => trim($poi_data['transport_method'] ?? ''),
                        'order' => intval($poi_data['order'] ?? $index + 1)
                    ];
                }
            }
            
            // Сортировка по порядку
            usort($poi_list, function($a, $b) {
                return $a['order'] - $b['order'];
            });
        }
        
        // Обработка nearby
        $nearby_list = [];
        if (isset($_POST['nearby'])) {
            foreach ($_POST['nearby'] as $index => $nearby_data) {
                if (!empty($nearby_data['name'])) {
                    $nearby_list[] = [
                        'category' => trim($nearby_data['category'] ?? ''),
                        'name' => trim($nearby_data['name']),
                        'distance' => trim($nearby_data['distance'] ?? ''),
                        'direction' => trim($nearby_data['direction'] ?? ''),
                        'order' => intval($nearby_data['order'] ?? $index + 1)
                    ];
                }
            }
            
            // Сортировка по порядку
            usort($nearby_list, function($a, $b) {
                return $a['order'] - $b['order'];
            });
        }
        
        // Формируем полный адрес для поля address
        $full_address = $address_street . ', ' . $address_house;
        
        // Сохранение в базу данных
        $stmt = $pdo->prepare("
            UPDATE properties SET 
                address = ?, address_country = ?, address_region = ?, address_city = ?, 
                address_street = ?, address_house = ?, address_postal_code = ?,
                distance_to_center = ?, poi_list = ?, nearby_list = ?
            WHERE id = ? AND owner_id = ?
        ");
        
        if ($stmt->execute([
            $full_address, $address_country, $address_region, $address_city, 
            $address_street, $address_house, $address_postal_code,
            $distance_to_center, gde_json($poi_list), gde_json($nearby_list),
            $property['id'], $owner_id
        ])) {
            // Сохраняем информацию о блоке
            $block_data = [
                'completed_at' => date('Y-m-d H:i:s'),
                'fields_filled' => [
                    'address' => !empty($address_region) && !empty($address_city) && !empty($address_street) && !empty($address_house),
                    'distance_to_center' => !is_null($distance_to_center),
                    'poi_list' => !empty($poi_list),
                    'nearby_list' => !empty($nearby_list)
                ]
            ];
            
            $stmt = $pdo->prepare("
                INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
                VALUES (?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE 
                block_data = VALUES(block_data), 
                is_completed = VALUES(is_completed)
            ");
            $stmt->execute([$property['id'], 3, gde_json($block_data)]);
            
            // Автоматически обновляем координаты по адресу
            require_once 'geocoding.php';
            $geocode_result = updatePropertyCoordinates($property['id'], $pdo);
            
            // Обновляем данные объекта
            $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
            $stmt->execute([$property_id, $owner_id]);
            $property = $stmt->fetch();
            
            $success_message = "Блок 3 успешно сохранен!";
            if ($geocode_result['success']) {
                $success_message .= " Координаты автоматически обновлены.";
            } else {
                $success_message .= " Не удалось определить координаты автоматически.";
            }
            
            // Если это AJAX запрос, возвращаем JSON
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo gde_json(['success' => true, 'message' => $success_message]);
                exit;
            }
        }
    }
}

// Обработка сохранения блока 4
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_4') {
    // Обработка данных парковки
    $parking_data = null;
    
    // Проверяем, заполнено ли хотя бы одно поле парковки
    $has_parking_data = false;
    $parking_fields = ['parking_type', 'parking_security', 'parking_cctv', 'parking_spaces', 
                      'parking_disabled_spaces', 'parking_free', 'parking_hourly_price', 
                      'parking_daily_price', 'parking_payment_terms', 'parking_reservation_required', 
                      'parking_clearance'];
    
    foreach ($parking_fields as $field) {
        if (!empty($_POST[$field]) || (isset($_POST[$field]) && $_POST[$field] !== '')) {
            $has_parking_data = true;
            break;
        }
    }
    
    if ($has_parking_data) {
        $parking_data = [
            'type' => trim($_POST['parking_type'] ?? ''),
            'security' => isset($_POST['parking_security']),
            'cctv' => isset($_POST['parking_cctv']),
            'spaces' => !empty($_POST['parking_spaces']) ? intval($_POST['parking_spaces']) : null,
            'disabled_spaces' => !empty($_POST['parking_disabled_spaces']) ? intval($_POST['parking_disabled_spaces']) : null,
            'free' => isset($_POST['parking_free']),
            'hourly_price' => null,
            'daily_price' => null,
            'payment_terms' => trim($_POST['parking_payment_terms'] ?? ''),
            'reservation_required' => isset($_POST['parking_reservation_required']),
            'clearance' => !empty($_POST['parking_clearance']) ? floatval($_POST['parking_clearance']) : null
        ];
        
        // Обработка цен только если парковка не бесплатная
        if (!$parking_data['free']) {
            if (!empty($_POST['parking_hourly_price'])) {
                $parking_data['hourly_price'] = floatval($_POST['parking_hourly_price']);
            }
            if (!empty($_POST['parking_daily_price'])) {
                $parking_data['daily_price'] = floatval($_POST['parking_daily_price']);
            }
        }
        
        // Валидация
        if ($parking_data['spaces'] !== null && $parking_data['spaces'] < 0) {
            $parking_data['spaces'] = 0;
        }
        if ($parking_data['disabled_spaces'] !== null && $parking_data['disabled_spaces'] < 0) {
            $parking_data['disabled_spaces'] = 0;
        }
        if ($parking_data['clearance'] !== null && $parking_data['clearance'] < 0) {
            $parking_data['clearance'] = null;
        }
        if ($parking_data['hourly_price'] !== null && $parking_data['hourly_price'] < 0) {
            $parking_data['hourly_price'] = null;
        }
        if ($parking_data['daily_price'] !== null && $parking_data['daily_price'] < 0) {
            $parking_data['daily_price'] = null;
        }
    }
    
    // Сохранение в базу данных
    $stmt = $pdo->prepare("
        UPDATE properties SET parking_data = ?
        WHERE id = ? AND owner_id = ?
    ");
    
    if ($stmt->execute([
        $parking_data ? gde_json($parking_data) : null,
        $property['id'], $owner_id
    ])) {
        // Сохраняем информацию о блоке
        $block_data = [
            'completed_at' => date('Y-m-d H:i:s'),
            'fields_filled' => [
                'parking' => !is_null($parking_data)
            ]
        ];
        
        $stmt = $pdo->prepare("
            INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
            VALUES (?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE 
            block_data = VALUES(block_data), 
            is_completed = VALUES(is_completed)
        ");
        $stmt->execute([$property['id'], 4, gde_json($block_data)]);
        
        // Обновляем данные объекта
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
        $stmt->execute([$property_id, $owner_id]);
        $property = $stmt->fetch();
        
        $success_message = "Блок 4 успешно сохранен!";
        
        // Если это AJAX запрос, возвращаем JSON
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo gde_json(['success' => true, 'message' => $success_message]);
            exit;
        }
    }
}

// Обработка сохранения блока 5
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_5') {
    // Обработка цены "от" за ночь (обязательное поле)
    $price_from_rub = null;
    if (!empty($_POST['price_from_rub'])) {
        $price = floatval($_POST['price_from_rub']);
        if ($price >= 0) {
            $price_from_rub = round($price, 2);
        }
    }
    
    if (is_null($price_from_rub)) {
        $error_message = "Укажите цену 'от' за ночь!";
    } else {
        // Обработка туристического сбора
        $tourist_tax = [
            'has_tourist_tax' => isset($_POST['has_tourist_tax']),
            'amount_rub' => null
        ];
        
        if ($tourist_tax['has_tourist_tax'] && !empty($_POST['tourist_tax_amount'])) {
            $tax_amount = floatval($_POST['tourist_tax_amount']);
            if ($tax_amount >= 0) {
                $tourist_tax['amount_rub'] = round($tax_amount, 2);
            }
        }
        
        // Валидация туристического сбора
        if ($tourist_tax['has_tourist_tax'] && is_null($tourist_tax['amount_rub'])) {
            $error_message = "Укажите сумму туристического сбора!";
        } else {
            // Обработка условий предоплаты
            $payment_conditions = trim($_POST['payment_conditions'] ?? '');
            
            // Обработка способов оплаты
            $payment_methods = [];
            if (isset($_POST['payment_methods']) && is_array($_POST['payment_methods'])) {
                $allowed_methods = ['cash', 'card_mir', 'card_visa', 'card_mastercard', 'sbp', 'bank_transfer', 'qr'];
                foreach ($_POST['payment_methods'] as $method) {
                    if (in_array($method, $allowed_methods)) {
                        $payment_methods[] = $method;
                    }
                }
            }
            
            // Сохранение в базу данных
            $stmt = $pdo->prepare("
                UPDATE properties SET 
                    price_from_rub = ?, tourist_tax = ?, payment_conditions = ?, payment_methods = ?
                WHERE id = ? AND owner_id = ?
            ");
            
            if ($stmt->execute([
                $price_from_rub, 
                gde_json($tourist_tax), 
                $payment_conditions ?: null,
                !empty($payment_methods) ? gde_json($payment_methods) : null,
                $property['id'], $owner_id
            ])) {
                // Сохраняем информацию о блоке
                $block_data = [
                    'completed_at' => date('Y-m-d H:i:s'),
                    'fields_filled' => [
                        'price_from_rub' => !is_null($price_from_rub),
                        'tourist_tax' => $tourist_tax['has_tourist_tax'],
                        'payment_conditions' => !empty($payment_conditions),
                        'payment_methods' => !empty($payment_methods)
                    ]
                ];
                
                $stmt = $pdo->prepare("
                    INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
                    VALUES (?, ?, ?, 1)
                    ON DUPLICATE KEY UPDATE 
                    block_data = VALUES(block_data), 
                    is_completed = VALUES(is_completed)
                ");
                $stmt->execute([$property['id'], 5, gde_json($block_data)]);
                
                // Обновляем данные объекта
                $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
                $stmt->execute([$property_id, $owner_id]);
                $property = $stmt->fetch();
                
                $success_message = "Блок 5 успешно сохранен!";
                
                // Если это AJAX запрос, возвращаем JSON
                if (isset($_POST['ajax'])) {
                    header('Content-Type: application/json');
                    echo gde_json(['success' => true, 'message' => $success_message]);
                    exit;
                }
            }
        }
    }
}

// Обработка сохранения блока 6
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_6') {
    // Обработка категорий номеров
    $room_categories = [];
    
    if (isset($_POST['room_categories']) && is_array($_POST['room_categories'])) {
        foreach ($_POST['room_categories'] as $index => $category_data) {
            $category_name = trim($category_data['name'] ?? '');
            
            // Пропускаем категории без названия
            if (empty($category_name)) {
                continue;
            }
            
            // Обработка тегов удобств
            $room_amenities = [];
            if (!empty($category_data['room_amenities'])) {
                $room_amenities = array_filter(array_map('trim', explode(',', $category_data['room_amenities'])));
            }
            
            $bathroom_amenities = [];
            if (!empty($category_data['bathroom_amenities'])) {
                $bathroom_amenities = array_filter(array_map('trim', explode(',', $category_data['bathroom_amenities'])));
            }
            
            $kitchen_amenities = [];
            if (!empty($category_data['kitchen_amenities'])) {
                $kitchen_amenities = array_filter(array_map('trim', explode(',', $category_data['kitchen_amenities'])));
            }
            
            $safety_amenities = [];
            if (!empty($category_data['safety_amenities'])) {
                $safety_amenities = array_filter(array_map('trim', explode(',', $category_data['safety_amenities'])));
            }
            
            // Обработка дополнительных мест
            $extra_bed = null;
            if (!empty($category_data['extra_bed_description'])) {
                $extra_bed = [
                    'description' => trim($category_data['extra_bed_description']),
                    'price' => !empty($category_data['extra_bed_price']) ? floatval($category_data['extra_bed_price']) : null
                ];
            }
            
            $room_categories[] = [
                'name' => $category_name,
                'description' => trim($category_data['description'] ?? ''),
                'floor_range' => trim($category_data['floor_range'] ?? ''),
                'has_balcony' => isset($category_data['has_balcony']),
                'extra_bed' => $extra_bed,
                'room_amenities' => $room_amenities,
                'bathroom_amenities' => $bathroom_amenities,
                'kitchen_amenities' => $kitchen_amenities,
                'safety_amenities' => $safety_amenities,
                'media_info' => trim($category_data['media_info'] ?? ''),
                'order' => intval($category_data['order'] ?? $index + 1)
            ];
        }
    }
    
    // Валидация - должна быть хотя бы одна категория
    if (empty($room_categories)) {
        $error_message = "Добавьте хотя бы одну категорию номеров!";
    } else {
        // Сортировка по порядку
        usort($room_categories, function($a, $b) {
            return $a['order'] - $b['order'];
        });
        
        // Сохранение в базу данных
        $stmt = $pdo->prepare("
            UPDATE properties SET room_categories = ?
            WHERE id = ? AND owner_id = ?
        ");
        
        if ($stmt->execute([
            gde_json($room_categories),
            $property['id'], $owner_id
        ])) {
            // Сохраняем информацию о блоке
            $block_data = [
                'completed_at' => date('Y-m-d H:i:s'),
                'fields_filled' => [
                    'room_categories' => !empty($room_categories),
                    'categories_count' => count($room_categories)
                ]
            ];
            
            $stmt = $pdo->prepare("
                INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
                VALUES (?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE 
                block_data = VALUES(block_data), 
                is_completed = VALUES(is_completed)
            ");
            $stmt->execute([$property['id'], 6, gde_json($block_data)]);
            
            // Обновляем данные объекта
            $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
            $stmt->execute([$property_id, $owner_id]);
            $property = $stmt->fetch();
            
            $success_message = "Блок 6 успешно сохранен!";
            
            // Если это AJAX запрос, возвращаем JSON
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo gde_json(['success' => true, 'message' => $success_message]);
                exit;
            }
        }
    }
}

// Обработка сохранения блока 7
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_7') {
    // Обработка количества ресторанов/баров
    $outlets_count = !empty($_POST['outlets_count']) ? intval($_POST['outlets_count']) : 0;
    if ($outlets_count < 0) $outlets_count = 0;
    
    // Обработка списка ресторанов/баров
    $outlets = [];
    if (isset($_POST['outlets']) && is_array($_POST['outlets'])) {
        foreach ($_POST['outlets'] as $index => $outlet_data) {
            $outlet_name = trim($outlet_data['name'] ?? '');
            
            // Пропускаем точки без названия
            if (empty($outlet_name)) {
                continue;
            }
            
            $outlets[] = [
                'name' => $outlet_name,
                'cuisine' => trim($outlet_data['cuisine'] ?? ''),
                'hours' => trim($outlet_data['hours'] ?? ''),
                'order' => intval($outlet_data['order'] ?? $index + 1)
            ];
        }
    }
    
    // Сортировка по порядку
    usort($outlets, function($a, $b) {
        return $a['order'] - $b['order'];
    });
    
    // Синхронизация количества с фактическим списком
    $outlets_count = count($outlets);
    
    // Обработка завтрака (обязательный блок)
    $breakfast = [
        'available' => isset($_POST['breakfast_available']),
        'type' => null,
        'hours' => null,
        'price_rub' => null,
        'children_policy' => null,
        'notes' => null
    ];
    
    if ($breakfast['available']) {
        $breakfast['type'] = trim($_POST['breakfast_type'] ?? '');
        $breakfast['hours'] = trim($_POST['breakfast_hours'] ?? '');
        $breakfast['children_policy'] = trim($_POST['breakfast_children_policy'] ?? '');
        $breakfast['notes'] = trim($_POST['breakfast_notes'] ?? '');
        
        if (!empty($_POST['breakfast_price_rub'])) {
            $price = floatval($_POST['breakfast_price_rub']);
            if ($price >= 0) {
                $breakfast['price_rub'] = $price;
            }
        }
        
        // Валидация завтрака
        if (empty($breakfast['type'])) {
            $error_message = "Укажите тип завтрака!";
        }
    }
    
    if (!isset($error_message)) {
        // Обработка рум-сервиса
        $room_service = null;
        if (isset($_POST['room_service_available'])) {
            $room_service = [
                'available' => true,
                'hours' => trim($_POST['room_service_hours'] ?? ''),
                'notes' => trim($_POST['room_service_notes'] ?? '')
            ];
        }
        
        // Обработка банкет/кейтеринг
        $banquet_catering = null;
        if (isset($_POST['banquet_catering_available'])) {
            $banquet_catering = [
                'available' => true,
                'description' => trim($_POST['banquet_catering_description'] ?? ''),
                'notes' => trim($_POST['banquet_catering_notes'] ?? '')
            ];
        }
        
        // Сохранение в базу данных
        $stmt = $pdo->prepare("
            UPDATE properties SET 
                outlets_count = ?, outlets = ?, breakfast = ?, 
                room_service = ?, banquet_catering = ?
            WHERE id = ? AND owner_id = ?
        ");
        
        if ($stmt->execute([
            $outlets_count,
            !empty($outlets) ? gde_json($outlets) : null,
            gde_json($breakfast),
            $room_service ? gde_json($room_service) : null,
            $banquet_catering ? gde_json($banquet_catering) : null,
            $property['id'], $owner_id
        ])) {
            // Сохраняем информацию о блоке
            $block_data = [
                'completed_at' => date('Y-m-d H:i:s'),
                'fields_filled' => [
                    'outlets_count' => $outlets_count > 0,
                    'outlets' => !empty($outlets),
                    'breakfast' => $breakfast['available'],
                    'room_service' => !is_null($room_service),
                    'banquet_catering' => !is_null($banquet_catering)
                ]
            ];
            
            $stmt = $pdo->prepare("
                INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
                VALUES (?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE 
                block_data = VALUES(block_data), 
                is_completed = VALUES(is_completed)
            ");
            $stmt->execute([$property['id'], 7, gde_json($block_data)]);
            
            // Обновляем данные объекта
            $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
            $stmt->execute([$property_id, $owner_id]);
            $property = $stmt->fetch();
            
            $success_message = "Блок 7 успешно сохранен!";
            
            // Если это AJAX запрос, возвращаем JSON
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo gde_json(['success' => true, 'message' => $success_message]);
                exit;
            }
        }
    }
}

// Обработка сохранения блока 8
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_8') {
    $services = [];
    
    // 8.1 Ресепшен / экспресс чек-ин/аут
    $services['reception_and_express'] = [
        'reception_247' => isset($_POST['reception_247']),
        'express_check_in_out' => isset($_POST['express_check_in_out'])
    ];
    
    // 8.2 Камера хранения / сейфы
    $services['storage_and_safes'] = [
        'luggage_storage' => isset($_POST['luggage_storage']),
        'safes' => isset($_POST['safes'])
    ];
    
    // 8.3 Прачечная / химчистка
    $services['laundry_dry_cleaning'] = [
        'laundry' => isset($_POST['laundry']),
        'dry_cleaning' => isset($_POST['dry_cleaning'])
    ];
    
    // 8.4 Консьерж / экскурсии / билетная касса
    $concierge_items = [];
    if (!empty($_POST['concierge_items'])) {
        $concierge_items = array_filter(array_map('trim', explode(',', $_POST['concierge_items'])));
    }
    $services['concierge_excursions_tickets'] = [
        'available' => isset($_POST['concierge_available']),
        'items' => $concierge_items
    ];
    
    // 8.5 Магазины/сувениры / банкомат / обмен валют
    $shops_items = [];
    if (!empty($_POST['shops_items'])) {
        $shops_items = array_filter(array_map('trim', explode(',', $_POST['shops_items'])));
    }
    $services['shops_atm_exchange'] = [
        'available' => isset($_POST['shops_available']),
        'items' => $shops_items
    ];
    
    // 8.6 Фитнес-центр / классы
    $fitness_items = [];
    if (!empty($_POST['fitness_items'])) {
        $fitness_items = array_filter(array_map('trim', explode(',', $_POST['fitness_items'])));
    }
    $services['fitness_and_classes'] = [
        'available' => isset($_POST['fitness_available']),
        'items' => $fitness_items
    ];
    
    // 8.7 СПА/велнесс
    $spa_items = [];
    if (!empty($_POST['spa_items'])) {
        $spa_items = array_filter(array_map('trim', explode(',', $_POST['spa_items'])));
    }
    $services['spa_wellness'] = [
        'items' => $spa_items
    ];
    
    // 8.8 Детям
    $kids_items = [];
    if (!empty($_POST['kids_items'])) {
        $kids_items = array_filter(array_map('trim', explode(',', $_POST['kids_items'])));
    }
    $services['for_kids'] = [
        'items' => $kids_items
    ];
    
    // 8.9 Развлечения
    $entertainment_items = [];
    if (!empty($_POST['entertainment_items'])) {
        $entertainment_items = array_filter(array_map('trim', explode(',', $_POST['entertainment_items'])));
    }
    $services['entertainment'] = [
        'items' => $entertainment_items
    ];
    
    // 8.10 Бизнес-зоны — конференц-залы
    $business_venues = [];
    if (isset($_POST['business_venues']) && is_array($_POST['business_venues'])) {
        foreach ($_POST['business_venues'] as $venue_data) {
            if (!empty($venue_data['name'])) {
                $business_venues[] = [
                    'name' => trim($venue_data['name']),
                    'description' => trim($venue_data['description'] ?? ''),
                    'capacity' => !empty($venue_data['capacity']) ? intval($venue_data['capacity']) : null
                ];
            }
        }
    }
    $services['business_areas'] = [
        'available' => isset($_POST['business_available']),
        'venues' => $business_venues
    ];
    
    // 8.11 Интернет
    $services['internet'] = [
        'available' => isset($_POST['internet_available']),
        'details' => trim($_POST['internet_details'] ?? '')
    ];
    
    // 8.12 Доступная среда (МГН)
    $accessibility_items = [];
    if (!empty($_POST['accessibility_items'])) {
        $accessibility_items = array_filter(array_map('trim', explode(',', $_POST['accessibility_items'])));
    }
    $services['accessibility'] = [
        'available' => isset($_POST['accessibility_available']),
        'details' => $accessibility_items
    ];
    
    // 8.13 Безопасность
    $security_items = [];
    if (!empty($_POST['security_items'])) {
        $security_items = array_filter(array_map('trim', explode(',', $_POST['security_items'])));
    }
    $services['security'] = [
        'items' => $security_items
    ];
    
    // 8.14 Политика курения
    $services['smoking_policy'] = [
        'policy' => trim($_POST['smoking_policy'] ?? '')
    ];
    
    // Сохранение в базу данных
    $stmt = $pdo->prepare("
        UPDATE properties SET services_infrastructure = ?
        WHERE id = ? AND owner_id = ?
    ");
    
    if ($stmt->execute([
        gde_json($services),
        $property['id'], $owner_id
    ])) {
        // Сохраняем информацию о блоке
        // Сохраняем полные данные блока 8 в property_blocks
        $block_data = [
            'completed_at' => date('Y-m-d H:i:s'),
            'services' => $services,
            'fields_filled' => [
                'reception_and_express' => $services['reception_and_express']['reception_247'] || $services['reception_and_express']['express_check_in_out'],
                'storage_and_safes' => $services['storage_and_safes']['luggage_storage'] || $services['storage_and_safes']['safes'],
                'laundry_dry_cleaning' => $services['laundry_dry_cleaning']['laundry'] || $services['laundry_dry_cleaning']['dry_cleaning'],
                'concierge_excursions_tickets' => $services['concierge_excursions_tickets']['available'] || !empty($services['concierge_excursions_tickets']['items']),
                'shops_atm_exchange' => $services['shops_atm_exchange']['available'] || !empty($services['shops_atm_exchange']['items']),
                'fitness_and_classes' => $services['fitness_and_classes']['available'] || !empty($services['fitness_and_classes']['items']),
                'spa_wellness' => !empty($services['spa_wellness']['items']),
                'for_kids' => !empty($services['for_kids']['items']),
                'entertainment' => !empty($services['entertainment']['items']),
                'business_areas' => $services['business_areas']['available'] || !empty($services['business_areas']['venues']),
                'internet' => $services['internet']['available'] || !empty($services['internet']['details']),
                'accessibility' => $services['accessibility']['available'] || !empty($services['accessibility']['details']),
                'security' => !empty($services['security']['items']),
                'smoking_policy' => !empty($services['smoking_policy']['policy'])
            ]
        ];
        
        $stmt = $pdo->prepare("
            INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
            VALUES (?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE 
            block_data = VALUES(block_data), 
            is_completed = VALUES(is_completed)
        ");
        $stmt->execute([$property['id'], 8, gde_json($block_data)]);
        
        // Обновляем данные объекта
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
        $stmt->execute([$property_id, $owner_id]);
        $property = $stmt->fetch();
        
        $success_message = "Блок 8 успешно сохранен!";
        
        // Если это AJAX запрос, возвращаем JSON
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo gde_json(['success' => true, 'message' => $success_message]);
            exit;
        }
    }
}

// Обработка сохранения блока 9
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_9') {
    // Отладочная информация



    // Валидация обязательных полей
    $short_description = trim($_POST['short_description'] ?? '');
    $full_description = trim($_POST['full_description'] ?? '');
    
    if (empty($short_description)) {
        $error_message = 'Краткое описание обязательно для заполнения';
    } elseif (empty($full_description)) {
        $error_message = 'Детальное описание обязательно для заполнения';
    } else {
        // Валидация длины краткого описания
        $short_text_length = mb_strlen(strip_tags($short_description));
        if ($short_text_length < 100) {
            $error_message = 'Краткое описание слишком короткое (минимум 100 символов)';
        } elseif ($short_text_length > 1000) {
            $error_message = 'Краткое описание слишком длинное (максимум 1000 символов)';
        } else {
            // Валидация длины детального описания
            $full_text_length = mb_strlen(strip_tags($full_description));
            if ($full_text_length < 200) {
                $error_message = 'Детальное описание слишком короткое (минимум 200 символов)';
            } elseif ($full_text_length > 5000) {
                $error_message = 'Детальное описание слишком длинное (максимум 5000 символов)';
            } else {
                // Сохраняем данные
                $stmt = $pdo->prepare("UPDATE properties SET 
                    short_description = ?, 
                    full_description = ?,
                    updated_at = NOW()
                    WHERE id = ? AND owner_id = ?");
                
                $stmt->execute([
                    $short_description,
                    $full_description,
                    $property_id,
                    $owner_id
                ]);
                
                // Отмечаем блок как заполненный
                $block_data = gde_json([
                    'short_description' => $short_description,
                    'full_description' => $full_description
                ]);
                $stmt = $pdo->prepare("INSERT INTO property_blocks (property_id, block_number, block_data, is_completed) 
                                     VALUES (?, 9, ?, 1) 
                                     ON DUPLICATE KEY UPDATE block_data = VALUES(block_data), is_completed = 1, updated_at = NOW()");
                $stmt->execute([$property_id, $block_data]);
                
                // Обновляем данные объекта
                $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
                $stmt->execute([$property_id, $owner_id]);
                $property = $stmt->fetch();
                
                $success_message = "Блок 9 успешно сохранен!";
                
                // Если это AJAX запрос, возвращаем JSON
                if (isset($_POST['ajax'])) {
                    header('Content-Type: application/json');
                    echo gde_json(['success' => true, 'message' => $success_message]);
                    exit;
                }
            }
        }
    }
    
    // Если есть ошибка и это AJAX запрос
    if (isset($error_message) && isset($_POST['ajax'])) {

        header('Content-Type: application/json');
        echo gde_json(['success' => false, 'message' => $error_message]);
        exit;
    }
}

// Обработчик для блока 10 (Правила проживания)
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_block_10') {
    // Получаем данные (все поля необязательные)
    $checkin_checkout = trim($_POST['checkin_checkout'] ?? '');
    
    // Обработка условий отмены
    $cancellation_data = [];
    if (isset($_POST['cancellation']) && is_array($_POST['cancellation'])) {
        foreach ($_POST['cancellation'] as $index => $item) {
            if (!empty($item['condition'])) {
                $cancellation_data[] = [
                    'condition' => trim($item['condition']),
                    'order' => intval($item['order'] ?? ($index + 1))
                ];
            }
        }
    }
    
    // Сортируем по порядку
    usort($cancellation_data, function($a, $b) {
        return $a['order'] - $b['order'];
    });
    
    // Сохраняем данные
    $stmt = $pdo->prepare("UPDATE properties SET 
        checkin_checkout = ?,
        early_late_policy = ?,
        children_extra_beds = ?,
        pets_policy = ?,
        guest_documents = ?,
        cancellation_prepayment = ?,
        deposits_fees = ?,
        updated_at = NOW()
        WHERE id = ? AND owner_id = ?");
    
    $stmt->execute([
        $checkin_checkout,
        trim($_POST['early_late_policy'] ?? ''),
        trim($_POST['children_extra_beds'] ?? ''),
        trim($_POST['pets_policy'] ?? ''),
        trim($_POST['guest_documents'] ?? ''),
        gde_json($cancellation_data, JSON_UNESCAPED_UNICODE),
        trim($_POST['deposits_fees'] ?? ''),
        $property_id,
        $owner_id
    ]);
    
    // Отмечаем блок как заполненный
    $block_data = gde_json([
        'checkin_checkout' => $checkin_checkout,
        'early_late_policy' => trim($_POST['early_late_policy'] ?? ''),
        'children_extra_beds' => trim($_POST['children_extra_beds'] ?? ''),
        'pets_policy' => trim($_POST['pets_policy'] ?? ''),
        'guest_documents' => trim($_POST['guest_documents'] ?? ''),
        'cancellation_prepayment' => $cancellation_data,
        'deposits_fees' => trim($_POST['deposits_fees'] ?? '')
    ], JSON_UNESCAPED_UNICODE);
    
    $stmt = $pdo->prepare("INSERT INTO property_blocks (property_id, block_number, is_completed, block_data) 
                         VALUES (?, 10, 1, ?) 
                         ON DUPLICATE KEY UPDATE is_completed = 1, block_data = ?, updated_at = NOW()");
    $stmt->execute([$property_id, $block_data, $block_data]);
    
    // Обновляем данные объекта
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND owner_id = ?");
    $stmt->execute([$property_id, $owner_id]);
    $property = $stmt->fetch();
    
    $success_message = "Блок 10 успешно сохранен!";
    
    // Если это AJAX запрос, возвращаем JSON
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo gde_json(['success' => true, 'message' => $success_message]);
        exit;
    }
}

// Получаем информацию о заполненных блоках
$stmt = $pdo->prepare("SELECT block_number FROM property_blocks WHERE property_id = ? AND is_completed = 1");
$stmt->execute([$property['id']]);
$completed_blocks = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Загружаем данные блока 10 из property_blocks
$block_10_data = [];
$stmt = $pdo->prepare("SELECT block_data FROM property_blocks WHERE property_id = ? AND block_number = 10");
$stmt->execute([$property['id']]);
$block_10_row = $stmt->fetch();
if ($block_10_row && $block_10_row['block_data']) {
    $block_10_data = json_decode($block_10_row['block_data'], true) ?: [];
}

$property['block_10_data']=$block_10_data;
$page_title = 'Редактирование: ' . $property['name'] . ' - ГдеОстаться.ру';
?>

<?php require __DIR__.'/../includes/header.php'; ?><link rel="stylesheet" href="/css/property-edit.css?v=20261108-4"><link rel="stylesheet" href="/css/property-edit-ui.css?v=20261108-4">
    <main>
        <div class="property-edit-container">
            <div class="page-header">
                <a href="<?php echo BASE_URL; ?>/owners.php" class="back-link">← Назад к списку объектов</a>
                <h1>Редактирование: <?php echo htmlspecialchars($property['name']); ?></h1>
                <p class="property-address"><?php echo htmlspecialchars($property['address']); ?></p>
            </div>
            
            <!-- Блочная система редактирования -->
            <div class="property-blocks-form">
                <?php
                // Рассчитываем общий прогресс
                $total_percentage = 0;
                $blocks_with_required_missing = 0;
                for ($i = 1; $i <= 10; $i++) {
                    $completion = calculateBlockCompletion($property, $i);
                    $total_percentage += $completion['percentage'];
                    if ($completion['has_required_missing']) {
                        $blocks_with_required_missing++;
                    }
                }
                $average_percentage = round($total_percentage / 10);
                ?>
                <div class="completion-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $average_percentage; ?>%"></div>
                    </div>
                    <div class="progress-text">
                        Общий прогресс: <?php echo $average_percentage; ?>%
                        <?php if ($blocks_with_required_missing > 0): ?>
                            <span style="color: var(--danger-color); font-weight: 500;">
                                (<?php echo $blocks_with_required_missing; ?> блоков с незаполненными обязательными полями)
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (isset($success_message) && !isset($_POST['ajax'])): ?>
                    <div class="success-message"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <!-- Блок 1: Идентификация и классификация -->
                <div class="property-block" id="block-1">
                    <div class="block-header" data-gde-onclick="toggleBlock(1)">
                        <h4>
                            <span class="block-number">1</span>
                            Идентификация и классификация
                            <?php echo renderBlockStatus($property, 1); ?>
                        </h4>
                        <button type="button" class="block-toggle">−</button>
                    </div>
                    
                    <div class="block-content">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_1">
                            
                            <!-- 1.1 Основная информация -->
                            <div class="form-section">
                                <h5>1.1 Основная информация</h5>
                                <div class="form-row">
                                    <div class="form-group required">
                                        <label for="name">Название объекта</label>
                                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($property['name']); ?>" required>
                                        <small class="field-hint">Обязательное поле</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="name_en">Название на английском</label>
                                        <input type="text" id="name_en" name="name_en" value="<?php echo htmlspecialchars($property['name_en'] ?? ''); ?>">
                                        <small class="field-hint">Необязательное поле</small>
                                    </div>
                                </div>
                            </div>
                        
                            <!-- 1.2 Классификация -->
                            <div class="form-section">
                                <h5>1.2 Классификация</h5>
                                <div class="form-row">
                                    <div class="form-group required">
                                        <label for="type">Тип объекта</label>
                                        <select id="type" name="type" required>
                                            <option value="">Выберите тип</option>
                                            <option value="hotel" <?php echo $property['type'] == 'hotel' ? 'selected' : ''; ?>>Гостиница</option>
                                            <option value="business-hotel" <?php echo $property['type'] == 'business-hotel' ? 'selected' : ''; ?>>Бизнес-отель</option>
                                            <option value="resort-hotel" <?php echo $property['type'] == 'resort-hotel' ? 'selected' : ''; ?>>Курортный отель</option>
                                            <option value="boutique-hotel" <?php echo $property['type'] == 'boutique-hotel' ? 'selected' : ''; ?>>Бутик-отель</option>
                                            <option value="apart-hotel" <?php echo $property['type'] == 'apart-hotel' ? 'selected' : ''; ?>>Апарт-отель</option>
                                            <option value="apartment" <?php echo $property['type'] == 'apartment' ? 'selected' : ''; ?>>Апартаменты</option>
                                            <option value="bed-and-breakfast" <?php echo $property['type'] == 'bed-and-breakfast' ? 'selected' : ''; ?>>Ночлег и завтрак</option>
                                            <option value="ski-hotel" <?php echo $property['type'] == 'ski-hotel' ? 'selected' : ''; ?>>Горнолыжный отель</option>
                                            <option value="hostel" <?php echo $property['type'] == 'hostel' ? 'selected' : ''; ?>>Хостел</option>
                                            <option value="mini-hotel" <?php echo $property['type'] == 'mini-hotel' ? 'selected' : ''; ?>>Мини-гостиница</option>
                                            <option value="spa-hotel" <?php echo $property['type'] == 'spa-hotel' ? 'selected' : ''; ?>>Спа-отель</option>
                                            <option value="pension" <?php echo $property['type'] == 'pension' ? 'selected' : ''; ?>>Пансионат</option>
                                            <option value="sanatorium" <?php echo $property['type'] == 'sanatorium' ? 'selected' : ''; ?>>Санаторий</option>
                                            <option value="motel" <?php echo $property['type'] == 'motel' ? 'selected' : ''; ?>>Мотель</option>
                                            <option value="guesthouse" <?php echo $property['type'] == 'guesthouse' ? 'selected' : ''; ?>>Гестхаус</option>
                                            <option value="lodge" <?php echo $property['type'] == 'lodge' ? 'selected' : ''; ?>>Лодж</option>
                                            <option value="eco-hotel" <?php echo $property['type'] == 'eco-hotel' ? 'selected' : ''; ?>>Эко-отель</option>
                                            <option value="camping" <?php echo $property['type'] == 'camping' ? 'selected' : ''; ?>>Кемпинг</option>
                                        </select>
                                        <small class="field-hint">Обязательное поле</small>
                                    </div>
                                    
                                    <div class="form-group required">
                                        <label for="official_stars">Официальная звёздность</label>
                                        <select id="official_stars" name="official_stars" required>
                                            <option value="0" <?php echo $property['official_stars'] == 0 ? 'selected' : ''; ?>>Категория не указана</option>
                                            <option value="1" <?php echo $property['official_stars'] == 1 ? 'selected' : ''; ?>>1 звезда</option>
                                            <option value="2" <?php echo $property['official_stars'] == 2 ? 'selected' : ''; ?>>2 звезды</option>
                                            <option value="3" <?php echo $property['official_stars'] == 3 ? 'selected' : ''; ?>>3 звезды</option>
                                            <option value="4" <?php echo $property['official_stars'] == 4 ? 'selected' : ''; ?>>4 звезды</option>
                                            <option value="5" <?php echo $property['official_stars'] == 5 ? 'selected' : ''; ?>>5 звёзд</option>
                                        </select>
                                        <small class="field-hint">Обязательное поле</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="registry_number">Реестровый номер классификации</label>
                                    <input type="text" id="registry_number" name="registry_number" value="<?php echo htmlspecialchars($property['registry_number'] ?? ''); ?>">
                                    <small class="field-hint">Необязательное поле</small>
                                </div>
                                
                                <div class="form-group">
                                    <label for="opening_year">Год открытия</label>
                                    <input type="number" id="opening_year" name="opening_year" min="1800" max="<?php echo date('Y'); ?>" value="<?php echo gde_e($property['opening_year'] ?? ''); ?>">
                                    <small class="field-hint">Необязательное поле</small>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="floors_count">Количество этажей</label>
                                    <input type="number" id="floors_count" name="floors_count" min="1" value="<?php echo gde_e($property['floors_count'] ?? ''); ?>">
                                    <small class="field-hint">Необязательное поле</small>
                                </div>
                                
                                <div class="form-group required">
                                    <label for="rooms_total">Количество номеров в отеле</label>
                                    <input type="number" id="rooms_total" name="rooms_total" min="1" value="<?php echo $property['rooms_total'] ?? 1; ?>" required>
                                    <small class="field-hint">Обязательное поле</small>
                                </div>
                            </div>
                            
                            <!-- 1.3 Языки персонала -->
                            <div class="form-section">
                                <h5>1.3 Языки обслуживания персонала</h5>
                                <div class="form-group">
                                    <label>Языки персонала</label>
                                    <div class="checkbox-wrapper">
                                        <?php 
                                        $languages = ['Русский', 'Английский', 'Немецкий', 'Французский', 'Испанский', 'Итальянский', 'Китайский', 'Японский'];
                                        $selected_languages = json_decode($property['staff_languages'] ?? '[]', true) ?: [];
                                        foreach ($languages as $lang): 
                                        ?>
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="staff_languages[]" value="<?php echo $lang; ?>" <?php echo in_array($lang, $selected_languages) ? 'checked' : ''; ?>>
                                                <span><?php echo $lang; ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <small class="field-hint">Необязательное поле - выберите языки персонала</small>
                                </div>
                            </div>
                            
                            <!-- 1.4 Ресепшен -->
                            <div class="form-section">
                                <h5>1.4 Ресепшен</h5>
                                <div class="form-group required">
                                    <label>Наличие ресепшен</label>
                                    <div class="radio-wrapper">
                                        <label class="radio-item">
                                            <input type="radio" id="has_reception_yes" name="has_reception" value="1" <?php echo $property['has_reception'] ? 'checked' : ''; ?> data-gde-onchange="toggleReceptionFields()" required>
                                            <span>Есть ресепшен</span>
                                        </label>
                                        <label class="radio-item">
                                            <input type="radio" id="has_reception_no" name="has_reception" value="0" <?php $registrySource=json_decode($property['source_notes']??'[]',true)?:[]; echo !$property['has_reception'] && empty($registrySource['registry_id']) ? 'checked' : ''; ?> data-gde-onchange="toggleReceptionFields()" required>
                                            <span>Нет ресепшен</span>
                                        </label>
                                    </div>
                                    <small class="field-hint">Обязательное поле - выберите один вариант</small>
                                </div>
                                <div id="reception_fields" style="<?php echo $property['has_reception'] ? '' : 'display: none;'; ?>">
                                    <div class="form-group required">
                                        <label for="reception_hours">Часы работы ресепшен</label>
                                        <input type="text" id="reception_hours" name="reception_hours" placeholder="09:00–21:00" value="<?php echo htmlspecialchars($property['reception_hours'] ?? ''); ?>" pattern="^([0-1]?[0-9]|2[0-3]):[0-5][0-9]–([0-1]?[0-9]|2[0-3]):[0-5][0-9]$">
                                        <small class="field-hint">Обязательное поле - формат: ЧЧ:ММ–ЧЧ:ММ (например, 09:00–21:00)</small>
                                    </div>
                                </div>
                                
                                <div id="self_checkin_fields" style="<?php echo !$property['has_reception'] ? '' : 'display: none;'; ?>">
                                    <div class="form-group">
                                        <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" id="self_checkin_enabled" name="self_checkin_enabled" value="1" <?php echo $property['self_checkin_enabled'] ? 'checked' : ''; ?>>
                                                <span>Самостоятельный заезд доступен</span>
                                            </label>
                                        </div>
                                        <small class="field-hint">Необязательное поле - отметьте если доступен самостоятельный заезд</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="self_checkin_instructions">Инструкции для самостоятельного заезда</label>
                                        <textarea id="self_checkin_instructions" name="self_checkin_instructions" rows="3" placeholder="Опишите процедуру самостоятельного заселения..."><?php echo htmlspecialchars($property['self_checkin_instructions'] ?? ''); ?></textarea>
                                        <small class="field-hint">Необязательное поле - опишите процедуру самостоятельного заселения</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Временный контейнер для галереи -->
                            <div id="temp-gallery-display" style="margin: 20px 0; padding: 15px; background: #e8f4fd; border-radius: 8px; border-left: 4px solid #007bff;">
                                <h4 style="margin: 0 0 10px 0; color: #007bff;">🖼️ Загруженные изображения (Блок 9)</h4>
                                <div id="gallery-content">Загрузка...</div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(1); saveImageOrder();">Сохранить блок 1</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(2)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 2: Контакты и каналы связи -->
                <div class="property-block" id="block-2">
                    <div class="block-header" data-gde-onclick="toggleBlock(2)">
                        <h4>
                            <span class="block-number">2</span>
                            Контакты и каналы связи
                            <?php echo renderBlockStatus($property, 2); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_2">
                            
                            <!-- Телефоны -->
                            <div class="form-section">
                                <h5>2.1 Телефоны</h5>
                                <small class="field-hint">Обязательное поле - добавьте хотя бы один телефон</small>
                                
                                <div id="phones-container">
                                    <?php 
                                    $phones = json_decode($property['phones'] ?? '[]', true) ?: [['label' => '', 'numberE164' => '', 'ext' => '', 'isPrimary' => false, 'hours' => '']];
                                    foreach ($phones as $index => $phone): 
                                    ?>
                                        <div class="dynamic-item phone-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="drag-handle">⋮⋮</span>
                                                <span class="item-title">Телефон <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removePhoneItem(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Подпись</label>
                                                        <input type="text" name="phones[<?php echo $index; ?>][label]" placeholder="Ресепшен, Бронирование..." value="<?php echo htmlspecialchars($phone['label']); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                    
                                                    <div class="form-group required">
                                                        <label>Номер телефона</label>
                                                        <input type="tel" name="phones[<?php echo $index; ?>][numberE164]" placeholder="+7 (999) 123-45-67" value="<?php echo htmlspecialchars($phone['numberE164']); ?>" required>
                                                        <small class="field-hint">Обязательное поле - формат: +7XXXXXXXXXX</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Добавочный номер</label>
                                                        <input type="text" name="phones[<?php echo $index; ?>][ext]" placeholder="123" value="<?php echo htmlspecialchars($phone['ext']); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Часы приёма звонков</label>
                                                        <input type="text" name="phones[<?php echo $index; ?>][hours]" placeholder="09:00–21:00 МСК" value="<?php echo htmlspecialchars($phone['hours']); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <div class="checkbox-wrapper">
                                                            <label class="checkbox-item">
                                                                <input type="radio" name="primary_phone" value="<?php echo $index; ?>" <?php echo $phone['isPrimary'] ? 'checked' : ''; ?>>
                                                                <span>Главный номер</span>
                                                            </label>
                                                        </div>
                                                        <small class="field-hint">Необязательное поле - отметьте основной номер</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addPhoneItem()">+ Добавить телефон</button>
                            </div>
                            
                            <!-- Электронная почта -->
                            <div class="form-section">
                                <h5>2.2 Электронная почта</h5>
                                <small class="field-hint">Обязательное поле - добавьте хотя бы один email</small>
                                
                                <div id="emails-container">
                                    <?php 
                                    $emails = json_decode($property['emails'] ?? '[]', true) ?: [['label' => '', 'address' => '', 'public' => true, 'isPrimary' => false]];
                                    foreach ($emails as $index => $email): 
                                    ?>
                                        <div class="dynamic-item email-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="item-title">Электронная почта <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removeEmailItem(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Подпись</label>
                                                        <input type="text" name="emails[<?php echo $index; ?>][label]" placeholder="Бронирования, Общий..." value="<?php echo htmlspecialchars($email['label']); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                    
                                                    <div class="form-group required">
                                                        <label>Электронная почта адрес</label>
                                                        <input type="email" name="emails[<?php echo $index; ?>][address]" placeholder="info@hotel.ru" value="<?php echo htmlspecialchars($email['address']); ?>" required>
                                                        <small class="field-hint">Обязательное поле</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <div class="checkbox-wrapper">
                                                            <label class="checkbox-item">
                                                                <input type="checkbox" name="emails[<?php echo $index; ?>][public]" value="1" <?php echo $email['public'] ? 'checked' : ''; ?>>
                                                                <span>Показывать публично</span>
                                                            </label>
                                                        </div>
                                                        <small class="field-hint">Рекомендуется включить</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <div class="checkbox-wrapper">
                                                            <label class="checkbox-item">
                                                                <input type="radio" name="primary_email" value="<?php echo $index; ?>" <?php echo $email['isPrimary'] ? 'checked' : ''; ?>>
                                                                <span>Главный email</span>
                                                            </label>
                                                        </div>
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addEmailItem()">+ Добавить почту</button>
                            </div>
                            
                            <!-- Официальный сайт -->
                            <div class="form-section">
                                <h5>2.3 Официальный сайт</h5>
                                <div class="form-group">
                                    <label for="website">URL сайта</label>
                                    <input type="url" id="website" name="website" placeholder="https://hotel.ru" value="<?php echo htmlspecialchars($property['website'] ?? ''); ?>">
                                    <small class="field-hint">Необязательное поле - укажите адрес официального сайта</small>
                                </div>
                            </div>
                            
                            <!-- Мессенджеры -->
                            <div class="form-section">
                                <h5>2.4 Мессенджеры</h5>
                                <small class="field-hint">Необязательное поле - добавьте контакты в мессенджерах</small>
                                
                                <div id="messengers-container">
                                    <?php 
                                    $messengers = json_decode($property['messengers'] ?? '[]', true) ?: [];
                                    if (empty($messengers)) {
                                        $messengers = [['type' => 'whatsapp', 'handleOrUrl' => '', 'label' => '']];
                                    }
                                    foreach ($messengers as $index => $messenger): 
                                    ?>
                                        <div class="dynamic-item messenger-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="item-title">Мессенджер <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removeMessengerItem(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Тип мессенджера</label>
                                                        <select name="messengers[<?php echo $index; ?>][type]">
                                                            <option value="whatsapp" <?php echo $messenger['type'] === 'whatsapp' ? 'selected' : ''; ?>>WhatsApp</option>
                                                            <option value="telegram" <?php echo $messenger['type'] === 'telegram' ? 'selected' : ''; ?>>Telegram</option>
                                                        </select>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Контакт</label>
                                                        <input type="text" name="messengers[<?php echo $index; ?>][handleOrUrl]" placeholder="+7999123456 или @username" value="<?php echo htmlspecialchars($messenger['handleOrUrl']); ?>">
                                                        <small class="field-hint">Номер телефона для WA или @username для Telegram</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Подпись</label>
                                                    <input type="text" name="messengers[<?php echo $index; ?>][label]" placeholder="Бронирования (WA)" value="<?php echo htmlspecialchars($messenger['label']); ?>">
                                                    <small class="field-hint">Необязательное поле</small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addMessengerItem()">+ Добавить мессенджер</button>
                            </div>
                            
                            <!-- Соцсети -->
                            <div class="form-section">
                                <h5>2.5 Социальные сети</h5>
                                <small class="field-hint">Необязательное поле - добавьте ссылки на группы в соцсетях</small>
                                
                                <div id="socials-container">
                                    <?php 
                                    $socials = json_decode($property['socials'] ?? '[]', true) ?: [];
                                    if (empty($socials)) {
                                        $socials = [['type' => 'vk', 'url' => '', 'label' => '']];
                                    }
                                    foreach ($socials as $index => $social): 
                                    ?>
                                        <div class="dynamic-item social-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="item-title">Соцсеть <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removeSocialItem(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Социальная сеть</label>
                                                        <select name="socials[<?php echo $index; ?>][type]">
                                                            <option value="vk" <?php echo $social['type'] === 'vk' ? 'selected' : ''; ?>>ВКонтакте</option>
                                                            <option value="ok" <?php echo $social['type'] === 'ok' ? 'selected' : ''; ?>>Одноклассники</option>
                                                        </select>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Ссылка</label>
                                                        <input type="url" name="socials[<?php echo $index; ?>][url]" placeholder="https://vk.com/hotel" value="<?php echo htmlspecialchars($social['url']); ?>">
                                                        <small class="field-hint">Полная ссылка на группу или страницу</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Подпись</label>
                                                    <input type="text" name="socials[<?php echo $index; ?>][label]" placeholder="Официальная группа" value="<?php echo htmlspecialchars($social['label']); ?>">
                                                    <small class="field-hint">Необязательное поле</small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addSocialItem()">+ Добавить ссылку</button>
                            </div>
                            
                            <div class="block-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(2)">Сохранить блок 2</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(3)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 3: Адрес, карта и окружение -->
                <div class="property-block" id="block-3">
                    <div class="block-header" data-gde-onclick="toggleBlock(3)">
                        <h4>
                            <span class="block-number">3</span>
                            Адрес, карта и окружение
                            <?php echo renderBlockStatus($property, 3); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_3">
                            
                            <!-- Полный адрес -->
                            <div class="form-section">
                                <h5>3.1 Полный адрес</h5>
                                <small class="field-hint">Обязательное поле - укажите точный адрес объекта</small>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Страна</label>
                                        <input type="text" value="Россия" readonly class="readonly-field">
                                        <small class="field-hint">Фиксированное значение</small>
                                    </div>
                                    
                                    <div class="form-group required">
                                        <label for="address_region">Регион/область</label>
                                        <input type="text" id="address_region" name="address_region" placeholder="Московская область" value="<?php echo htmlspecialchars($property['address_region'] ?? ''); ?>" required>
                                        <small class="field-hint">Обязательное поле</small>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group required">
                                        <label for="address_city">Город/населенный пункт</label>
                                        <input type="text" id="address_city" name="address_city" placeholder="Москва" value="<?php echo htmlspecialchars($property['address_city'] ?? ''); ?>" required>
                                        <small class="field-hint">Обязательное поле</small>
                                    </div>
                                    
                                    <div class="form-group required">
                                        <label for="address_street">Улица</label>
                                        <input type="text" id="address_street" name="address_street" placeholder="ул. Тверская" value="<?php echo htmlspecialchars($property['address_street'] ?? ''); ?>" required>
                                        <small class="field-hint">Обязательное поле</small>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group required">
                                        <label for="address_house">Дом/корпус</label>
                                        <input type="text" id="address_house" name="address_house" placeholder="д. 15, корп. 2" value="<?php echo htmlspecialchars($property['address_house'] ?? ''); ?>" required>
                                        <small class="field-hint">Обязательное поле</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="address_postal_code">Почтовый индекс</label>
                                        <input type="text" id="address_postal_code" name="address_postal_code" placeholder="123456" value="<?php echo htmlspecialchars($property['address_postal_code'] ?? ''); ?>" pattern="[0-9]{6}">
                                        <small class="field-hint">Необязательное поле - 6 цифр</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Расстояние до центра города -->
                            <div class="form-section">
                                <h5>3.2 Расстояние до центра города</h5>
                                <div class="form-group">
                                    <label for="distance_to_center">Расстояние (км)</label>
                                    <input type="number" id="distance_to_center" name="distance_to_center" step="0.1" min="0" placeholder="7.5" value="<?php echo gde_e($property['distance_to_center'] ?? ''); ?>">
                                    <small class="field-hint">Необязательное поле - укажите расстояние в километрах</small>
                                </div>
                            </div>
                            
                            <!-- Ключевые объекты -->
                            <div class="form-section">
                                <h5>3.3 Ключевые объекты (аэропорты, ж/д, арены и т.п.)</h5>
                                <small class="field-hint">Необязательное поле - добавьте важные объекты поблизости</small>
                                
                                <div id="poi-container">
                                    <?php 
                                    $poi_list = json_decode($property['poi_list'] ?? '[]', true) ?: [];
                                    if (empty($poi_list)) {
                                        $poi_list = [['type' => '', 'name' => '', 'distance_km' => '', 'travel_time_min' => '', 'transport_method' => '', 'order' => 1]];
                                    }
                                    foreach ($poi_list as $index => $poi): 
                                    ?>
                                        <div class="dynamic-item poi-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="drag-handle">⋮⋮</span>
                                                <span class="item-title">Объект <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removePoiItem(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Тип</label>
                                                        <select name="poi[<?php echo $index; ?>][type]">
                                                            <option value="">Выберите тип</option>
                                                            <option value="аэропорт" <?php echo $poi['type'] === 'аэропорт' ? 'selected' : ''; ?>>Аэропорт</option>
                                                            <option value="ж/д вокзал" <?php echo $poi['type'] === 'ж/д вокзал' ? 'selected' : ''; ?>>Ж/д вокзал</option>
                                                            <option value="автовокзал" <?php echo $poi['type'] === 'автовокзал' ? 'selected' : ''; ?>>Автовокзал</option>
                                                            <option value="арена" <?php echo $poi['type'] === 'арена' ? 'selected' : ''; ?>>Арена/стадион</option>
                                                            <option value="бизнес-центр" <?php echo $poi['type'] === 'бизнес-центр' ? 'selected' : ''; ?>>Бизнес-центр</option>
                                                            <option value="торговый центр" <?php echo $poi['type'] === 'торговый центр' ? 'selected' : ''; ?>>Торговый центр</option>
                                                            <option value="достопримечательность" <?php echo $poi['type'] === 'достопримечательность' ? 'selected' : ''; ?>>Достопримечательность</option>
                                                        </select>
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                    
                                                    <div class="form-group required">
                                                        <label>Название</label>
                                                        <input type="text" name="poi[<?php echo $index; ?>][name]" placeholder="Аэропорт Шереметьево" value="<?php echo htmlspecialchars($poi['name']); ?>" required>
                                                        <small class="field-hint">Обязательное поле</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Расстояние (км)</label>
                                                        <input type="number" name="poi[<?php echo $index; ?>][distance_km]" step="0.1" min="0" placeholder="15.5" value="<?php echo gde_e($poi['distance_km'] ?? ''); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Время в пути (мин)</label>
                                                        <input type="number" name="poi[<?php echo $index; ?>][travel_time_min]" min="0" placeholder="45" value="<?php echo gde_e($poi['travel_time_min'] ?? ''); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Способ перемещения</label>
                                                        <select name="poi[<?php echo $index; ?>][transport_method]">
                                                            <option value="">Не указано</option>
                                                            <option value="пешком" <?php echo $poi['transport_method'] === 'пешком' ? 'selected' : ''; ?>>Пешком</option>
                                                            <option value="на авто" <?php echo $poi['transport_method'] === 'на авто' ? 'selected' : ''; ?>>На авто</option>
                                                            <option value="общ. транспорт" <?php echo $poi['transport_method'] === 'общ. транспорт' ? 'selected' : ''; ?>>Общ. транспорт</option>
                                                            <option value="такси" <?php echo $poi['transport_method'] === 'такси' ? 'selected' : ''; ?>>Такси</option>
                                                        </select>
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Порядок</label>
                                                        <input type="number" name="poi[<?php echo $index; ?>][order]" min="1" value="<?php echo gde_e($poi['order'] ?? $index + 1); ?>">
                                                        <small class="field-hint">Порядок отображения</small>
                                                    </div>
                                                </div>
                                                

                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addPoiItem()">+ Добавить объект</button>
                            </div>
                            
                            <!-- Что рядом (окружение) -->
                            <div class="form-section">
                                <h5>3.4 Что рядом (окружение)</h5>
                                <small class="field-hint">Необязательное поле - добавьте значимые места поблизости</small>
                                
                                <div id="nearby-container">
                                    <?php 
                                    $nearby_list = json_decode($property['nearby_list'] ?? '[]', true) ?: [];
                                    if (empty($nearby_list)) {
                                        $nearby_list = [['category' => '', 'name' => '', 'distance' => '', 'direction' => '', 'order' => 1]];
                                    }
                                    foreach ($nearby_list as $index => $nearby): 
                                    ?>
                                        <div class="dynamic-item nearby-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="drag-handle">⋮⋮</span>
                                                <span class="item-title">Рядом <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removeNearbyItem(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Категория</label>
                                                        <input type="text" name="nearby[<?php echo $index; ?>][category]" placeholder="кафе, аптека, парковка..." value="<?php echo htmlspecialchars($nearby['category']); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                    
                                                    <div class="form-group required">
                                                        <label>Название</label>
                                                        <input type="text" name="nearby[<?php echo $index; ?>][name]" placeholder="Кафе 'У дома'" value="<?php echo htmlspecialchars($nearby['name']); ?>" required>
                                                        <small class="field-hint">Обязательное поле</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Расстояние</label>
                                                        <input type="text" name="nearby[<?php echo $index; ?>][distance]" placeholder="250 м, 0.7 км" value="<?php echo htmlspecialchars($nearby['distance']); ?>">
                                                        <small class="field-hint">Свободный формат</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Направление</label>
                                                        <input type="text" name="nearby[<?php echo $index; ?>][direction]" placeholder="с-з, к центру" value="<?php echo htmlspecialchars($nearby['direction']); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Порядок</label>
                                                        <input type="number" name="nearby[<?php echo $index; ?>][order]" min="1" value="<?php echo gde_e($nearby['order'] ?? $index + 1); ?>">
                                                        <small class="field-hint">Порядок отображения</small>
                                                    </div>
                                                    

                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addNearbyItem()">+ Добавить объект рядом</button>
                            </div>
                            
                            <!-- Карта -->
                            <div class="form-section">
                                <h5>3.5 Карта</h5>
                                <div class="form-group">
                                    <div class="alert alert-info">
                                        📍 Координаты автоматически определяются при сохранении блока
                                    </div>
                                    <small class="field-hint">После сохранения адреса координаты будут обновлены автоматически</small>
                                </div>
                                <div class="map-container">
                                    <div id="property-map"></div>
                                </div>
                                <div id="coordinates-info" style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 4px; display: none;">
                                    <strong>Координаты:</strong>
                                    <span id="coordinates-display"></span>
                                </div>
                                <small class="field-hint">Карта автоматически отобразится по указанному адресу</small>
                            </div>
                            
                            <div class="block-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(3)">Сохранить блок 3</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(4)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 4: Парковка и транспорт -->
                <div class="property-block" id="block-4">
                    <div class="block-header" data-gde-onclick="toggleBlock(4)">
                        <h4>
                            <span class="block-number">4</span>
                            Парковка и транспорт
                            <?php echo renderBlockStatus($property, 4); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_4">
                            
                            <!-- Парковка -->
                            <div class="form-section">
                                <h5>4.1 Парковка</h5>
                                <small class="field-hint">Необязательное поле - заполните если есть парковка</small>
                                
                                <?php 
                                $parking = json_decode($property['parking_data'] ?? '{}', true) ?: [];
                                ?>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="parking_type">Тип парковки</label>
                                        <input type="text" id="parking_type" name="parking_type" placeholder="подземная, открытая, охраняемая..." value="<?php echo htmlspecialchars($parking['type'] ?? ''); ?>">
                                        <small class="field-hint">Необязательное поле - свободный текст</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="parking_spaces">Количество мест</label>
                                        <input type="number" id="parking_spaces" name="parking_spaces" min="0" placeholder="50" value="<?php echo gde_e($parking['spaces'] ?? ''); ?>">
                                        <small class="field-hint">Необязательное поле - целое число ≥ 0</small>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="parking_disabled_spaces">Места для МГН</label>
                                        <input type="number" id="parking_disabled_spaces" name="parking_disabled_spaces" min="0" placeholder="2" value="<?php echo gde_e($parking['disabled_spaces'] ?? ''); ?>">
                                        <small class="field-hint">Необязательное поле - места для маломобильных граждан</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="parking_clearance">Высотный клиренс (м)</label>
                                        <input type="number" id="parking_clearance" name="parking_clearance" step="0.01" min="0" placeholder="2.10" value="<?php echo gde_e($parking['clearance'] ?? ''); ?>">
                                        <small class="field-hint">Необязательное поле - высота в метрах</small>
                                    </div>
                                </div>
                                
                                <!-- Переключатели -->
                                <div class="form-row">
                                    <div class="form-group">
                                        <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" id="parking_security" name="parking_security" value="1" <?php echo ($parking['security'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Охрана</span>
                                            </label>
                                        </div>
                                        <small class="field-hint">Есть охрана парковки</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" id="parking_cctv" name="parking_cctv" value="1" <?php echo ($parking['cctv'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Видеонаблюдение (CCTV)</span>
                                            </label>
                                        </div>
                                        <small class="field-hint">Есть камеры видеонаблюдения</small>
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" id="parking_free" name="parking_free" value="1" <?php echo ($parking['free'] ?? false) ? 'checked' : ''; ?> data-gde-onchange="toggleParkingPricing()">
                                                <span>Бесплатная парковка</span>
                                            </label>
                                        </div>
                                        <small class="field-hint">Парковка предоставляется бесплатно</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" id="parking_reservation_required" name="parking_reservation_required" value="1" <?php echo ($parking['reservation_required'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Требуется бронирование</span>
                                            </label>
                                        </div>
                                        <small class="field-hint">Необходимо заранее бронировать место</small>
                                    </div>
                                </div>
                                
                                <!-- Поля цен (показываются только если парковка не бесплатная) -->
                                <div id="parking-pricing" style="<?php echo ($parking['free'] ?? false) ? 'display: none;' : ''; ?>">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="parking_hourly_price">Цена в час (₽)</label>
                                            <input type="number" id="parking_hourly_price" name="parking_hourly_price" step="0.01" min="0" placeholder="100.00" value="<?php echo gde_e($parking['hourly_price'] ?? ''); ?>">
                                            <small class="field-hint">Необязательное поле - стоимость за час</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="parking_daily_price">Цена в сутки (₽)</label>
                                            <input type="number" id="parking_daily_price" name="parking_daily_price" step="0.01" min="0" placeholder="500.00" value="<?php echo gde_e($parking['daily_price'] ?? ''); ?>">
                                            <small class="field-hint">Необязательное поле - стоимость за сутки</small>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="parking_payment_terms">Условия оплаты/примечание</label>
                                        <textarea id="parking_payment_terms" name="parking_payment_terms" rows="2" placeholder="первые 30 минут бесплатно, оплата на ресепшен..."><?php echo htmlspecialchars($parking['payment_terms'] ?? ''); ?></textarea>
                                        <small class="field-hint">Необязательное поле - дополнительная информация об оплате</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="block-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(4)">Сохранить блок 4</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(5)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 5: Цены, наличие и оплата -->
                <div class="property-block" id="block-5">
                    <div class="block-header" data-gde-onclick="toggleBlock(5)">
                        <h4>
                            <span class="block-number">5</span>
                            Цены, наличие и оплата
                            <?php echo renderBlockStatus($property, 5); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_5">
                            
                            <!-- Цена "от" за ночь -->
                            <div class="form-section">
                                <h5>5.1 Цена «от» за ночь</h5>
                                <div class="form-group required">
                                    <label for="price_from_rub">Цена в рублях</label>
                                    <input type="number" id="price_from_rub" name="price_from_rub" step="0.01" min="0" placeholder="например, 3800" value="<?php echo gde_e($property['price_from_rub'] ?? ''); ?>" required>
                                    <small class="field-hint">Обязательное поле - минимальная цена за ночь</small>
                                </div>
                            </div>
                            
                            <!-- Туристический сбор -->
                            <div class="form-section">
                                <h5>5.2 Туристический сбор</h5>
                                <?php 
                                $tourist_tax = json_decode($property['tourist_tax'] ?? '{}', true) ?: [];
                                ?>
                                
                                <div class="form-group">
                                    <div class="checkbox-wrapper">
                                        <label class="checkbox-item">
                                            <input type="checkbox" id="has_tourist_tax" name="has_tourist_tax" value="1" <?php echo ($tourist_tax['has_tourist_tax'] ?? false) ? 'checked' : ''; ?> data-gde-onchange="toggleTouristTax()">
                                            <span>Есть туристический сбор</span>
                                        </label>
                                    </div>
                                    <small class="field-hint">Обязательное поле - отметьте если взимается туристический сбор</small>
                                </div>
                                
                                <div id="tourist-tax-amount" style="<?php echo ($tourist_tax['has_tourist_tax'] ?? false) ? '' : 'display: none;'; ?>">
                                    <div class="form-group required">
                                        <label for="tourist_tax_amount">Сумма сбора (₽)</label>
                                        <input type="number" id="tourist_tax_amount" name="tourist_tax_amount" step="0.01" min="0" placeholder="50.00" value="<?php echo gde_e($tourist_tax['amount_rub'] ?? ''); ?>">
                                        <small class="field-hint">Обязательное поле при наличии сбора</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Условия предоплаты/депозит -->
                            <div class="form-section">
                                <h5>5.3 Условия предоплаты / депозит / предавторизация</h5>
                                <div class="form-group">
                                    <label for="payment_conditions">Описание условий</label>
                                    <textarea id="payment_conditions" name="payment_conditions" rows="3" placeholder="Например: при бронировании взимается предоплата 1 сутки, депозит 5000₽ блокируется на карте..."><?php echo htmlspecialchars($property['payment_conditions'] ?? ''); ?></textarea>
                                    <small class="field-hint">Необязательное поле - опишите условия предоплаты и депозитов</small>
                                </div>
                            </div>
                            
                            <!-- Способы оплаты -->
                            <div class="form-section">
                                <h5>5.4 Способы оплаты</h5>
                                <small class="field-hint">Необязательное поле - выберите доступные способы оплаты</small>
                                
                                <?php 
                                $payment_methods = json_decode($property['payment_methods'] ?? '[]', true) ?: [];
                                $available_methods = [
                                    'cash' => 'Наличные',
                                    'card_mir' => 'Карта МИР',
                                    'card_visa' => 'Visa',
                                    'card_mastercard' => 'Mastercard',
                                    'sbp' => 'СБП (Система быстрых платежей)',
                                    'bank_transfer' => 'Безналичный расчёт/счёт',
                                    'qr' => 'Оплата по QR-коду'
                                ];
                                ?>
                                
                                <div id="payment-methods-container" class="payment-methods-grid">
                                    <?php foreach ($available_methods as $method_key => $method_name): ?>
                                        <div class="payment-method-item" data-method="<?php echo $method_key; ?>">
                                            <div class="checkbox-wrapper">
                                                <label class="checkbox-item">
                                                    <input type="checkbox" name="payment_methods[]" value="<?php echo $method_key; ?>" <?php echo in_array($method_key, $payment_methods) ? 'checked' : ''; ?>>
                                                    <span><?php echo $method_name; ?></span>
                                                </label>
                                            </div>
                                            <div class="drag-handle">⋮⋮</div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <small class="field-hint">💡 Можно изменить порядок перетаскиванием</small>
                            </div>
                            
                            <div class="block-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(5)">Сохранить блок 5</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(6)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 6: Номерной фонд -->
                <div class="property-block" id="block-6">
                    <div class="block-header" data-gde-onclick="toggleBlock(6)">
                        <h4>
                            <span class="block-number">6</span>
                            Номерной фонд (структура по категориям)
                            <?php echo renderBlockStatus($property, 6); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_6">
                            
                            <!-- Категории номеров -->
                            <div class="form-section">
                                <h5>6.1 Категории номеров</h5>
                                <small class="field-hint">Обязательное поле - добавьте хотя бы одну категорию номеров</small>
                                
                                <div id="room-categories-container">
                                    <?php 
                                    $room_categories = json_decode($property['room_categories'] ?? '[]', true) ?: [];
                                    if (empty($room_categories)) {
                                        $room_categories = [
                                            [
                                                'name' => '', 'description' => '', 'floor_range' => '', 'has_balcony' => false,
                                                'extra_bed' => null, 'room_amenities' => [], 'bathroom_amenities' => [],
                                                'kitchen_amenities' => [], 'safety_amenities' => [], 'media_info' => '', 'order' => 1
                                            ]
                                        ];
                                    }
                                    foreach ($room_categories as $index => $category): 
                                    ?>
                                        <div class="room-category-item dynamic-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="drag-handle">⋮⋮</span>
                                                <span class="item-title">Категория <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removeRoomCategory(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <!-- Основная информация -->
                                                <div class="form-row">
                                                    <div class="form-group required">
                                                        <label>Название категории</label>
                                                        <input type="text" name="room_categories[<?php echo $index; ?>][name]" placeholder="Стандартный номер" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                                                        <small class="field-hint">Обязательное поле - официальное название</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Этаж/диапазон этажей</label>
                                                        <input type="text" name="room_categories[<?php echo $index; ?>][floor_range]" placeholder="5 или 5-7" value="<?php echo htmlspecialchars($category['floor_range']); ?>">
                                                        <small class="field-hint">Необязательное поле</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Краткое описание</label>
                                                    <textarea name="room_categories[<?php echo $index; ?>][description]" rows="2" placeholder="1-2 предложения про ключевые особенности категории..."><?php echo htmlspecialchars($category['description']); ?></textarea>
                                                    <small class="field-hint">Необязательное поле - ключевые особенности</small>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <div class="checkbox-wrapper">
                                                            <label class="checkbox-item">
                                                                <input type="checkbox" name="room_categories[<?php echo $index; ?>][has_balcony]" value="1" <?php echo ($category['has_balcony'] ?? false) ? 'checked' : ''; ?>>
                                                                <span>Балкон/терраса</span>
                                                            </label>
                                                        </div>
                                                        <small class="field-hint">Наличие балкона или террасы</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Порядок отображения</label>
                                                        <input type="number" name="room_categories[<?php echo $index; ?>][order]" min="1" value="<?php echo gde_e($category['order'] ?? $index + 1); ?>">
                                                        <small class="field-hint">Порядок в списке</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- Дополнительные места -->
                                                <div class="form-subsection">
                                                    <h6>Раскладное место / доп. кровать / детская кроватка</h6>
                                                    <div class="form-row">
                                                        <div class="form-group">
                                                            <label>Описание</label>
                                                            <input type="text" name="room_categories[<?php echo $index; ?>][extra_bed_description]" placeholder="раскладной диван, детская кроватка по запросу..." value="<?php echo htmlspecialchars($category['extra_bed']['description'] ?? ''); ?>">
                                                            <small class="field-hint">Что доступно</small>
                                                        </div>
                                                        
                                                        <div class="form-group">
                                                            <label>Стоимость (₽)</label>
                                                            <input type="number" name="room_categories[<?php echo $index; ?>][extra_bed_price]" step="0.01" min="0" placeholder="500.00" value="<?php echo gde_e($category['extra_bed']['price'] ?? ''); ?>">
                                                            <small class="field-hint">Цена за ночь (если платно)</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Оснащение "В номере" -->
                                                <div class="form-subsection">
                                                    <h6>Оснащение «В номере»</h6>
                                                    <div class="form-group">
                                                        <label>Удобства (через запятую)</label>
                                                        <textarea name="room_categories[<?php echo $index; ?>][room_amenities]" rows="2" placeholder="кондиционер, отопление, звукоизоляция, шторы блэкаут, сейф, рабочий стол, телефон, мини-бар, холодильник, чайник, кофемашина..."><?php echo htmlspecialchars(implode(', ', $category['room_amenities'] ?? [])); ?></textarea>
                                                        <small class="field-hint">Необязательное поле - перечислите через запятую</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- Оснащение "В ванной" -->
                                                <div class="form-subsection">
                                                    <h6>«В ванной»</h6>
                                                    <div class="form-group">
                                                        <label>Особенности санузла (через запятую)</label>
                                                        <textarea name="room_categories[<?php echo $index; ?>][bathroom_amenities]" rows="2" placeholder="душ, ванна, джакузи/гидромассаж, фен, тёплый пол, косметика, халаты, тапочки, биде, косметическое зеркало..."><?php echo htmlspecialchars(implode(', ', $category['bathroom_amenities'] ?? [])); ?></textarea>
                                                        <small class="field-hint">Необязательное поле - перечислите через запятую</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- Медиа -->
                                                <div class="form-subsection">
                                                    <h6>Медиа</h6>
                                                    <div class="form-group">
                                                        <label>Параметры медиа</label>
                                                        <textarea name="room_categories[<?php echo $index; ?>][media_info]" rows="2" placeholder="ТВ: 43&quot;, Smart, каналы: кабельные RU/EN, радио: есть..."><?php echo htmlspecialchars($category['media_info']); ?></textarea>
                                                        <small class="field-hint">Необязательное поле - свободный формат</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- Кухня/напитки -->
                                                <div class="form-subsection">
                                                    <h6>Кухня/напитки</h6>
                                                    <div class="form-group">
                                                        <label>Опции (через запятую)</label>
                                                        <textarea name="room_categories[<?php echo $index; ?>][kitchen_amenities]" rows="2" placeholder="микроволновка, посуда, варочная панель, чайник, кофемашина..."><?php echo htmlspecialchars(implode(', ', $category['kitchen_amenities'] ?? [])); ?></textarea>
                                                        <small class="field-hint">Необязательное поле - если актуально</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- Безопасность -->
                                                <div class="form-subsection">
                                                    <h6>Безопасность</h6>
                                                    <div class="form-group">
                                                        <label>Элементы безопасности (через запятую)</label>
                                                        <textarea name="room_categories[<?php echo $index; ?>][safety_amenities]" rows="2" placeholder="датчики дыма, план эвакуации..."><?php echo htmlspecialchars(implode(', ', $category['safety_amenities'] ?? [])); ?></textarea>
                                                        <small class="field-hint">Необязательное поле - перечислите через запятую</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addRoomCategory()">+ Добавить категорию номеров</button>
                            </div>
                            
                            <div class="block-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(6)">Сохранить блок 6</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(7)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 7: Питание и точки F&B -->
                <div class="property-block" id="block-7">
                    <div class="block-header" data-gde-onclick="toggleBlock(7)">
                        <h4>
                            <span class="block-number">7</span>
                            Питание и точки F&B
                            <?php echo renderBlockStatus($property, 7); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_7">
                            
                            <!-- Количество ресторанов/баров -->
                            <div class="form-section">
                                <h5>7.1 Количество ресторанов/баров на территории</h5>
                                <div class="form-group">
                                    <label for="outlets_count">Количество точек F&B</label>
                                    <input type="number" id="outlets_count" name="outlets_count" min="0" placeholder="2" value="<?php echo gde_e($property['outlets_count'] ?? 0); ?>" readonly>
                                    <small class="field-hint">Автоматически синхронизируется со списком ниже</small>
                                </div>
                            </div>
                            
                            <!-- Рестораны/бары -->
                            <div class="form-section">
                                <h5>7.2 Рестораны/бары</h5>
                                <small class="field-hint">Необязательное поле - добавьте точки питания на территории</small>
                                
                                <div id="outlets-container">
                                    <?php 
                                    $outlets = json_decode($property['outlets'] ?? '[]', true) ?: [];
                                    if (empty($outlets)) {
                                        $outlets = [['name' => '', 'cuisine' => '', 'hours' => '', 'order' => 1]];
                                    }
                                    foreach ($outlets as $index => $outlet): 
                                    ?>
                                        <div class="outlet-item dynamic-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="drag-handle">⋮⋮</span>
                                                <span class="item-title">Точка F&B <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removeOutlet(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-row">
                                                    <div class="form-group required">
                                                        <label>Название</label>
                                                        <input type="text" name="outlets[<?php echo $index; ?>][name]" placeholder="Ресторан 'Гурман'" value="<?php echo htmlspecialchars($outlet['name']); ?>" required>
                                                        <small class="field-hint">Обязательное поле - 2-60 символов</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Кухня</label>
                                                        <input type="text" name="outlets[<?php echo $index; ?>][cuisine]" placeholder="европейская, паназиатская, бар/коктейли..." value="<?php echo htmlspecialchars($outlet['cuisine']); ?>">
                                                        <small class="field-hint">Необязательное поле - тип кухни</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label>Часы работы</label>
                                                        <input type="text" name="outlets[<?php echo $index; ?>][hours]" placeholder="07:00-23:00 ежедневно" value="<?php echo htmlspecialchars($outlet['hours']); ?>">
                                                        <small class="field-hint">Необязательное поле - свободный формат</small>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Порядок</label>
                                                        <input type="number" name="outlets[<?php echo $index; ?>][order]" min="1" value="<?php echo gde_e($outlet['order'] ?? $index + 1); ?>">
                                                        <small class="field-hint">Порядок отображения</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <button type="button" class="btn btn-secondary" data-gde-onclick="addOutlet()">+ Добавить ресторан/бар</button>
                            </div>
                            
                            <!-- Завтрак (обязательный блок) -->
                            <div class="form-section">
                                <h5>7.3 Завтрак</h5>
                                <small class="field-hint">Обязательный блок - укажите информацию о завтраке</small>
                                
                                <?php 
                                $breakfast = json_decode($property['breakfast'] ?? '{}', true) ?: [];
                                ?>
                                
                                <div class="form-group">
                                    <div class="checkbox-wrapper">
                                        <label class="checkbox-item">
                                            <input type="checkbox" id="breakfast_available" name="breakfast_available" value="1" <?php echo ($breakfast['available'] ?? false) ? 'checked' : ''; ?> data-gde-onchange="toggleBreakfast()">
                                            <span>Есть завтрак</span>
                                        </label>
                                    </div>
                                    <small class="field-hint">Обязательное поле - отметьте если предоставляется завтрак</small>
                                </div>
                                
                                <div id="breakfast-details" style="<?php echo ($breakfast['available'] ?? false) ? '' : 'display: none;'; ?>">
                                    <div class="form-row">
                                        <div class="form-group required">
                                            <label for="breakfast_type">Тип завтрака</label>
                                            <input type="text" id="breakfast_type" name="breakfast_type" placeholder="шведский стол, континентальный, по меню..." value="<?php echo htmlspecialchars($breakfast['type'] ?? ''); ?>" list="breakfast-types">
                                            <datalist id="breakfast-types">
                                                <option value="шведский стол">
                                                <option value="континентальный">
                                                <option value="по меню">
                                                <option value="комплексный">
                                                <option value="американский">
                                                <option value="европейский">
                                            </datalist>
                                            <small class="field-hint">Обязательное поле при наличии завтрака</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="breakfast_hours">Часы подачи</label>
                                            <input type="text" id="breakfast_hours" name="breakfast_hours" placeholder="07:00-11:00" value="<?php echo htmlspecialchars($breakfast['hours'] ?? ''); ?>">
                                            <small class="field-hint">Необязательное поле</small>
                                        </div>
                                    </div>
                                    
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="breakfast_price_rub">Цена (₽)</label>
                                            <input type="number" id="breakfast_price_rub" name="breakfast_price_rub" step="0.01" min="0" placeholder="450.00" value="<?php echo gde_e($breakfast['price_rub'] ?? ''); ?>">
                                            <small class="field-hint">Необязательное поле - если включён в тариф, оставьте пустым</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="breakfast_children_policy">Детские условия</label>
                                            <input type="text" id="breakfast_children_policy" name="breakfast_children_policy" placeholder="до 6 лет бесплатно, 7-12 — 50%" value="<?php echo htmlspecialchars($breakfast['children_policy'] ?? ''); ?>">
                                            <small class="field-hint">Необязательное поле</small>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="breakfast_notes">Примечания</label>
                                        <textarea id="breakfast_notes" name="breakfast_notes" rows="2" placeholder="кофе бариста, безглютеновые опции по запросу..."><?php echo htmlspecialchars($breakfast['notes'] ?? ''); ?></textarea>
                                        <small class="field-hint">Необязательное поле - дополнительная информация</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Рум-сервис -->
                            <div class="form-section">
                                <h5>7.4 Рум-сервис</h5>
                                <small class="field-hint">Необязательное поле - заполните если есть доставка в номер</small>
                                
                                <?php 
                                $room_service = json_decode($property['room_service'] ?? '{}', true) ?: [];
                                ?>
                                
                                <div class="form-group">
                                    <div class="checkbox-wrapper">
                                        <label class="checkbox-item">
                                            <input type="checkbox" id="room_service_available" name="room_service_available" value="1" <?php echo ($room_service['available'] ?? false) ? 'checked' : ''; ?> data-gde-onchange="toggleRoomService()">
                                            <span>Есть рум-сервис</span>
                                        </label>
                                    </div>
                                    <small class="field-hint">Наличие доставки еды в номер</small>
                                </div>
                                
                                <div id="room-service-details" style="<?php echo ($room_service['available'] ?? false) ? '' : 'display: none;'; ?>">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="room_service_hours">Часы обслуживания</label>
                                            <input type="text" id="room_service_hours" name="room_service_hours" placeholder="круглосуточно или 11:00-23:00" value="<?php echo htmlspecialchars($room_service['hours'] ?? ''); ?>">
                                            <small class="field-hint">Необязательное поле</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="room_service_notes">Примечания</label>
                                            <input type="text" id="room_service_notes" name="room_service_notes" placeholder="доставка платная, минимальный заказ 800₽..." value="<?php echo htmlspecialchars($room_service['notes'] ?? ''); ?>">
                                            <small class="field-hint">Необязательное поле</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Банкет/кейтеринг -->
                            <div class="form-section">
                                <h5>7.5 Банкет/кейтеринг</h5>
                                <small class="field-hint">Необязательное поле - заполните если оказываете банкетные услуги</small>
                                
                                <?php 
                                $banquet_catering = json_decode($property['banquet_catering'] ?? '{}', true) ?: [];
                                ?>
                                
                                <div class="form-group">
                                    <div class="checkbox-wrapper">
                                        <label class="checkbox-item">
                                            <input type="checkbox" id="banquet_catering_available" name="banquet_catering_available" value="1" <?php echo ($banquet_catering['available'] ?? false) ? 'checked' : ''; ?> data-gde-onchange="toggleBanquetCatering()">
                                            <span>Оказываем банкет/кейтеринг услуги</span>
                                        </label>
                                    </div>
                                    <small class="field-hint">Наличие банкетных услуг и кейтеринга</small>
                                </div>
                                
                                <div id="banquet-catering-details" style="<?php echo ($banquet_catering['available'] ?? false) ? '' : 'display: none;'; ?>">
                                    <div class="form-group">
                                        <label for="banquet_catering_description">Краткое описание</label>
                                        <textarea id="banquet_catering_description" name="banquet_catering_description" rows="2" placeholder="банкет до 120 гостей, кофе-брейки, выездной кейтеринг..."><?php echo htmlspecialchars($banquet_catering['description'] ?? ''); ?></textarea>
                                        <small class="field-hint">Необязательное поле - что предлагаете</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="banquet_catering_notes">Примечания</label>
                                        <textarea id="banquet_catering_notes" name="banquet_catering_notes" rows="2" placeholder="меню по запросу, условия брони, предоплата..."><?php echo htmlspecialchars($banquet_catering['notes'] ?? ''); ?></textarea>
                                        <small class="field-hint">Необязательное поле - детали и условия</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="block-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(7)">Сохранить блок 7</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(8)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 8: Услуги и инфраструктура -->
                <div class="property-block" id="block-8">
                    <div class="block-header" data-gde-onclick="toggleBlock(8)">
                        <h4>
                            <span class="block-number">8</span>
                            Услуги и инфраструктура
                            <?php echo renderBlockStatus($property, 8); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" class="block-form">
                            <input type="hidden" name="action" value="save_block_8">
                            
                            <?php 
                            // Загружаем данные блока 8 из property_blocks
                            $stmt = $pdo->prepare("SELECT block_data FROM property_blocks WHERE property_id = ? AND block_number = 8");
                            $stmt->execute([$property['id']]);
                            $block_8_row = $stmt->fetch();
                            $services = [];
                            if ($block_8_row && $block_8_row['block_data']) {
                                $block_8_data = json_decode($block_8_row['block_data'], true) ?: [];
                                // Если есть новая структура с полными данными
                                if (isset($block_8_data['services'])) {
                                    $services = $block_8_data['services'];
                                } else {
                                    // Fallback к старым данным из properties
                                    $services = json_decode($property['services_infrastructure'] ?? '{}', true) ?: [];
                                }
                            } else {
                                // Fallback к старым данным если блок 8 пустой
                                $services = json_decode($property['services_infrastructure'] ?? '{}', true) ?: [];
                            }
                            ?>
                            
                            <!-- 8.1 Ресепшен / экспресс чек-ин/аут -->
                            <div class="form-section">
                                <h5>8.1 Ресепшен / экспресс чек-ин/аут</h5>
                                
                                <div class="form-group">
                                    <div class="checkbox-wrapper">
                                        <label class="checkbox-item">
                                            <input type="checkbox" name="reception_247" value="1" <?php echo ($services['reception_and_express']['reception_247'] ?? false) ? 'checked' : ''; ?>>
                                            <span>Ресепшен 24/7</span>
                                        </label>
                                    </div>
                                
                                <div class="form-group">
                                    <div class="checkbox-wrapper">
                                        <label class="checkbox-item">
                                            <input type="checkbox" name="express_check_in_out" value="1" <?php echo ($services['reception_and_express']['express_check_in_out'] ?? false) ? 'checked' : ''; ?>>
                                            <span>Экспресс чек-ин/аут</span>
                                        </label>
                                    </div>
                            
                            <!-- 8.2 Камера хранения / сейфы -->
                            <div class="form-section">
                                <h5>8.2 Камера хранения / сейфы</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="luggage_storage" value="1" <?php echo ($services['storage_and_safes']['luggage_storage'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Камера хранения багажа</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="safes" value="1" <?php echo ($services['storage_and_safes']['safes'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Сейфы</span>
                                            </label>
                                    
                                    </div>
                            
                            <!-- 8.3 Прачечная / химчистка -->
                            <div class="form-section">
                                <h5>8.3 Прачечная / химчистка</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="laundry" value="1" <?php echo ($services['laundry_dry_cleaning']['laundry'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Прачечная</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="dry_cleaning" value="1" <?php echo ($services['laundry_dry_cleaning']['dry_cleaning'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Химчистка</span>
                                            </label>
                                    </div>
                            
                            <!-- 8.4 Консьерж / экскурсии / билетная касса -->
                            <div class="form-section">
                                <h5>8.4 Консьерж / экскурсии / билетная касса</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="concierge_available" value="1" <?php echo ($services['concierge_excursions_tickets']['available'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Доступно</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="form-group">
                                            <label>Услуги (через запятую)</label>
                                            <textarea name="concierge_items" rows="2" placeholder="консьерж, экскурсии, билетная касса..."><?php echo htmlspecialchars(implode(', ', $services['concierge_excursions_tickets']['items'] ?? [])); ?></textarea>
                                    
                                </div>
                            
                            <!-- 8.5 Магазины/сувениры / банкомат / обмен валют -->
                            <div class="form-section">
                                <h5>8.5 Магазины/сувениры / банкомат / обмен валют</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="shops_available" value="1" <?php echo ($services['shops_atm_exchange']['available'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Доступно</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="form-group">
                                            <label>Услуги (через запятую)</label>
                                            <textarea name="shops_items" rows="2" placeholder="магазин сувениров, банкомат, обмен валют..."><?php echo htmlspecialchars(implode(', ', $services['shops_atm_exchange']['items'] ?? [])); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.6 Фитнес-центр / классы -->
                            <div class="form-section">
                                <h5>8.6 Фитнес-центр / классы</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="fitness_available" value="1" <?php echo ($services['fitness_and_classes']['available'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Доступно</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="form-group">
                                            <label>Услуги (через запятую)</label>
                                            <textarea name="fitness_items" rows="2" placeholder="тренажёрный зал, йога, аэробика..."><?php echo htmlspecialchars(implode(', ', $services['fitness_and_classes']['items'] ?? [])); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.7 СПА/велнесс -->
                            <div class="form-section">
                                <h5>8.7 СПА/велнесс</h5>
                                
                                <div class="form-group">
                                            <label>Услуги (через запятую)</label>
                                            <textarea name="spa_items" rows="2" placeholder="сауна, хаммам, джакузи, массаж, салон красоты..."><?php echo htmlspecialchars(implode(', ', $services['spa_wellness']['items'] ?? [])); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.8 Детям -->
                            <div class="form-section">
                                <h5>8.8 Детям</h5>
                                
                                <div class="form-group">
                                            <label>Услуги (через запятую)</label>
                                            <textarea name="kids_items" rows="2" placeholder="игровая, няня, детское меню, стульчики..."><?php echo htmlspecialchars(implode(', ', $services['for_kids']['items'] ?? [])); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.9 Развлечения -->
                            <div class="form-section">
                                <h5>8.9 Развлечения</h5>
                                
                                <div class="form-group">
                                            <label>Услуги (через запятую)</label>
                                            <textarea name="entertainment_items" rows="2" placeholder="терраса, вечерние программы, живая музыка..."><?php echo htmlspecialchars(implode(', ', $services['entertainment']['items'] ?? [])); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.10 Бизнес-зоны — конференц-залы -->
                            <div class="form-section">
                                <h5>8.10 Бизнес-зоны — конференц-залы</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="business_available" value="1" <?php echo ($services['business_areas']['available'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Доступно</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="form-group">
                                            <label>Конференц-залы</label>
                                            <div id="business-venues-container">
                                                <?php 
                                                $business_venues = $services['business_areas']['venues'] ?? [];
                                                if (empty($business_venues)) {
                                                    $business_venues = [['name' => '', 'description' => '', 'capacity' => '']];
                                                }
                                                foreach ($business_venues as $index => $venue): 
                                                ?>
                                                    <div class="venue-item" data-index="<?php echo $index; ?>">
                                                        <div class="form-row">
                                                            <div class="form-group">
                                                                <label>Название зала</label>
                                                                <input type="text" name="business_venues[<?php echo $index; ?>][name]" placeholder="Например: Конференц-зал А" value="<?php echo htmlspecialchars($venue['name']); ?>">
                                                                <small class="form-text">Укажите название конференц-зала</small>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Описание</label>
                                                                <input type="text" name="business_venues[<?php echo $index; ?>][description]" placeholder="Например: Просторный зал с проектором" value="<?php echo htmlspecialchars($venue['description']); ?>">
                                                                <small class="form-text">Краткое описание зала и оборудования</small>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Вместимость</label>
                                                                <input type="number" name="business_venues[<?php echo $index; ?>][capacity]" placeholder="50" value="<?php echo gde_e($venue['capacity'] ?? ''); ?>" min="1">
                                                                <small class="form-text">Количество человек</small>
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-danger" data-gde-onclick="removeBusinessVenue(<?php echo $index; ?>)">×</button>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <button type="button" class="btn btn-secondary btn-sm" data-gde-onclick="addBusinessVenue()">+ Добавить зал</button>
                                        </div>
                                    </div>
                                    
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 8.11 Интернет -->
                            <div class="form-section">
                                <h5>8.11 Интернет</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="internet_available" value="1" <?php echo ($services['internet']['available'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Доступно</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="form-group">
                                            <label>Детали</label>
                                            <textarea name="internet_details" rows="2" placeholder="Wi-Fi бесплатно во всех зонах, проводной интернет в номерах..."><?php echo htmlspecialchars($services['internet']['details'] ?? ''); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.12 Доступная среда (МГН) -->
                            <div class="form-section">
                                <h5>8.12 Доступная среда (МГН)</h5>
                                
                                <div class="checkbox-wrapper">
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="accessibility_available" value="1" <?php echo ($services['accessibility']['available'] ?? false) ? 'checked' : ''; ?>>
                                                <span>Доступно</span>
                                            </label>
                                    
                                    </div>
                                
                                <div class="form-group">
                                            <label>Детали (через запятую)</label>
                                            <textarea name="accessibility_items" rows="2" placeholder="лифт широкий, туалет для МГН, кнопка вызова, номера для МГН..."><?php echo htmlspecialchars(implode(', ', $services['accessibility']['details'] ?? [])); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.13 Безопасность -->
                            <div class="form-section">
                                <h5>8.13 Безопасность</h5>
                                
                                <div class="form-group">
                                            <label>Меры безопасности (через запятую)</label>
                                            <textarea name="security_items" rows="2" placeholder="охрана, видеонаблюдение, пожарная сигнализация, оповещение..."><?php echo htmlspecialchars(implode(', ', $services['security']['items'] ?? [])); ?></textarea>
                                    
                                    </div></div>
                            
                            <!-- 8.14 Политика курения -->
                            <div class="form-section">
                                <h5>8.14 Политика курения</h5>
                                
                                <div class="form-group">
                                            <label>Политика</label>
                                            <input type="text" name="smoking_policy" placeholder="некурящий отель, курение только в отведённых местах..." value="<?php echo htmlspecialchars($services['smoking_policy']['policy'] ?? ''); ?>">
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                            
                            <div class="block-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(8)">Сохранить блок 8</button>
                                <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(9)">Следующий блок →</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Блок 9: Описание и медиа -->
                <div class="property-block" id="block-9">
                    <div class="block-header" data-gde-onclick="toggleBlock(9)">
                        <h4>
                            <span class="block-number">9</span>
                            Описание и медиа
                            <?php echo renderBlockStatus($property, 9); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form method="POST" action="<?php echo getBasePath(); ?>/save-property.php" class="block-form">
                            <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
                            <input type="hidden" name="block" value="9">
                            
                            <!-- 9.1 Краткое описание отеля (Особенности объекта) -->
                            <div class="form-section">
                                <h5>9.1 Краткое описание отеля (Особенности объекта)</h5>
                                <div class="rich-text-wrapper">
                                    <label for="short_description">Краткий продающий текст *</label>
                                    <textarea id="short_description" name="short_description" class="short-description-editor" required><?php echo htmlspecialchars($property['short_description'] ?? ''); ?></textarea>
                                    <div class="field-hint">
                                        Рекомендация: 300–600 знаков, 1–2 абзаца. Фокус на УТП: расположение, ключевая фича, кому подходит.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 9.2 Детальное описание -->
                            <div class="form-section">
                                <h5>9.2 Детальное описание — расположение/инфраструктура</h5>
                                <div class="rich-text-wrapper">
                                    <label for="full_description">Развернутый текст о локации, инфраструктуре, сервисах *</label>
                                    <textarea id="full_description" name="full_description" class="full-description-editor" required><?php echo htmlspecialchars($property['full_description'] ?? ''); ?></textarea>
                                    <div class="field-hint">
                                        Рекомендация: структурировать на блоки/абзацы: расположение → инфраструктура/услуги → типы гостей/кейсы.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- 9.3 Фотогалерея -->
                            <div class="form-section">
                                <h5>9.3 Фотогалерея</h5>
                                <div class="gallery-container" id="property-gallery">
                                    <div class="gallery-info">
                                        <p><strong>Правила:</strong></p>
                                        <ul>
                                            <li>Можно загрузить до 100 изображений</li>
                                            <li>Порядок задаётся перетаскиванием (drag-and-drop)</li>
                                            <li>Первая фотография автоматически становится обложкой отеля</li>
                                            <li>У каждой фотографии обязательна подпись (что изображено)</li>
                                            <li>Допускаются любые сюжеты: общие виды, номера, СПА, ресторан, конференции</li>
                                            <li>Поддерживаемые форматы: JPEG, JPG, PNG, WebP (без ограничений по размеру)</li>
                                        </ul>
                                    </div>
                                    
                                    <input type="file" 
                                           class="filepond"
                                           name="images" 
                                           id="property-gallery"
                                           multiple 
                                           data-allow-reorder="true"
                                           data-max-file-size="100MB"
                                           data-max-files="100">
                                    
                                    <div class="filepond-info" style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                                        <p><strong>Инструкция:</strong></p>
                                        <ul style="margin: 5px 0; padding-left: 20px;">
                                            <li>Перетащите изображения в область выше или нажмите для выбора</li>
                                            <li>Перетаскивайте изображения для изменения порядка</li>
                                            <li>Первое изображение станет обложкой отеля</li>
                                            <li>Поддерживаемые форматы: JPEG, PNG, WebP</li>
                                        </ul>
                                    </div>
                                    
                                    <!-- Контейнер для существующих изображений -->
                                    <div id="existing-gallery" style="margin-top: 15px;">
                                        <!-- Здесь будут отображаться существующие изображения -->
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Разделитель между формой и кнопками -->
                        <div style="height: 20px; clear: both;"></div>
                        
                        <!-- Кнопки вынесены из формы -->
                        <div class="block-actions" style="margin-top: 0;">
                            <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock9()">Сохранить блок 9</button>
                            <button type="button" class="btn btn-secondary" data-gde-onclick="nextBlock(10)">Следующий блок →</button>
                        </div>
                    </div>
                </div>
                
                <!-- Блок 10: Правила и политики -->
                <div class="property-block" id="block-10">
                    <div class="block-header" data-gde-onclick="toggleBlock(10)">
                        <h4>
                            <span class="block-number">10</span>
                            Правила и политики
                            <?php echo renderBlockStatus($property, 10); ?>
                        </h4>
                        <button type="button" class="block-toggle">+</button>
                    </div>
                    
                    <div class="block-content" style="display: none;">
                        <form class="block-form" action="<?php echo getBasePath(); ?>/save-property.php" method="POST">
                            <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
                            <input type="hidden" name="block" value="10">
                            
                            <!-- 10.1 Заезд/выезд (время) -->
                            <div class="form-section">
                                <h5>10.1 Заезд/выезд (время)</h5>
                                <div class="form-group">
                                    <label>Время заезда и выезда</label>
                                    <textarea name="checkin_checkout" rows="3" placeholder="Заезд после 14:00, выезд до 12:00"><?php echo htmlspecialchars($block_10_data['checkin_checkout'] ?? ''); ?></textarea>
                                    <small class="field-hint">Необязательное поле - укажите время заезда и выезда</small>
                                </div>
                            </div>
                            
                            <!-- 10.2 Ранний заезд / поздний выезд -->
                            <div class="form-section">
                                <h5>10.2 Ранний заезд / поздний выезд — условия и тариф</h5>
                                <div class="form-group">
                                    <label>Условия и доплаты</label>
                                    <textarea name="early_late_policy" rows="3" placeholder="Ранний заезд с 08:00 — 50% тарифа; поздний выезд до 18:00 — 50%"><?php echo htmlspecialchars($block_10_data['early_late_policy'] ?? ''); ?></textarea>
                                    <small class="field-hint">Необязательное поле - условия раннего заезда и позднего выезда</small>
                                </div>
                            </div>
                            
                            <!-- 10.3 Дети / дополнительные места -->
                            <div class="form-section">
                                <h5>10.3 Дети / дополнительные места</h5>
                                <div class="form-group">
                                    <label>Правила размещения детей и дополнительных мест</label>
                                    <textarea name="children_extra_beds" rows="4" placeholder="Дети до 6 лет бесплатно без отдельного места; кроватка — по запросу, бесплатно; раскладушка — 1200 ₽/ночь"><?php echo htmlspecialchars($block_10_data['children_extra_beds'] ?? ''); ?></textarea>
                                    <small class="field-hint">Необязательное поле - возрастные правила, стоимость кроваток и раскладушек</small>
                                </div>
                            </div>
                            
                            <!-- 10.4 Домашние животные -->
                            <div class="form-section">
                                <h5>10.4 Домашние животные</h5>
                                <div class="form-group">
                                    <label>Политика размещения с животными</label>
                                    <textarea name="pets_policy" rows="3" placeholder="Малые породы до 5 кг, 1000 ₽/ночь, депозит 5000 ₽"><?php echo htmlspecialchars($block_10_data['pets_policy'] ?? ''); ?></textarea>
                                    <small class="field-hint">Необязательное поле - разрешения, ограничения и доплаты</small>
                                </div>
                            </div>
                            
                            <!-- 10.5 Документы гостей -->
                            <div class="form-section">
                                <h5>10.5 Документы гостей</h5>
                                <div class="form-group">
                                    <label>Требования к документам</label>
                                    <textarea name="guest_documents" rows="3" placeholder="Паспорт; для иностранных граждан — миграционная карта, регистрация согласно законодательству РФ"><?php echo htmlspecialchars($block_10_data['guest_documents'] ?? ''); ?></textarea>
                                    <small class="field-hint">Необязательное поле - требования для граждан РФ и иностранцев</small>
                                </div>
                            </div>
                            
                            <!-- 10.6 Отмена / предоплата — по тарифам -->
                            <div class="form-section">
                                <h5>10.6 Отмена / предоплата — по тарифам</h5>
                                <div class="form-group">
                                    <label>Условия отмены и предоплаты</label>
                                    <div id="cancellation-container">
                                        <?php 
                                        $cancellation_raw = $block_10_data['cancellation_prepayment'] ?? [];
                                        $cancellation_conditions = [];
                                        
                                        // Преобразуем старый формат в новый
                                        if (!empty($cancellation_raw)) {
                                            foreach ($cancellation_raw as $index => $item) {
                                                if (isset($item['condition'])) {
                                                    // Новый формат
                                                    $cancellation_conditions[] = $item;
                                                } else {
                                                    // Старый формат - преобразуем в текстовое условие
                                                    $condition_text = '';
                                                    if (isset($item['type'])) {
                                                        if ($item['type'] == 'free_cancellation') {
                                                            $condition_text = 'Бесплатная отмена ' . ($item['period'] ?? '');
                                                        } elseif ($item['type'] == 'partial_refund') {
                                                            $condition_text = 'Частичный возврат ' . ($item['period'] ?? '') . 
                                                                            (isset($item['penalty']) ? ', штраф ' . $item['penalty'] : '');
                                                        } elseif ($item['type'] == 'prepayment') {
                                                            $condition_text = 'Предоплата ' . ($item['amount'] ?? '') . ' ' . ($item['when'] ?? '');
                                                        }
                                                    }
                                                    if ($condition_text) {
                                                        $cancellation_conditions[] = [
                                                            'condition' => trim($condition_text),
                                                            'order' => $index + 1
                                                        ];
                                                    }
                                                }
                                            }
                                        }
                                        
                                        // Если нет условий, добавляем пустое
                                        if (empty($cancellation_conditions)) {
                                            $cancellation_conditions = [['condition' => '', 'order' => 1]];
                                        }
                                        
                                        foreach ($cancellation_conditions as $index => $condition): 
                                        ?>
                                        <div class="dynamic-item cancellation-item" data-index="<?php echo $index; ?>">
                                            <div class="item-header">
                                                <span class="drag-handle">⋮⋮</span>
                                                <span class="item-title">Условие <?php echo $index + 1; ?></span>
                                                <button type="button" class="remove-item" data-gde-onclick="removeCancellationItem(<?php echo $index; ?>)">×</button>
                                            </div>
                                            
                                            <div class="item-content">
                                                <div class="form-group">
                                                    <label>Условие</label>
                                                    <textarea name="cancellation[<?php echo $index; ?>][condition]" rows="2" placeholder="Стандарт: бесплатная отмена за 24 часа до заезда"><?php echo htmlspecialchars($condition['condition'] ?? ''); ?></textarea>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Порядок</label>
                                                    <input type="number" name="cancellation[<?php echo $index; ?>][order]" min="1" value="<?php echo $condition['order'] ?? ($index + 1); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-gde-onclick="addCancellationItem()">+ Добавить условие</button>
                                    <small class="field-hint">Необязательное поле - добавьте условия отмены для разных тарифов</small>
                                </div>
                            </div>
                            
                            <!-- 10.7 Залог / депозит / штрафы -->
                            <div class="form-section">
                                <h5>10.7 Залог / депозит / штрафы</h5>
                                <div class="form-group">
                                    <label>Депозиты и штрафы</label>
                                    <textarea name="deposits_fees" rows="3" placeholder="Возвратный депозит 5000 ₽; штраф за курение — 3000 ₽"><?php echo htmlspecialchars($block_10_data['deposits_fees'] ?? ''); ?></textarea>
                                    <small class="field-hint">Необязательное поле - депозиты, штрафы за курение, порчу имущества и пр.</small>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="button" class="btn btn-primary" data-gde-onclick="saveBlock(10)">Сохранить блок 10</button>
                                <a class="btn btn-secondary" href="/owners?tab=profile">К списку объектов</a>
                            </div>
                        </form>
                    </div>
                </div>
                

            </div>
        </div>
    </main>

    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
    function toggleBlock(blockNumber) {
        const block = document.getElementById(`block-${blockNumber}`);
        const content = block.querySelector('.block-content');
        const toggle = block.querySelector('.block-toggle');
        
        if (content.style.display === 'none') {
            content.style.display = 'block';
            toggle.textContent = '−';
        } else {
            content.style.display = 'none';
            toggle.textContent = '+';
        }
    }

    function toggleReceptionFields() {
        const hasReceptionYes = document.getElementById('has_reception_yes');
        const hasReceptionNo = document.getElementById('has_reception_no');
        const receptionFields = document.getElementById('reception_fields');
        const selfCheckinFields = document.getElementById('self_checkin_fields');
        
        if (hasReceptionYes && hasReceptionYes.checked) {
            receptionFields.style.display = 'block';
            selfCheckinFields.style.display = 'none';
            const receptionHours = document.getElementById('reception_hours');
            if (receptionHours) {
                receptionHours.required = true;
            }
        } else if (hasReceptionNo && hasReceptionNo.checked) {
            receptionFields.style.display = 'none';
            selfCheckinFields.style.display = 'block';
            const receptionHours = document.getElementById('reception_hours');
            if (receptionHours) {
                receptionHours.required = false;
            }
        }
    }

    function nextBlock(blockNumber) {
        const nextBlock = document.getElementById(`block-${blockNumber}`);
        if (nextBlock) {
            nextBlock.scrollIntoView({ behavior: 'smooth' });
            toggleBlock(blockNumber);
        }
    }

    // Функции для управления динамическими элементами блока 2
    let phoneCounter = <?php echo count(json_decode($property['phones'] ?? '[]', true) ?: [['label' => '', 'numberE164' => '', 'ext' => '', 'isPrimary' => false, 'hours' => '']]); ?>;
    let emailCounter = <?php echo count(json_decode($property['emails'] ?? '[]', true) ?: [['label' => '', 'address' => '', 'public' => true, 'isPrimary' => false]]); ?>;
    let messengerCounter = <?php echo count(json_decode($property['messengers'] ?? '[]', true) ?: [['type' => 'whatsapp', 'handleOrUrl' => '', 'label' => '']]); ?>;
    let socialCounter = <?php echo count(json_decode($property['socials'] ?? '[]', true) ?: [['type' => 'vk', 'url' => '', 'label' => '']]); ?>;

    function addPhoneItem() {
        const container = document.getElementById('phones-container');
        const newItem = document.createElement('div');
        newItem.className = 'dynamic-item phone-item';
        newItem.setAttribute('data-index', phoneCounter);
        
        newItem.innerHTML = `
            <div class="item-header">
                <span class="drag-handle">⋮⋮</span>
                <span class="item-title">Телефон ${phoneCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removePhoneItem(${phoneCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-row">
                    <div class="form-group">
                        <label>Подпись</label>
                        <input type="text" name="phones[${phoneCounter}][label]" placeholder="Ресепшен, Бронирование...">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                    
                    <div class="form-group required">
                        <label>Номер телефона</label>
                        <input type="tel" name="phones[${phoneCounter}][numberE164]" placeholder="+7 (999) 123-45-67" required>
                        <small class="field-hint">Обязательное поле - формат: +7XXXXXXXXXX</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Добавочный номер</label>
                        <input type="text" name="phones[${phoneCounter}][ext]" placeholder="123">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Часы приёма звонков</label>
                        <input type="text" name="phones[${phoneCounter}][hours]" placeholder="09:00–21:00 МСК">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <div class="checkbox-wrapper">
                            <label class="checkbox-item">
                                <input type="radio" name="primary_phone" value="${phoneCounter}">
                                <span>Главный номер</span>
                            </label>
                        </div>
                        <small class="field-hint">Необязательное поле - отметьте основной номер</small>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(newItem);
        phoneCounter++;
    }

    function removePhoneItem(index) {
        const item = document.querySelector(`[data-index="${index}"].phone-item`);
        if (item) {
            item.remove();
        }
    }

    function addEmailItem() {
        const container = document.getElementById('emails-container');
        const newItem = document.createElement('div');
        newItem.className = 'dynamic-item email-item';
        newItem.setAttribute('data-index', emailCounter);
        
        newItem.innerHTML = `
            <div class="item-header">
                <span class="item-title">Электронная почта ${emailCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removeEmailItem(${emailCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-row">
                    <div class="form-group">
                        <label>Подпись</label>
                        <input type="text" name="emails[${emailCounter}][label]" placeholder="Бронирования, Общий...">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                    
                    <div class="form-group required">
                        <label>Электронная почта адрес</label>
                        <input type="email" name="emails[${emailCounter}][address]" placeholder="info@hotel.ru" required>
                        <small class="field-hint">Обязательное поле</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <div class="checkbox-wrapper">
                            <label class="checkbox-item">
                                <input type="checkbox" name="emails[${emailCounter}][public]" value="1" checked>
                                <span>Показывать публично</span>
                            </label>
                        </div>
                        <small class="field-hint">Рекомендуется включить</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-wrapper">
                            <label class="checkbox-item">
                                <input type="radio" name="primary_email" value="${emailCounter}">
                                <span>Главный email</span>
                            </label>
                        </div>
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(newItem);
        emailCounter++;
    }

    function removeEmailItem(index) {
        const item = document.querySelector(`[data-index="${index}"].email-item`);
        if (item) {
            item.remove();
        }
    }

    function addMessengerItem() {
        const container = document.getElementById('messengers-container');
        const newItem = document.createElement('div');
        newItem.className = 'dynamic-item messenger-item';
        newItem.setAttribute('data-index', messengerCounter);
        
        newItem.innerHTML = `
            <div class="item-header">
                <span class="item-title">Мессенджер ${messengerCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removeMessengerItem(${messengerCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-row">
                    <div class="form-group">
                        <label>Тип мессенджера</label>
                        <select name="messengers[${messengerCounter}][type]">
                            <option value="whatsapp">WhatsApp</option>
                            <option value="telegram">Telegram</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Контакт</label>
                        <input type="text" name="messengers[${messengerCounter}][handleOrUrl]" placeholder="+7999123456 или @username">
                        <small class="field-hint">Номер телефона для WA или @username для Telegram</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Подпись</label>
                    <input type="text" name="messengers[${messengerCounter}][label]" placeholder="Бронирования (WA)">
                    <small class="field-hint">Необязательное поле</small>
                </div>
            </div>
        `;
        
        container.appendChild(newItem);
        messengerCounter++;
    }

    function removeMessengerItem(index) {
        const item = document.querySelector(`[data-index="${index}"].messenger-item`);
        if (item) {
            item.remove();
        }
    }

    function addSocialItem() {
        const container = document.getElementById('socials-container');
        const newItem = document.createElement('div');
        newItem.className = 'dynamic-item social-item';
        newItem.setAttribute('data-index', socialCounter);
        
        newItem.innerHTML = `
            <div class="item-header">
                <span class="item-title">Соцсеть ${socialCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removeSocialItem(${socialCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-row">
                    <div class="form-group">
                        <label>Социальная сеть</label>
                        <select name="socials[${socialCounter}][type]">
                            <option value="vk">ВКонтакте</option>
                            <option value="ok">Одноклассники</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Ссылка</label>
                        <input type="url" name="socials[${socialCounter}][url]" placeholder="https://vk.com/hotel">
                        <small class="field-hint">Полная ссылка на группу или страницу</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Подпись</label>
                    <input type="text" name="socials[${socialCounter}][label]" placeholder="Официальная группа">
                    <small class="field-hint">Необязательное поле</small>
                </div>
            </div>
        `;
        
        container.appendChild(newItem);
        socialCounter++;
    }

    function removeSocialItem(index) {
        const item = document.querySelector(`[data-index="${index}"].social-item`);
        if (item) {
            item.remove();
        }
    }

    // Функции для управления динамическими элементами блока 3
    let poiCounter = <?php echo count(json_decode($property['poi_list'] ?? '[]', true) ?: [['type' => '', 'name' => '', 'distance_km' => '', 'travel_time_min' => '', 'transport_method' => '', 'order' => 1]]); ?>;
    let nearbyCounter = <?php echo count(json_decode($property['nearby_list'] ?? '[]', true) ?: [['category' => '', 'name' => '', 'distance' => '', 'direction' => '', 'order' => 1]]); ?>;

    function addPoiItem() {
        const container = document.getElementById('poi-container');
        const newItem = document.createElement('div');
        newItem.className = 'dynamic-item poi-item';
        newItem.setAttribute('data-index', poiCounter);
        
        newItem.innerHTML = `
            <div class="item-header">
                <span class="drag-handle">⋮⋮</span>
                <span class="item-title">Объект ${poiCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removePoiItem(${poiCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-row">
                    <div class="form-group">
                        <label>Тип</label>
                        <select name="poi[${poiCounter}][type]">
                            <option value="">Выберите тип</option>
                            <option value="аэропорт">Аэропорт</option>
                            <option value="ж/д вокзал">Ж/д вокзал</option>
                            <option value="автовокзал">Автовокзал</option>
                            <option value="арена">Арена/стадион</option>
                            <option value="бизнес-центр">Бизнес-центр</option>
                            <option value="торговый центр">Торговый центр</option>
                            <option value="достопримечательность">Достопримечательность</option>
                        </select>
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                    
                    <div class="form-group required">
                        <label>Название</label>
                        <input type="text" name="poi[${poiCounter}][name]" placeholder="Аэропорт Шереметьево" required>
                        <small class="field-hint">Обязательное поле</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Расстояние (км)</label>
                        <input type="number" name="poi[${poiCounter}][distance_km]" step="0.1" min="0" placeholder="15.5">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Время в пути (мин)</label>
                        <input type="number" name="poi[${poiCounter}][travel_time_min]" min="0" placeholder="45">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Способ перемещения</label>
                        <select name="poi[${poiCounter}][transport_method]">
                            <option value="">Не указано</option>
                            <option value="пешком">Пешком</option>
                            <option value="на авто">На авто</option>
                            <option value="общ. транспорт">Общ. транспорт</option>
                            <option value="такси">Такси</option>
                        </select>
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Порядок</label>
                        <input type="number" name="poi[${poiCounter}][order]" min="1" value="${poiCounter + 1}">
                        <small class="field-hint">Порядок отображения</small>
                    </div>
                </div>
                

            </div>
        `;
        
        container.appendChild(newItem);
        poiCounter++;
    }

    function removePoiItem(index) {
        const item = document.querySelector(`[data-index="${index}"].poi-item`);
        if (item) {
            item.remove();
        }
    }

    function addNearbyItem() {
        const container = document.getElementById('nearby-container');
        const newItem = document.createElement('div');
        newItem.className = 'dynamic-item nearby-item';
        newItem.setAttribute('data-index', nearbyCounter);
        
        newItem.innerHTML = `
            <div class="item-header">
                <span class="drag-handle">⋮⋮</span>
                <span class="item-title">Рядом ${nearbyCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removeNearbyItem(${nearbyCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-row">
                    <div class="form-group">
                        <label>Категория</label>
                        <input type="text" name="nearby[${nearbyCounter}][category]" placeholder="кафе, аптека, парковка...">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                    
                    <div class="form-group required">
                        <label>Название</label>
                        <input type="text" name="nearby[${nearbyCounter}][name]" placeholder="Кафе 'У дома'" required>
                        <small class="field-hint">Обязательное поле</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Расстояние</label>
                        <input type="text" name="nearby[${nearbyCounter}][distance]" placeholder="250 м, 0.7 км">
                        <small class="field-hint">Свободный формат</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Направление</label>
                        <input type="text" name="nearby[${nearbyCounter}][direction]" placeholder="с-з, к центру">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Порядок</label>
                        <input type="number" name="nearby[${nearbyCounter}][order]" min="1" value="${nearbyCounter + 1}">
                        <small class="field-hint">Порядок отображения</small>
                    </div>
                    

                </div>
            </div>
        `;
        
        container.appendChild(newItem);
        nearbyCounter++;
    }

    function removeNearbyItem(index) {
        const item = document.querySelector(`[data-index="${index}"].nearby-item`);
        if (item) {
            item.remove();
        }
    }

    // Функции для блока 4 - парковка
    function toggleParkingPricing() {
        const freeCheckbox = document.getElementById('parking_free');
        const pricingSection = document.getElementById('parking-pricing');
        
        if (freeCheckbox && pricingSection) {
            if (freeCheckbox.checked) {
                pricingSection.style.display = 'none';
                // Очищаем поля цен при выборе "бесплатно"
                const hourlyPrice = document.getElementById('parking_hourly_price');
                const dailyPrice = document.getElementById('parking_daily_price');
                if (hourlyPrice) hourlyPrice.value = '';
                if (dailyPrice) dailyPrice.value = '';
            } else {
                pricingSection.style.display = '';
            }
        }
    }

    // Функции для блока 5 - цены и оплата
    function toggleTouristTax() {
        const taxCheckbox = document.getElementById('has_tourist_tax');
        const taxAmountSection = document.getElementById('tourist-tax-amount');
        
        if (taxCheckbox && taxAmountSection) {
            if (taxCheckbox.checked) {
                taxAmountSection.style.display = '';
                // Делаем поле суммы обязательным
                const amountInput = document.getElementById('tourist_tax_amount');
                if (amountInput) {
                    amountInput.setAttribute('required', 'required');
                }
            } else {
                taxAmountSection.style.display = 'none';
                // Убираем обязательность и очищаем поле
                const amountInput = document.getElementById('tourist_tax_amount');
                if (amountInput) {
                    amountInput.removeAttribute('required');
                    amountInput.value = '';
                }
            }
        }
    }

    // Функции для блока 6 - номерной фонд
    let roomCategoryCounter = <?php echo count($room_categories); ?>;

    function addRoomCategory() {
        const container = document.getElementById('room-categories-container');
        const newCategory = document.createElement('div');
        newCategory.className = 'room-category-item dynamic-item';
        newCategory.setAttribute('data-index', roomCategoryCounter);
        
        newCategory.innerHTML = `
            <div class="item-header">
                <span class="drag-handle">⋮⋮</span>
                <span class="item-title">Категория ${roomCategoryCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removeRoomCategory(${roomCategoryCounter})">×</button>
            </div>
            
            <div class="item-content">
                <!-- Основная информация -->
                <div class="form-row">
                    <div class="form-group required">
                        <label>Название категории</label>
                        <input type="text" name="room_categories[${roomCategoryCounter}][name]" placeholder="Стандартный номер" required>
                        <small class="field-hint">Обязательное поле - официальное название</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Этаж/диапазон этажей</label>
                        <input type="text" name="room_categories[${roomCategoryCounter}][floor_range]" placeholder="5 или 5-7">
                        <small class="field-hint">Необязательное поле</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Краткое описание</label>
                    <textarea name="room_categories[${roomCategoryCounter}][description]" rows="2" placeholder="1-2 предложения про ключевые особенности категории..."></textarea>
                    <small class="field-hint">Необязательное поле - ключевые особенности</small>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <div class="checkbox-wrapper">
                            <label class="checkbox-item">
                                <input type="checkbox" name="room_categories[${roomCategoryCounter}][has_balcony]" value="1">
                                <span>Балкон/терраса</span>
                            </label>
                        </div>
                        <small class="field-hint">Наличие балкона или террасы</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Порядок отображения</label>
                        <input type="number" name="room_categories[${roomCategoryCounter}][order]" min="1" value="${roomCategoryCounter + 1}">
                        <small class="field-hint">Порядок в списке</small>
                    </div>
                </div>
                
                <!-- Дополнительные места -->
                <div class="form-subsection">
                    <h6>Раскладное место / доп. кровать / детская кроватка</h6>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Описание</label>
                            <input type="text" name="room_categories[${roomCategoryCounter}][extra_bed_description]" placeholder="раскладной диван, детская кроватка по запросу...">
                            <small class="field-hint">Что доступно</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Стоимость (₽)</label>
                            <input type="number" name="room_categories[${roomCategoryCounter}][extra_bed_price]" step="0.01" min="0" placeholder="500.00">
                            <small class="field-hint">Цена за ночь (если платно)</small>
                        </div>
                    </div>
                </div>
                
                <!-- Оснащение "В номере" -->
                <div class="form-subsection">
                    <h6>Оснащение «В номере»</h6>
                    <div class="form-group">
                        <label>Удобства (через запятую)</label>
                        <textarea name="room_categories[${roomCategoryCounter}][room_amenities]" rows="2" placeholder="кондиционер, отопление, звукоизоляция, шторы блэкаут, сейф, рабочий стол, телефон, мини-бар, холодильник, чайник, кофемашина..."></textarea>
                        <small class="field-hint">Необязательное поле - перечислите через запятую</small>
                    </div>
                </div>
                
                <!-- Оснащение "В ванной" -->
                <div class="form-subsection">
                    <h6>«В ванной»</h6>
                    <div class="form-group">
                        <label>Особенности санузла (через запятую)</label>
                        <textarea name="room_categories[${roomCategoryCounter}][bathroom_amenities]" rows="2" placeholder="душ, ванна, джакузи/гидромассаж, фен, тёплый пол, косметика, халаты, тапочки, биде, косметическое зеркало..."></textarea>
                        <small class="field-hint">Необязательное поле - перечислите через запятую</small>
                    </div>
                </div>
                
                <!-- Медиа -->
                <div class="form-subsection">
                    <h6>Медиа</h6>
                    <div class="form-group">
                        <label>Параметры медиа</label>
                        <textarea name="room_categories[${roomCategoryCounter}][media_info]" rows="2" placeholder="ТВ: 43&quot;, Smart, каналы: кабельные RU/EN, радио: есть..."></textarea>
                        <small class="field-hint">Необязательное поле - свободный формат</small>
                    </div>
                </div>
                
                <!-- Кухня/напитки -->
                <div class="form-subsection">
                    <h6>Кухня/напитки</h6>
                    <div class="form-group">
                        <label>Опции (через запятую)</label>
                        <textarea name="room_categories[${roomCategoryCounter}][kitchen_amenities]" rows="2" placeholder="микроволновка, посуда, варочная панель, чайник, кофемашина..."></textarea>
                        <small class="field-hint">Необязательное поле - если актуально</small>
                    </div>
                </div>
                
                <!-- Безопасность -->
                <div class="form-subsection">
                    <h6>Безопасность</h6>
                    <div class="form-group">
                        <label>Элементы безопасности (через запятую)</label>
                        <textarea name="room_categories[${roomCategoryCounter}][safety_amenities]" rows="2" placeholder="датчики дыма, план эвакуации..."></textarea>
                        <small class="field-hint">Необязательное поле - перечислите через запятую</small>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(newCategory);
        roomCategoryCounter++;
    }

    function removeRoomCategory(index) {
        const item = document.querySelector(`[data-index="${index}"].room-category-item`);
        if (item) {
            item.remove();
        }
    }

    // Функции для блока 7 - питание и F&B
    let outletCounter = <?php echo count(json_decode($property['outlets'] ?? '[]', true) ?: [['name' => '', 'cuisine' => '', 'hours' => '', 'order' => 1]]); ?>;

    function addOutlet() {
        const container = document.getElementById('outlets-container');
        const newOutlet = document.createElement('div');
        newOutlet.className = 'outlet-item dynamic-item';
        newOutlet.setAttribute('data-index', outletCounter);
        
        newOutlet.innerHTML = `
            <div class="item-header">
                <span class="drag-handle">⋮⋮</span>
                <span class="item-title">Точка F&B ${outletCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removeOutlet(${outletCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-row">
                    <div class="form-group required">
                        <label>Название</label>
                        <input type="text" name="outlets[${outletCounter}][name]" placeholder="Ресторан 'Гурман'" required>
                        <small class="field-hint">Обязательное поле - 2-60 символов</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Кухня</label>
                        <input type="text" name="outlets[${outletCounter}][cuisine]" placeholder="европейская, паназиатская, бар/коктейли...">
                        <small class="field-hint">Необязательное поле - тип кухни</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Часы работы</label>
                        <input type="text" name="outlets[${outletCounter}][hours]" placeholder="07:00-23:00 ежедневно">
                        <small class="field-hint">Необязательное поле - свободный формат</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Порядок</label>
                        <input type="number" name="outlets[${outletCounter}][order]" min="1" value="${outletCounter + 1}">
                        <small class="field-hint">Порядок отображения</small>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(newOutlet);
        outletCounter++;
        updateOutletsCount();
    }

    function removeOutlet(index) {
        const item = document.querySelector(`[data-index="${index}"].outlet-item`);
        if (item) {
            item.remove();
            updateOutletsCount();
        }
    }

    function updateOutletsCount() {
        const outlets = document.querySelectorAll('.outlet-item');
        const countField = document.getElementById('outlets_count');
        if (countField) {
            countField.value = outlets.length;
        }
    }

    function toggleBreakfast() {
        const checkbox = document.getElementById('breakfast_available');
        const details = document.getElementById('breakfast-details');
        const typeInput = document.getElementById('breakfast_type');
        
        if (checkbox && details && typeInput) {
            if (checkbox.checked) {
                details.style.display = '';
                typeInput.setAttribute('required', 'required');
            } else {
                details.style.display = 'none';
                typeInput.removeAttribute('required');
                // Очищаем поля завтрака
                typeInput.value = '';
                document.getElementById('breakfast_hours').value = '';
                document.getElementById('breakfast_price_rub').value = '';
                document.getElementById('breakfast_children_policy').value = '';
                document.getElementById('breakfast_notes').value = '';
            }
        }
    }

    function toggleRoomService() {
        const checkbox = document.getElementById('room_service_available');
        const details = document.getElementById('room-service-details');
        
        if (checkbox && details) {
            if (checkbox.checked) {
                details.style.display = '';
            } else {
                details.style.display = 'none';
                // Очищаем поля рум-сервиса
                document.getElementById('room_service_hours').value = '';
                document.getElementById('room_service_notes').value = '';
            }
        }
    }

    function toggleBanquetCatering() {
        const checkbox = document.getElementById('banquet_catering_available');
        const details = document.getElementById('banquet-catering-details');
        
        if (checkbox && details) {
            if (checkbox.checked) {
                details.style.display = '';
            } else {
                details.style.display = 'none';
                // Очищаем поля банкет/кейтеринг
                document.getElementById('banquet_catering_description').value = '';
                document.getElementById('banquet_catering_notes').value = '';
            }
        }
    }

    // Инициализация счетчика точек F&B при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        updateOutletsCount();
    });

    // Функции для блока 8 - услуги и инфраструктура
    let businessVenueCounter = <?php echo count($services['business_areas']['venues'] ?? [['name' => '', 'description' => '', 'capacity' => '']]); ?>;

    function addBusinessVenue() {
        const container = document.getElementById('business-venues-container');
        const newVenue = document.createElement('div');
        newVenue.className = 'venue-item';
        newVenue.setAttribute('data-index', businessVenueCounter);
        
        newVenue.innerHTML = `
            <div class="form-row">
                <div class="form-group">
                    <label>Название зала</label>
                    <input type="text" name="business_venues[${businessVenueCounter}][name]" placeholder="Например: Конференц-зал А">
                    <small class="form-text">Укажите название конференц-зала</small>
                </div>
                <div class="form-group">
                    <label>Описание</label>
                    <input type="text" name="business_venues[${businessVenueCounter}][description]" placeholder="Например: Просторный зал с проектором">
                    <small class="form-text">Краткое описание зала и оборудования</small>
                </div>
                <div class="form-group">
                    <label>Вместимость</label>
                    <input type="number" name="business_venues[${businessVenueCounter}][capacity]" placeholder="50" min="1">
                    <small class="form-text">Количество человек</small>
                </div>
                <button type="button" class="btn btn-sm btn-danger" data-gde-onclick="removeBusinessVenue(${businessVenueCounter})">×</button>
            </div>
        `;
        
        container.appendChild(newVenue);
        businessVenueCounter++;
    }

    function removeBusinessVenue(index) {
        const item = document.querySelector(`[data-index="${index}"].venue-item`);
        if (item) {
            item.remove();
            // Пересчитываем индексы для всех оставшихся элементов
            updateBusinessVenueIndexes();
        }
    }

    function updateBusinessVenueIndexes() {
        const container = document.getElementById('business-venues-container');
        const items = container.querySelectorAll('.venue-item');
        
        items.forEach((item, newIndex) => {
            item.setAttribute('data-index', newIndex);
            
            // Обновляем name атрибуты всех input полей
            const nameInput = item.querySelector('input[name*="[name]"]');
            const descInput = item.querySelector('input[name*="[description]"]');
            const capacityInput = item.querySelector('input[name*="[capacity]"]');
            const removeBtn = item.querySelector('button[data-gde-onclick*="removeBusinessVenue"]');
            
            if (nameInput) nameInput.name = `business_venues[${newIndex}][name]`;
            if (descInput) descInput.name = `business_venues[${newIndex}][description]`;
            if (capacityInput) capacityInput.name = `business_venues[${newIndex}][capacity]`;
            if (removeBtn) removeBtn.setAttribute('data-gde-onclick', `removeBusinessVenue(${newIndex})`);
        });
        
        // Обновляем счетчик
        businessVenueCounter = items.length;
    }

    // Функции для управления динамическими элементами блока 10
    let cancellationCounter = <?php 
        $cancellation_raw_for_counter = json_decode($property['cancellation_prepayment'] ?? '[]', true) ?: [];
        $cancellation_count = 0;
        if (!empty($cancellation_raw_for_counter)) {
            foreach ($cancellation_raw_for_counter as $item) {
                if (isset($item['condition']) || isset($item['type'])) {
                    $cancellation_count++;
                }
            }
        }
        echo max($cancellation_count, 1);
    ?>;

    function addCancellationItem() {
        const container = document.getElementById('cancellation-container');
        const newItem = document.createElement('div');
        newItem.className = 'dynamic-item cancellation-item';
        newItem.setAttribute('data-index', cancellationCounter);
        
        newItem.innerHTML = `
            <div class="item-header">
                <span class="drag-handle">⋮⋮</span>
                <span class="item-title">Условие ${cancellationCounter + 1}</span>
                <button type="button" class="remove-item" data-gde-onclick="removeCancellationItem(${cancellationCounter})">×</button>
            </div>
            
            <div class="item-content">
                <div class="form-group">
                    <label>Условие</label>
                    <textarea name="cancellation[${cancellationCounter}][condition]" rows="2" placeholder="Стандарт: бесплатная отмена за 24 часа до заезда"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Порядок</label>
                    <input type="number" name="cancellation[${cancellationCounter}][order]" min="1" value="${cancellationCounter + 1}">
                </div>
            </div>
        `;
        
        container.appendChild(newItem);
        cancellationCounter++;
    }

    function removeCancellationItem(index) {
        const item = document.querySelector(`[data-index="${index}"].cancellation-item`);
        if (item) {
            item.remove();
        }
    }

    // Инициализация блока 9 (Описание и медиа)
    let galleryManager;
    
    // Глобальная переменная для ID объекта
    window.propertyId = <?php echo $property_id; ?>;
    
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof FilePond === 'undefined') return;
        // Регистрируем плагины FilePond
        FilePond.registerPlugin(
            FilePondPluginImagePreview,
            FilePondPluginFileValidateType,
            FilePondPluginFileValidateSize
        );
        
        // Настройка FilePond
        FilePond.setOptions({
            labelIdle: `
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 48px; margin-bottom: 15px;">📸</div>
                    <div style="font-size: 18px; font-weight: 600; margin-bottom: 8px; color: #333;">
                        Загрузите новые изображения
                    </div>
                    <div style="font-size: 14px; color: #666; margin-bottom: 15px;">
                        Перетащите файлы сюда или <span class="filepond--label-action">выберите файлы</span>
                    </div>
                    <div style="font-size: 12px; color: #999;">
                        Поддерживаются: JPG, PNG, GIF • Максимум 20 файлов
                    </div>
                </div>
            `,
            labelFileProcessing: 'Загрузка...',
            labelFileProcessingComplete: 'Загружено',
            labelFileProcessingError: 'Ошибка загрузки',
            labelButtonRemoveItem: 'Удалить',
            
            // Настройки сервера
            server: {
                process: {
                    url: 'upload-handler.php',
                    method: 'POST',
                    ondata: (formData) => {
                        formData.append('action', 'upload');
                        formData.append('property_id', <?php echo $property_id; ?>);
                        return formData;
                    },
                    onload: (response) => {
                        // FilePond ожидает ID файла в ответе
                        return response;
                    },
                    onerror: (response) => {
                        return response;
                    }
                },
                load: (source, load, error, progress, abort, headers) => {
                    // Загрузка существующего файла по ID
                    fetch(`<?php echo getBasePath(); ?>/get-image.php?id=${source}`, {
                        credentials: 'same-origin'
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Ошибка загрузки');
                        return response.blob();
                    })
                    .then(blob => {
                        load(blob);
                    })
                    .catch(err => {
                        error('Ошибка загрузки файла');
                    });
                }
            },
            
            // Настройки файлов
            acceptedFileTypes: ['image/jpeg', 'image/png', 'image/webp'],
            maxFileSize: '50MB',
            maxFiles: 50,
            allowReorder: true,
            allowMultiple: true,
            
            // Настройки превью
            imagePreviewHeight: 120,
            allowImagePreview: true,
            
            // Простые стили
            stylePanelLayout: 'compact'
        });
        
        // Создаем FilePond
        const pond = FilePond.create(document.querySelector('#property-gallery'));
        
        // Функция для загрузки существующих файлов в FilePond
        function loadFilesToPond() {
            fetch('<?php echo getBasePath(); ?>/get-gallery.php?property_id=<?php echo $property_id; ?>', {
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.images.length > 0) {
                    // Преобразуем изображения в формат FilePond
                    const files = data.images.map(image => ({
                        source: image.id,
                        options: {
                            type: 'local',
                            file: {
                                name: image.original_name,
                                size: 0,
                                type: 'image/jpeg'
                            },
                            metadata: {
                                poster: image.file_path
                            }
                        }
                    }));
                    pond.files = files;
                } else {
                    pond.files = [];
                }
            })
            .catch(error => {
                console.error('Ошибка загрузки существующих файлов:', error);
            });
        }
        
        // НЕ загружаем файлы автоматически - FilePond остается пустым для новых загрузок
        // loadFilesToPond();
        
        // Делаем функцию глобальной для вызова после сохранения
        window.loadFilesToPond = loadFilesToPond;
        

        
        // Обработчики событий FilePond
        pond.on('processfile', (error, file) => {
            if (!error) {
                console.log('Файл успешно загружен:', file);
                // Обновляем галерею после загрузки
                setTimeout(() => {
                    loadExistingImages();
                }, 1000);
            }
        });
        
        pond.on('removefile', (error, file) => {
            if (!error) {
                console.log('Файл удален:', file);
            }
        });
        
        // Обработчик изменения порядка файлов
        pond.on('reorderfiles', (files) => {
            console.log('Порядок файлов изменен:', files);
            // Обновляем порядок в базе данных
            files.forEach((file, index) => {
                if (file.serverId) {
                    // Если файл уже загружен на сервер, обновляем его порядок
                    updateImageOrder(file.serverId, index + 1);
                }
            });
            
            // Обновляем галерею в блоке 1 через небольшую задержку
            setTimeout(() => {
                if (window.loadExistingImages) {
                    window.loadExistingImages();
                }
            }, 500);
        });
        // Функция для обновления порядка изображений
        window.updateImageOrder = function(imageId, newOrder) {
            fetch('<?php echo getBasePath(); ?>/upload-handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update_order&image_id=${imageId}&sort_order=${newOrder}`,
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Обновляем галерею в блоке 1 после изменения сортировки
                    if (window.loadExistingImages) {
                        window.loadExistingImages();
                    }
                } else {
                    console.error('Ошибка обновления порядка:', data.error);
                }
            })
            .catch(error => {
                console.error('Ошибка запроса обновления порядка:', error);
                // Все равно обновляем галерею на случай, если изменение прошло
                if (window.loadExistingImages) {
                    window.loadExistingImages();
                }
            });
        }
        
        // Загрузка существующих изображений
        setTimeout(() => {
            const galleryContainer = document.querySelector('#gallery-content');
            if (galleryContainer) {
                window.galleryContainer = galleryContainer;
                loadExistingImages();
            }
        }, 500);
        
        function loadExistingImages() {
            fetch('<?php echo getBaseUrl(); ?><?php echo getBasePath(); ?>/get-gallery.php?property_id=<?php echo $property_id; ?>', {
                credentials: 'same-origin'
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displaySimpleGallery(data.images);
                        // Обновляем счетчик после загрузки галереи
                        setTimeout(() => {
                            if (window.updateSelectedCount) {
                                window.updateSelectedCount();
                            }
                        }, 100);
                    } else {
                        console.error('Ошибка загрузки галереи:', data.error);
                        const container = window.galleryContainer || document.querySelector('#gallery-content');
                        if (container) {
                            container.innerHTML = `
                                <div style="padding: 10px; background: #f8d7da; border-radius: 5px; color: #721c24; border: 1px solid #f5c6cb;">
                                    <p><strong>❌ Ошибка загрузки галереи:</strong> ${data.error}</p>
                                </div>
                            `;
                        }
                    }
                })
                .catch(error => {
                    console.error('Ошибка загрузки изображений:', error);
                    const container = window.galleryContainer || document.querySelector('#gallery-content');
                    if (container) {
                        container.innerHTML = `
                            <div style="padding: 10px; background: #f8d7da; border-radius: 5px; color: #721c24; border: 1px solid #f5c6cb;">
                                <p><strong>❌ Ошибка сети:</strong> ${gdeEscapeHtml(error.message)}</p>
                            </div>
                        `;
                    }
                });
        }
        
        function displaySimpleGallery(images) {
            let container = window.galleryContainer || document.querySelector('#gallery-content');
            
            if (!container) {
                console.error('Контейнер для галереи не найден');
                return;
            }
            
            if (images.length === 0) {
                container.innerHTML = `
                    <div style="padding: 10px; background: #fff3cd; border-radius: 5px; color: #856404; border: 1px solid #ffeaa7;">
                        <p><em>❌ Изображения не загружены</em></p>
                        <small>Перейдите в блок 9 "Описание и медиа" для загрузки изображений</small>
                    </div>
                `;
                return;
            }
            
            container.innerHTML = `
                <div style="background: #fff; border-radius: 5px; border: 1px solid #dee2e6;">
                    <div style="padding: 10px; border-bottom: 1px solid #dee2e6; background: #f8f9fa;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong>✅ Загружено изображений: ${images.length}</strong>
                            <div>
                                <label style="margin-right: 15px; font-size: 14px;">
                                    <input type="checkbox" id="select-all-images" data-gde-onchange="toggleAllImages(this)" style="margin-right: 5px;"> Выбрать все
                                </label>
                                <button type="button" data-gde-onclick="deleteSelectedImages()" 
                                        style="background: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 12px;">
                                    Удалить выбранные
                                </button>
                                <span id="selected-count" style="margin-left: 10px; color: #666; font-size: 12px;"></span>
                            </div>
                        </div>
                    </div>
                    <div style="padding: 10px;">
                        <div style="margin-bottom: 10px; padding: 8px; background: #e3f2fd; border-radius: 4px; font-size: 12px; color: #1976d2;">
                            💡 <strong>Совет:</strong> Перетаскивайте изображения для изменения порядка
                        </div>
                        <div id="sortable-gallery" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px;">
                            ${images.map((image, index) => `
                                <div class="sortable-item" data-image-id="${image.id}" 
                                     style="position: relative; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; background: #f8f9fa; cursor: move; transition: transform 0.2s, box-shadow 0.2s;">
                                    <label style="position: absolute; top: 2px; left: 2px; background: rgba(255,255,255,0.9); padding: 2px; border-radius: 3px; cursor: pointer; z-index: 10;">
                                        <input type="checkbox" class="image-checkbox" value="${image.id}" data-gde-onchange="updateSelectedCount()" style="margin: 0;">
                                    </label>
                                    <div class="drag-handle" style="position: absolute; top: 2px; right: 25px; z-index: 10; background: rgba(0,0,0,0.7); color: white; padding: 2px 4px; border-radius: 3px; font-size: 10px; cursor: move;" title="Перетащите для изменения порядка">
                                        ⋮⋮
                                    </div>
                                    <img src="${gdeImageUrl(image.file_path)}" alt="${gdeEscapeHtml(image.caption || '')}" 
                                         style="width: 100%; height: 90px; object-fit: cover;" 
                                         data-gde-onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                    <div style="display: none; padding: 20px; text-align: center; color: #666; font-size: 12px;">
                                        ❌ Ошибка загрузки<br>
                                        <small>${image.filename}</small>
                                    </div>
                                    <div style="position: absolute; top: 2px; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.8); color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px; font-weight: bold;">${index + 1}</div>
                                    <button data-gde-onclick="deleteImage(${image.id})" 
                                            style="position: absolute; top: 2px; right: 2px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer; font-size: 14px; line-height: 1; font-weight: bold;" 
                                            title="Удалить изображение">×</button>
                                    <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); color: white; padding: 2px 4px; font-size: 10px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                                        ${image.filename}
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
            
            // Инициализируем drag & drop для сортировки
            initializeSortableGallery();
        }
        
        // Функция для инициализации drag & drop сортировки
        function initializeSortableGallery() {
            const gallery = document.getElementById('sortable-gallery');
            if (!gallery) return;
            
            let draggedElement = null;
            let draggedIndex = null;
            
            // Добавляем обработчики для всех элементов
            const items = gallery.querySelectorAll('.sortable-item');
            items.forEach((item, index) => {
                item.draggable = true;
                item.dataset.originalIndex = index;
                
                item.addEventListener('dragstart', (e) => {
                    draggedElement = item;
                    draggedIndex = index;
                    item.style.opacity = '0.5';
                    e.dataTransfer.effectAllowed = 'move';
                });
                
                item.addEventListener('dragend', (e) => {
                    item.style.opacity = '1';
                    draggedElement = null;
                    draggedIndex = null;
                });
                
                item.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                });
                
                item.addEventListener('dragenter', (e) => {
                    e.preventDefault();
                    if (item !== draggedElement) {
                        item.style.transform = 'scale(1.05)';
                        item.style.boxShadow = '0 4px 8px rgba(0,0,0,0.2)';
                    }
                });
                
                item.addEventListener('dragleave', (e) => {
                    item.style.transform = '';
                    item.style.boxShadow = '';
                });
                
                item.addEventListener('drop', (e) => {
                    e.preventDefault();
                    item.style.transform = '';
                    item.style.boxShadow = '';
                    
                    if (draggedElement && draggedElement !== item) {
                        const currentIndex = Array.from(gallery.children).indexOf(item);
                        
                        // Перемещаем элемент в DOM
                        if (draggedIndex < currentIndex) {
                            gallery.insertBefore(draggedElement, item.nextSibling);
                        } else {
                            gallery.insertBefore(draggedElement, item);
                        }
                        
                        // НЕ обновляем порядок сразу - только при сохранении формы
                        // updateGalleryOrder();
                    }
                });
            });
        }
        
        // Функция для обновления порядка в базе данных
        function updateGalleryOrder() {
            const gallery = document.getElementById('sortable-gallery');
            if (!gallery) return;
            
            const items = gallery.querySelectorAll('.sortable-item');
            const updates = [];
            
            items.forEach((item, index) => {
                const imageId = item.getAttribute('data-image-id');
                const newOrder = index + 1;
                updates.push({id: imageId, order: newOrder});
                console.log(`Обновляем порядок: изображение ${imageId} -> позиция ${newOrder}`);
            });
            
            // Отправляем обновления на сервер напрямую
            updates.forEach(update => {
                console.log(`Отправляем: action=update_order&image_id=${update.id}&sort_order=${update.order}&property_id=<?php echo $property_id; ?>`);
                fetch('<?php echo getBasePath(); ?>/upload-handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=update_order&image_id=${update.id}&sort_order=${update.order}&property_id=<?php echo $property_id; ?>`,
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    console.log(`Ответ сервера для изображения ${update.id}:`, data);
                })
                .catch(error => {
                    console.error(`Ошибка обновления порядка для изображения ${update.id}:`, error);
                });
            });
            
            // Обновляем номера на изображениях
            items.forEach((item, index) => {
                const numberElement = item.querySelector('div[style*="left: 50%"]');
                if (numberElement) {
                    numberElement.textContent = index + 1;
                }
            });
        }
        
        // Функция для сохранения порядка изображений при нажатии кнопки "Сохранить"
        window.saveImageOrder = function() {
            updateGalleryOrder();
        }
        
        // Функция для показа всплывающего уведомления
        window.showSaveNotification = function(blockNumber, message) {
            // Создаем модальное окно
            const modal = document.createElement('div');
            modal.className = 'save-notification-modal';
            modal.innerHTML = `
                <div class="save-notification-content">
                    <div class="save-notification-header">
                        <h3>✅ Успешно сохранено!</h3>
                    </div>
                    <div class="save-notification-body">
                        <p>${message}</p>
                    </div>
                    <div class="save-notification-actions">
                        <button class="btn btn-primary" data-gde-onclick="goToOwnerDashboard()">Вернуться в личный кабинет</button>
                        <button class="btn btn-secondary" data-gde-onclick="closeSaveNotification()">Продолжить редактирование</button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Показываем модальное окно
            setTimeout(() => modal.classList.add('show'), 10);
        }
        
        // Функция для закрытия уведомления
        window.closeSaveNotification = function() {
            const modal = document.querySelector('.save-notification-modal');
            if (modal) {
                modal.classList.remove('show');
                setTimeout(() => modal.remove(), 300);
            }
        }
        
        // Функция для перехода в личный кабинет
        window.goToOwnerDashboard = function() {
            window.location.href = '<?php echo BASE_URL; ?>/owners.php';
        }
        
        // Универсальная функция для сохранения блоков
        window.saveBlock = function(blockNumber) {
            const form = document.querySelector(`#block-${blockNumber} form`);
            if (!form) {
                alert('Ошибка при сохранении блока ' + blockNumber + ': форма не найдена');
                return;
            }
            
            const formData = new FormData(form);
            formData.append('action', `save_block_${blockNumber}`);
            formData.append('ajax', '1');
            
            // Показываем индикатор загрузки
            const saveBtn = document.querySelector(`#block-${blockNumber} .btn-primary`);
            const originalText = saveBtn.textContent;
            saveBtn.textContent = 'Сохранение...';
            saveBtn.disabled = true;
            
            fetch('<?php echo getBasePath(); ?>/property-edit.php?id=<?php echo $property_id; ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.text(); // Сначала получаем как текст
            })
            .then(text => {
                try {
                    const data = JSON.parse(text); // Затем парсим JSON
                    if (data.success) {
                        showSaveNotification(blockNumber, data.message);
                        // Обновляем статус блока
                        updateBlockStatus(blockNumber);
                    } else {
                        alert('Ошибка: ' + (data.message || 'Неизвестная ошибка'));
                    }
                } catch (e) {
                    console.error('Ответ сервера не является JSON:', text);
                    alert('Ошибка сервера: ' + text.substring(0, 200));
                }
            })
            .catch(error => {
                console.error('Ошибка сохранения:', error);
                alert('Ошибка при сохранении блока ' + blockNumber + ': ' + error.message);
            })
            .finally(() => {
                // Восстанавливаем кнопку
                saveBtn.textContent = originalText;
                saveBtn.disabled = false;
            });
        }
        
        // Функция для обновления статуса блока
        window.updateBlockStatus = function(blockNumber) {
            const blockHeader = document.querySelector(`#block-${blockNumber} .block-header h4`);
            if (blockHeader) {
                // Обновляем иконку статуса на "заполнено"
                const statusSpan = blockHeader.querySelector('.block-status');
                if (statusSpan) {
                    statusSpan.innerHTML = '<span class="status-filled">✓</span>';
                }
            }
        }
        
        // Функция для сохранения блока 9
        window.saveBlock9 = function() {
            saveBlock(9);
        }
        
        // Глобальная функция для удаления изображений
        window.deleteImage = function(imageId) {
            if (confirm('Удалить это изображение?')) {
                fetch('<?php echo getBasePath(); ?>/upload-handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=delete&image_id=${imageId}&property_id=<?php echo $property_id; ?>`,
                    credentials: 'same-origin'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.text(); // Сначала получаем как текст
                })
                .then(text => {
                    try {
                        const data = JSON.parse(text); // Затем парсим JSON
                        if (data.success) {
                            loadExistingImages(); // Перезагружаем галерею
                        } else {
                            alert('Ошибка удаления: ' + (data.error || 'Неизвестная ошибка'));
                        }
                    } catch (e) {
                        // Если не удалось распарсить JSON, но статус 200, считаем успешным
                        if (text.includes('success') || text.trim() === '') {
                            loadExistingImages(); // Перезагружаем галерею
                        } else {
                            throw new Error('Неверный формат ответа: ' + text);
                        }
                    }
                })
                .catch(error => {
                    console.error('Ошибка удаления:', error);
                    // Если файлы удаляются, но есть ошибка fetch, все равно обновляем галерею
                    loadExistingImages();
                });
            }
        };
        
        // Функция для переключения всех чекбоксов
        window.toggleAllImages = function(selectAllCheckbox) {
            const checkboxes = document.querySelectorAll('.image-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
            updateSelectedCount();
        };
        
        // Функция для обновления счетчика выбранных изображений
        window.updateSelectedCount = function() {
            const checkboxes = document.querySelectorAll('.image-checkbox');
            const selectedCheckboxes = document.querySelectorAll('.image-checkbox:checked');
            const countElement = document.getElementById('selected-count');
            const selectAllCheckbox = document.getElementById('select-all-images');
            
            if (countElement) {
                if (selectedCheckboxes.length > 0) {
                    countElement.textContent = `Выбрано: ${selectedCheckboxes.length}`;
                } else {
                    countElement.textContent = '';
                }
            }
            
            // Обновляем состояние чекбокса "Выбрать все"
            if (selectAllCheckbox) {
                if (selectedCheckboxes.length === 0) {
                    selectAllCheckbox.indeterminate = false;
                    selectAllCheckbox.checked = false;
                } else if (selectedCheckboxes.length === checkboxes.length) {
                    selectAllCheckbox.indeterminate = false;
                    selectAllCheckbox.checked = true;
                } else {
                    selectAllCheckbox.indeterminate = true;
                }
            }
        };
        
        // Функция для удаления выбранных изображений
        window.deleteSelectedImages = function() {
            const selectedCheckboxes = document.querySelectorAll('.image-checkbox:checked');
            
            if (selectedCheckboxes.length === 0) {
                alert('Выберите изображения для удаления');
                return;
            }
            
            if (!confirm(`Удалить ${selectedCheckboxes.length} изображений?`)) {
                return;
            }
            
            const imageIds = Array.from(selectedCheckboxes).map(cb => cb.value);
            
            fetch('<?php echo getBasePath(); ?>/upload-handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=bulk_delete&property_id=<?php echo $property_id; ?>&${imageIds.map(id => `image_ids[]=${id}`).join('&')}`,
                credentials: 'same-origin'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.text();
            })
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        alert(data.message || `Удалено изображений: ${data.deleted_count}`);
                        loadExistingImages(); // Перезагружаем галерею
                    } else {
                        alert('Ошибка удаления: ' + (data.error || 'Неизвестная ошибка'));
                    }
                } catch (e) {
                    // Если не удалось распарсить JSON, но статус 200, считаем успешным
                    if (text.includes('success') || text.trim() === '') {
                        alert('Изображения удалены');
                        loadExistingImages();
                    } else {
                        throw new Error('Неверный формат ответа: ' + text);
                    }
                }
            })
            .catch(error => {
                console.error('Ошибка удаления:', error);
                // Если файлы удаляются, но есть ошибка fetch, все равно обновляем галерею
                loadExistingImages();
            });
        };
    });
    </script>
    
    <!-- Подключение FilePond -->
    
    
    
    
    
    
    
    <style>
    /* Стили для FilePond */
    .filepond--root {
        margin-bottom: 20px;
        max-height: 1200px;
        min-height: 400px;
        font-family: inherit;
        overflow: visible;
    }
    
    .filepond--drop-label {
        color: #4c4e53;
        font-size: 16px;
        min-height: 440px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .filepond--label-action {
        color: #007bff;
        text-decoration: underline;
    }
    
    .filepond--panel-root {
        border-radius: 12px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px dashed #007bff;
        min-height: 440px;
        transition: all 0.3s ease;
    }
    
    .filepond--panel-root:hover {
        border-color: #0056b3;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,123,255,0.15);
    }
    
    .filepond--list {
        max-height: 700px;
        overflow-y: auto;
        margin-bottom: 15px;
    }
    
    .filepond--item {
        width: calc(50% - 0.5em);
        margin-bottom: 0.5em;
    }
    
    @media (min-width: 768px) {
        .filepond--item {
            width: calc(33.33% - 0.5em);
        }
    }
    
    @media (min-width: 1024px) {
        .filepond--item {
            width: calc(25% - 0.5em);
        }
    }
    
    .filepond--item-panel {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        height: 120px;
    }
    
    .filepond--image-preview {
        border-radius: 8px;
    }
    
    .filepond--image-preview-wrapper {
        height: 120px;
    }
    
    .filepond-info {
        font-size: 14px;
        color: #6c757d;
    }
    
    .filepond-info ul {
        list-style-type: disc;
    }
    
    .filepond-info li {
        margin-bottom: 5px;
    }
    
    /* Отступы для кнопок блока 9 */
    .block-actions {
        margin-top: 30px;
        padding: 20px;
        border-top: 2px solid #e9ecef;
        background: #f8f9fa;
        border-radius: 0 0 12px 12px;
        clear: both;
        position: relative;
        z-index: 100;
        display: flex;
        gap: 15px;
        justify-content: center;
        align-items: center;
    }
    
    .block-actions .btn {
        min-width: 150px;
        padding: 12px 24px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    /* Стили для модального окна уведомлений */
    .save-notification-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .save-notification-modal.show {
        opacity: 1;
        visibility: visible;
    }
    
    .save-notification-content {
        background: white;
        border-radius: 12px;
        padding: 0;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }
    
    .save-notification-modal.show .save-notification-content {
        transform: scale(1);
    }
    
    .save-notification-header {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 20px;
        border-radius: 12px 12px 0 0;
        text-align: center;
    }
    
    .save-notification-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
    }
    
    .save-notification-body {
        padding: 25px;
        text-align: center;
    }
    
    .save-notification-body p {
        margin: 0;
        font-size: 16px;
        color: #333;
        line-height: 1.5;
    }
    
    .save-notification-actions {
        padding: 20px 25px 25px;
        display: flex;
        gap: 15px;
        justify-content: center;
    }
    
    .save-notification-actions .btn {
        min-width: 180px;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    /* Стили для блока 8 - конференц-залы */
    .venue-item {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        position: relative;
    }

    .venue-item .form-row {
        display: flex;
        gap: 10px;
        align-items: end;
    }

    .venue-item .form-group {
        flex: 1;
    }

    .venue-item .btn-danger {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .venue-item .btn-danger:hover {
        background: #c82333;
        transform: scale(1.1);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-1px);
    }

    #business-venues-container {
        margin-bottom: 15px;
    }

    /* Стили для лейблов и подсказок в конференц-залах */
    .venue-item label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 4px;
        font-size: 13px;
    }

    .venue-item .form-text {
        display: block;
        color: #6c757d;
        font-size: 11px;
        margin-top: 2px;
        line-height: 1.3;
    }

    .venue-item input {
        margin-bottom: 2px;
    }
    
    /* Стили для карты */
    #property-map {
        width: 100% !important;
        height: 400px !important;
        min-height: 400px !important;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        z-index: 1;
        display: block !important;
    }
    
    .map-container {
        width: 100% !important;
        height: 400px !important;
        margin: 10px 0;
        padding: 0;
        display: block !important;
    }
    </style>
    
    <!-- Подключение скриптов для блока 9 -->
    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static" src="<?php echo BASE_URL; ?>/js/simple-editor.js"></script>
    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static" src="<?php echo BASE_URL; ?>/js/block9-validation.js"></script>
    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static" src="<?php echo BASE_URL; ?>/js/block-completion.js"></script>
<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static" src="/js/property-edit-ui.js?v=20261108-4"></script>
    
    <!-- Leaflet CSS и JS для карты -->
    
    
    
    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
    // Инициализация карты
    let propertyMap = null;
    let propertyMarker = null;
    
    function initializeMap() {
        const demoMap=document.getElementById('property-map');if(demoMap)demoMap.textContent='Демонстрационная карта: адрес и координаты вымышлены.';return;
        if (propertyMap) {
            propertyMap.remove();
        }
        
        // Получаем координаты объекта из PHP
        const propertyLat = <?php echo $property['latitude'] ? $property['latitude'] : 'null'; ?>;
        const propertyLon = <?php echo $property['longitude'] ? $property['longitude'] : 'null'; ?>;
        
        // Определяем центр карты и зум
        let mapCenter, mapZoom;
        if (propertyLat && propertyLon) {
            mapCenter = [propertyLat, propertyLon];
            mapZoom = 16; // Более детальный зум для конкретного адреса
        } else {
            // Центр по умолчанию - Москва
            mapCenter = [55.7558, 37.6176];
            mapZoom = 10;
        }
        
        // Создаем карту
        propertyMap = L.map('property-map', {
            center: mapCenter,
            zoom: mapZoom,
            zoomControl: true
        });
        
        // Добавляем слой OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(propertyMap);
        
        // Добавляем маркер, если есть координаты
        if (propertyLat && propertyLon) {
            propertyMarker = L.marker([propertyLat, propertyLon]).addTo(propertyMap)
                .bindPopup(`<b><?php echo htmlspecialchars($property['name']); ?></b><br><?php echo htmlspecialchars($property['address_street'] . ', ' . $property['address_house']); ?>`)
                .openPopup();
                
            // Показываем информацию о координатах
            const coordinatesInfo = document.getElementById('coordinates-info');
            const coordinatesDisplay = document.getElementById('coordinates-display');
            if (coordinatesInfo && coordinatesDisplay) {
                coordinatesDisplay.textContent = `${propertyLat.toFixed(6)}, ${propertyLon.toFixed(6)}`;
                coordinatesInfo.style.display = 'block';
            }
        }
        
        // Принудительно обновляем размер карты
        setTimeout(() => {
            propertyMap.invalidateSize();
        }, 500);
    }
    
    function updateMapFromAddress() {
        // Ищем поля по name атрибуту, так как id может отличаться
        const countryField = document.querySelector('input[name="country"]') || document.getElementById('country');
        const cityField = document.querySelector('input[name="city"]') || document.getElementById('city');
        const streetField = document.querySelector('input[name="street"]') || document.getElementById('street');
        const buildingField = document.querySelector('input[name="building"]') || document.getElementById('building');
        
        const country = countryField?.value || '';
        const city = cityField?.value || '';
        const street = streetField?.value || '';
        const building = buildingField?.value || '';
        
        console.log('Address fields:', {country, city, street, building});
        
        if (!city && !street) {
            console.log('No city or street provided');
            return;
        }
        
        // Формируем адрес для геокодирования
        let address = '';
        if (country) address += country + ', ';
        if (city) address += city + ', ';
        if (street) address += street + ', ';
        if (building) address += building;
        
        console.log('Geocoding address:', address.trim());
        
        if (address.trim()) {
            geocodeAddress(address.trim());
        }
    }
    
    function geocodeAddress(address) {
        if (!propertyMap) {
            console.log('Map not initialized');
            return;
        }
        
        console.log('Starting geocoding for:', address);
        
        // Используем Nominatim API для геокодирования
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}&limit=1&countrycodes=ru`;
        
        fetch(url)
            .then(response => {
                console.log('Geocoding response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Geocoding data:', data);
                if (data && data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    
                    console.log('Found coordinates:', lat, lon);
                    
                    // Центрируем карту на найденном адресе
                    propertyMap.setView([lat, lon], 16);
                    
                    // Удаляем старый маркер
                    if (propertyMarker) {
                        propertyMap.removeLayer(propertyMarker);
                    }
                    
                    // Добавляем новый маркер
                    propertyMarker = L.marker([lat, lon]).addTo(propertyMap)
                        .bindPopup(`<b>${address}</b><br>Координаты: ${lat.toFixed(6)}, ${lon.toFixed(6)}`)
                        .openPopup();
                        
                    console.log('Marker added successfully');
                } else {
                    console.log('No geocoding results found');
                }
            })
            .catch(error => {
                console.error('Ошибка геокодирования:', error);
            });
    }
    
    // Инициализируем карту при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        // Ждем немного, чтобы блок был открыт
        setTimeout(() => {
            if (document.getElementById('property-map')) {
                initializeMap();
            }
        }, 1000);
    });
    
    // Обновляем карту при изменении полей адреса
    document.addEventListener('DOMContentLoaded', function() {
        const addressFieldNames = ['country', 'city', 'street', 'building'];
        addressFieldNames.forEach(fieldName => {
            // Ищем поля по name атрибуту
            const field = document.querySelector(`input[name="${fieldName}"]`) || document.getElementById(fieldName);
            if (field) {
                field.addEventListener('blur', updateMapFromAddress);
                field.addEventListener('change', updateMapFromAddress);
            }
        });
    });
    
    // Переопределяем функцию toggleBlock для инициализации карты при открытии блока 3
    const originalToggleBlock = window.toggleBlock;
    window.toggleBlock = function(blockNumber) {
        originalToggleBlock(blockNumber);
        
        if (blockNumber === 3) {
            // Ждем анимацию открытия блока
            setTimeout(() => {
                console.log('Block 3 opened, initializing map...');
                initializeMap();
            }, 500);
        }
    };
    
    // Также инициализируем карту если блок 3 уже открыт
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            const block3Content = document.querySelector('#block-3-content');
            if (block3Content && block3Content.style.display !== 'none') {
                console.log('Block 3 already open, initializing map...');
                initializeMap();
            }
        }, 1000);
    });
    
    // Функция для автоматического обновления координат
    // Функция updateCoordinates удалена - координаты теперь обновляются автоматически при сохранении блока 3
    </script>
<?php require __DIR__.'/../includes/footer.php'; ?>
