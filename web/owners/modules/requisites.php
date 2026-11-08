<?php
require_once __DIR__ . '/../../includes/security.php';
require_once dirname(dirname(__DIR__)) . '/includes/config.php';

// Проверяем авторизацию владельца
if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
    http_response_code(403);
    echo gde_json(['error' => 'Доступ запрещен']);
    exit;
}

$owner_id = $_SESSION['owner_id'];
$pdo = getDBConnection();

// Обработка сохранения реквизитов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inn = trim($_POST['inn'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    
    $errors = [];
    
    // Валидация ИНН
    if (empty($inn)) {
        $errors[] = 'ИНН обязателен для заполнения';
    } elseif (!preg_match('/^\d{12}$/', $inn)) {
        $errors[] = 'ИНН должен содержать ровно 12 цифр';
    } else {
        // Проверяем уникальность ИНН
        $stmt = $pdo->prepare("SELECT id FROM owners WHERE inn = ? AND id != ?");
        $stmt->execute([$inn, $owner_id]);
        if ($stmt->fetch()) {
            $errors[] = 'Данный ИНН уже используется другим владельцем';
        }
    }
    
    // Валидация названия организации
    if (empty($company_name)) {
        $errors[] = 'Название организации обязательно для заполнения';
    } elseif (mb_strlen($company_name) < 3) {
        $errors[] = 'Название организации должно содержать минимум 3 символа';
    } elseif (mb_strlen($company_name) > 255) {
        $errors[] = 'Название организации не должно превышать 255 символов';
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE owners SET inn = ?, company_name = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$inn, $company_name, $owner_id]);
            
            echo gde_json(['success' => true, 'message' => 'Реквизиты успешно обновлены']);
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                $errors[] = 'Данный ИНН уже используется другим владельцем';
            } else {
                $errors[] = 'Ошибка сохранения данных';
            }
        }
    }
    
    echo gde_json(['success' => false, 'errors' => $errors]);
    exit;
}

// Получаем текущие данные владельца
$stmt = $pdo->prepare("SELECT inn, company_name FROM owners WHERE id = ?");
$stmt->execute([$owner_id]);
$owner_data = $stmt->fetch();
?>

<div class="module-header">
    <h2>📋 Реквизиты</h2>
    <p>Управление реквизитами организации</p>
</div>

<div class="requisites-content">
    <div class="requisites-form-container">
        <form id="requisites-form" class="requisites-form">
            <div class="form-group">
                <label for="inn">ИНН организации <span class="required">*</span></label>
                <input type="text" 
                       id="inn" 
                       name="inn" 
                       value="<?php echo htmlspecialchars($owner_data['inn'] ?? ''); ?>"
                       placeholder="Введите 12-значный ИНН"
                       maxlength="12"
                       pattern="\d{12}"
                       required>
                <div class="field-help">ИНН должен содержать ровно 12 цифр</div>
            </div>
            
            <div class="form-group">
                <label for="company_name">Название организации <span class="required">*</span></label>
                <input type="text" 
                       id="company_name" 
                       name="company_name" 
                       value="<?php echo htmlspecialchars($owner_data['company_name'] ?? ''); ?>"
                       placeholder="Введите полное название организации"
                       maxlength="255"
                       required>
                <div class="field-help">Полное юридическое название организации</div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    💾 Сохранить реквизиты
                </button>
            </div>
        </form>
    </div>
    
    <div class="requisites-info">
        <div class="info-card">
            <h3>📝 Важная информация</h3>
            <ul>
                <li><strong>ИНН</strong> - уникальный идентификационный номер налогоплательщика</li>
                <li><strong>Название организации</strong> - полное юридическое наименование</li>
                <li>Данные используются для формирования документов и отчетности</li>
                <li>ИНН должен быть уникальным в системе</li>
            </ul>
        </div>
        
        <div class="info-card">
            <h3>🔒 Безопасность</h3>
            <ul>
                <li>Все данные надежно защищены</li>
                <li>Информация используется только для внутренних нужд</li>
                <li>Доступ к реквизитам имеете только вы</li>
            </ul>
        </div>
    </div>
</div>

<style>
.requisites-content {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 30px;
    margin-top: 20px;
}

.requisites-form-container {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.requisites-form .form-group {
    margin-bottom: 25px;
}

.requisites-form label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #374151;
}

.required {
    color: #ef4444;
}

.requisites-form input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.2s;
}

.requisites-form input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.field-help {
    font-size: 14px;
    color: #6b7280;
    margin-top: 5px;
}

.form-actions {
    margin-top: 30px;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    transform: translateY(-1px);
}

.requisites-info {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.info-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.info-card h3 {
    margin: 0 0 15px 0;
    color: #374151;
    font-size: 18px;
}

.info-card ul {
    margin: 0;
    padding-left: 20px;
}

.info-card li {
    margin-bottom: 8px;
    color: #6b7280;
    line-height: 1.5;
}

@media (max-width: 768px) {
    .requisites-content {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}

/* Уведомления */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    z-index: 1000;
    transform: translateX(400px);
    transition: transform 0.3s ease;
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    background: linear-gradient(135deg, #10b981, #059669);
}

.notification.error {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}
</style>
