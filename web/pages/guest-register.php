<?php
require_once __DIR__ . '/../includes/security.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';

$page_title = 'Регистрация гостя — ГдеОстаться.ру';
$success_message = '';
$error_message = '';

// Обработка формы регистрации
if ($_POST && isset($_POST['register_guest'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $citizenship = trim($_POST['citizenship'] ?? '');
    $passport_series = trim($_POST['passport_series'] ?? '');
    $passport_number = trim($_POST['passport_number'] ?? '');
    $birth_date = trim($_POST['birth_date'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');
    
    // Валидация
    $errors = [];
    $birth_date_db = null;
    
    if (empty($first_name)) $errors[] = 'Укажите имя';
    if (empty($last_name)) $errors[] = 'Укажите фамилию';
    if (empty($email)) $errors[] = 'Укажите email';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email';
    if (empty($phone)) $errors[] = 'Укажите телефон';
    if (empty($citizenship)) $errors[] = 'Укажите гражданство';
    if (empty($passport_series)) $errors[] = 'Укажите серию паспорта';
    if (empty($passport_number)) $errors[] = 'Укажите номер паспорта';
    if (empty($birth_date)) {
        $errors[] = 'Укажите дату рождения';
    } else {
        // Проверяем формат даты дд.мм.гггг
        if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $birth_date)) {
            $errors[] = 'Неверный формат даты рождения. Используйте дд.мм.гггг';
        } else {
            // Проверяем корректность даты
            $date_parts = explode('.', $birth_date);
            $day = (int)$date_parts[0];
            $month = (int)$date_parts[1];
            $year = (int)$date_parts[2];
            
            if (!checkdate($month, $day, $year)) {
                $errors[] = 'Некорректная дата рождения';
            } else {
                // Преобразуем в формат для базы данных (YYYY-MM-DD)
                $birth_date_db = sprintf('%04d-%02d-%02d', $year, $month, $day);
                
                // Проверяем возраст (должен быть больше 18 лет)
                $birth_timestamp = strtotime($birth_date_db);
                $age = floor((time() - $birth_timestamp) / (365.25 * 24 * 3600));
                if ($age < 18) {
                    $errors[] = 'Возраст должен быть не менее 18 лет';
                }
            }
        }
    }
    if (empty($password)) $errors[] = 'Укажите пароль';
    if (strlen($password) < 6) $errors[] = 'Пароль должен содержать минимум 6 символов';
    if ($password !== $password_confirm) $errors[] = 'Пароли не совпадают';
    
    // Проверка уникальности email
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM guests WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Пользователь с таким email уже зарегистрирован';
        }
    }
    
    if (empty($errors)) {
        // Регистрация гостя
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO guests (first_name, last_name, middle_name, email, phone, citizenship, 
                               passport_series, passport_number, birth_date, password_hash) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([
            $first_name, $last_name, $middle_name, $email, $phone, $citizenship,
            $passport_series, $passport_number, $birth_date_db, $password_hash
        ])) {
            $success_message = 'Регистрация успешно завершена! Теперь вы можете войти в свой аккаунт.';
            
            // Очищаем поля формы
            $first_name = $last_name = $middle_name = $email = $phone = $citizenship = '';
            $passport_series = $passport_number = $birth_date = '';
        } else {
            $error_message = 'Ошибка при регистрации. Попробуйте еще раз.';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>

<?php include dirname(__DIR__) . '/includes/header.php'; ?>

<main class="main">
    <div class="container">
        <div style="max-width: 600px; margin: 40px auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            
            <!-- Заголовок -->
            <div style="text-align: center; margin-bottom: 40px;">
                <h1 style="font-size: 2.5rem; color: #2d3748; margin-bottom: 10px;">
                    👤 Регистрация гостя
                </h1>
                <p style="color: #718096; font-size: 1.1rem;">
                    Создайте личный кабинет для удобного бронирования жилья
                </p>
            </div>

            <!-- Сообщения -->
            <?php if ($success_message): ?>
                <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #38a169;">
                    ✅ <?php echo $success_message; ?>
                    <div style="margin-top: 15px;">
                        <a href="<?php echo BASE_URL; ?>/login" style="background: #38a169; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            Войти в аккаунт
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div style="background: #fed7d7; color: #742a2a; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #e53e3e;">
                    ❌ <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Форма регистрации -->
            <form method="POST" style="display: <?php echo $success_message ? 'none' : 'block'; ?>;">
                <input type="hidden" name="register_guest" value="1">
                
                <!-- ФИО -->
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #2d3748; margin-bottom: 20px; font-size: 1.3rem;">📝 Личные данные</h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Фамилия *</label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name ?? ''); ?>" required
                                   style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                                   data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Имя *</label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name ?? ''); ?>" required
                                   style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                                   data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Отчество</label>
                        <input type="text" name="middle_name" value="<?php echo htmlspecialchars($middle_name ?? ''); ?>"
                               style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                               data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Дата рождения *</label>
                        <input type="text" name="birth_date" value="<?php echo htmlspecialchars($birth_date ?? ''); ?>" required
                               placeholder="дд.мм.гггг" pattern="\d{2}\.\d{2}\.\d{4}" maxlength="10"
                               style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                               data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'"
                               data-gde-oninput="formatDateInput(this)">
                        <small style="color: #718096; font-size: 0.9rem;">Формат: дд.мм.гггг (например, 15.05.1990)</small>
                    </div>
                </div>

                <!-- Контакты -->
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #2d3748; margin-bottom: 20px; font-size: 1.3rem;">📞 Контактная информация</h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required
                               style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                               data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Телефон *</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required
                               placeholder="+7 (999) 123-45-67"
                               style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                               data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                </div>

                <!-- Документы -->
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #2d3748; margin-bottom: 20px; font-size: 1.3rem;">🆔 Документы</h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Гражданство *</label>
                        <input type="text" name="citizenship" value="<?php echo htmlspecialchars($citizenship ?? ''); ?>" required
                               placeholder="Российская Федерация"
                               style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                               data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Серия паспорта *</label>
                            <input type="text" name="passport_series" value="<?php echo htmlspecialchars($passport_series ?? ''); ?>" required
                                   placeholder="1234" maxlength="4"
                                   style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                                   data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Номер паспорта *</label>
                            <input type="text" name="passport_number" value="<?php echo htmlspecialchars($passport_number ?? ''); ?>" required
                                   placeholder="567890" maxlength="6"
                                   style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                                   data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                    </div>
                </div>

                <!-- Пароль -->
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #2d3748; margin-bottom: 20px; font-size: 1.3rem;">🔒 Безопасность</h3>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Пароль *</label>
                        <input type="password" name="password" required minlength="6"
                               style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                               data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                        <small style="color: #718096;">Минимум 6 символов</small>
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Подтвердите пароль *</label>
                        <input type="password" name="password_confirm" required minlength="6"
                               style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s ease;"
                               data-gde-onfocus="this.style.borderColor='#667eea'" data-gde-onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                </div>

                <!-- Кнопка регистрации -->
                <button type="submit" 
                        style="width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border: none; border-radius: 10px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);"
                        data-gde-onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.6)'"
                        data-gde-onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)'">
                    🚀 Зарегистрироваться
                </button>
            </form>

            <!-- Ссылка на вход -->
            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                <p style="color: #718096;">
                    Уже есть аккаунт? 
                    <a href="<?php echo BASE_URL; ?>/login" style="color: #667eea; text-decoration: none; font-weight: 600;">
                        Войти
                    </a>
                </p>
            </div>
        </div>
    </div>
</main>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
function formatDateInput(input) {
    let value = input.value.replace(/\D/g, ''); // Удаляем все нецифровые символы
    
    if (value.length >= 2) {
        value = value.substring(0, 2) + '.' + value.substring(2);
    }
    if (value.length >= 5) {
        value = value.substring(0, 5) + '.' + value.substring(5, 9);
    }
    
    input.value = value;
}
</script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
