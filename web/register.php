<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/config.php';

$error = '';
$success = '';

// Если уже авторизован, перенаправляем
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    header('Location: /admin/');
    exit;
}

if (isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in']) {
    header('Location: /owners.php');
    exit;
}

if (isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in']) {
    header('Location: /guest-dashboard');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_type = $_POST['user_type'] ?? '';
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Валидация
    if (empty($user_type)) {
        $error = 'Выберите тип аккаунта';
    } elseif (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'Пожалуйста, заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email адрес';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } else {
        try {
            $pdo = getDBConnection();
            
            if ($user_type === 'owner') {
                // Регистрация владельца
                $stmt = $pdo->prepare("SELECT id FROM owners WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Владелец с таким email уже существует';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO owners (first_name, last_name, middle_name, email, phone, password, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())");
                    $stmt->execute([$first_name, $last_name, $middle_name, $email, $phone, md5($password)]);
                    $success = 'Регистрация владельца успешно завершена! Теперь вы можете войти в систему.';
                }
            } elseif ($user_type === 'guest') {
                // Регистрация гостя
                $stmt = $pdo->prepare("SELECT id FROM guests WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Гость с таким email уже существует';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO guests (first_name, last_name, middle_name, email, phone, password_hash, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, NOW())");
                    $stmt->execute([$first_name, $last_name, $middle_name, $email, $phone, md5($password)]);
                    $success = 'Регистрация гостя успешно завершена! Теперь вы можете войти в систему.';
                }
            } else {
                $error = 'Неверный тип аккаунта';
            }
        } catch (PDOException $e) {
            $error = 'Ошибка при регистрации. Попробуйте позже.';
        }
    }
}

$page_title = 'Регистрация - ГдеОстаться.ру';
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="modern-auth-section">
        <div class="auth-background">
            <div class="auth-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
        </div>
        
        <div class="container">
            <div class="modern-auth-container">
                <div class="modern-auth-card">
                    <div class="auth-header">
                        <div class="auth-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 14C8.13401 14 5 17.134 5 21H19C19 17.134 15.866 14 12 14Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h1>Создать аккаунт</h1>
                        <p>Присоединяйтесь к нашему сообществу</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="modern-alert modern-alert-error">
                            <div class="alert-icon">⚠️</div>
                            <div class="alert-content">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="modern-alert modern-alert-success">
                            <div class="alert-icon">✅</div>
                            <div class="alert-content">
                                <?php echo htmlspecialchars($success); ?>
                                <div class="success-actions">
                                    <a href="<?php echo BASE_URL; ?>/login" class="modern-btn modern-btn-primary">Войти в систему</a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>

                    <form method="POST" class="modern-auth-form" id="registerForm">
                        <!-- Тип аккаунта -->
                        <div class="form-section">
                            <label class="section-label">Выберите тип аккаунта</label>
                            <div class="account-type-grid">
                                <label class="account-type-card">
                                    <input type="radio" name="user_type" value="owner" <?php echo (($_POST['user_type'] ?? '') === 'owner') ? 'checked' : ''; ?>>
                                    <div class="card-content">
                                        <div class="card-icon">🏠</div>
                                        <div class="card-info">
                                            <h3>Владелец</h3>
                                            <p>Размещайте и управляйте объектами недвижимости</p>
                                        </div>
                                    </div>
                                    <div class="card-check">✓</div>
                                </label>
                                
                                <label class="account-type-card">
                                    <input type="radio" name="user_type" value="guest" <?php echo (($_POST['user_type'] ?? '') === 'guest') ? 'checked' : ''; ?>>
                                    <div class="card-content">
                                        <div class="card-icon">🧳</div>
                                        <div class="card-info">
                                            <h3>Гость</h3>
                                            <p>Бронируйте жилье для отдыха и командировок</p>
                                        </div>
                                    </div>
                                    <div class="card-check">✓</div>
                                </label>
                            </div>
                        </div>

                        <!-- Личные данные -->
                        <div class="form-section">
                            <label class="section-label">Личные данные</label>
                            <div class="form-grid">
                                <div class="form-field">
                                    <label for="first_name">Имя *</label>
                                    <div class="input-wrapper">
                                        <input type="text" id="first_name" name="first_name" required
                                               value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>"
                                               placeholder="Введите ваше имя">
                                        <div class="input-icon">👤</div>
                                        <div class="validation-message"></div>
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label for="last_name">Фамилия *</label>
                                    <div class="input-wrapper">
                                        <input type="text" id="last_name" name="last_name" required
                                               value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>"
                                               placeholder="Введите вашу фамилию">
                                        <div class="input-icon">👤</div>
                                        <div class="validation-message"></div>
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label for="middle_name">Отчество</label>
                                    <div class="input-wrapper">
                                        <input type="text" id="middle_name" name="middle_name"
                                               value="<?php echo htmlspecialchars($_POST['middle_name'] ?? ''); ?>"
                                               placeholder="Введите ваше отчество (необязательно)">
                                        <div class="input-icon">👤</div>
                                        <div class="validation-message"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Контактная информация -->
                        <div class="form-section">
                            <label class="section-label">Контактная информация</label>
                            <div class="form-grid-2">
                                <div class="form-field">
                                    <label for="email">Email адрес *</label>
                                    <div class="input-wrapper">
                                        <input type="email" id="email" name="email" required
                                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                               placeholder="example@mail.com">
                                        <div class="input-icon">📧</div>
                                        <div class="validation-message"></div>
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label for="phone">Номер телефона *</label>
                                    <div class="input-wrapper">
                                        <input type="tel" id="phone" name="phone" required
                                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                               placeholder="+7 (999) 123-45-67">
                                        <div class="input-icon">📱</div>
                                        <div class="validation-message"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Безопасность -->
                        <div class="form-section">
                            <label class="section-label">Безопасность</label>
                            <div class="form-grid-2">
                                <div class="form-field">
                                    <label for="password">Пароль *</label>
                                    <div class="input-wrapper">
                                        <input type="password" id="password" name="password" required
                                               placeholder="Минимум 6 символов">
                                        <div class="input-icon">🔒</div>
                                        <button type="button" class="password-toggle" data-gde-onclick="togglePassword('password')">👁️</button>
                                        <div class="validation-message"></div>
                                    </div>
                                    <div class="password-strength">
                                        <div class="strength-bar">
                                            <div class="strength-fill"></div>
                                        </div>
                                        <div class="strength-text">Введите пароль</div>
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label for="confirm_password">Подтвердите пароль *</label>
                                    <div class="input-wrapper">
                                        <input type="password" id="confirm_password" name="confirm_password" required
                                               placeholder="Повторите пароль">
                                        <div class="input-icon">🔒</div>
                                        <button type="button" class="password-toggle" data-gde-onclick="togglePassword('confirm_password')">👁️</button>
                                        <div class="validation-message"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="modern-btn modern-btn-primary modern-btn-full">
                            <span class="btn-text">Создать аккаунт</span>
                            <div class="btn-loader"></div>
                        </button>
                    </form>

                    <?php endif; ?>

                    <div class="auth-footer">
                        <p>Уже есть аккаунт? <a href="<?php echo BASE_URL; ?>/login">Войти в систему</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* ===== СОВРЕМЕННАЯ ФОРМА РЕГИСТРАЦИИ ===== */
.modern-auth-section {
    min-height: calc(100vh - 200px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 0;
    background: #f8fafc;
}

.modern-auth-container {
    width: 100%;
    max-width: 1160px;
    margin: 0 auto;
    padding: 0 20px;
}

.modern-auth-card {
    background: white;
    border-radius: 12px;
    padding: 40px 60px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.auth-header {
    text-align: center;
    margin-bottom: 40px;
}

.auth-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border-radius: 12px;
    margin-bottom: 16px;
    color: white;
}

.auth-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 8px;
}

.auth-header p {
    font-size: 16px;
    color: #6b7280;
}

/* Современные алерты */
.modern-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid;
}

.modern-alert-error {
    background: #fee2e2;
    border-color: #fecaca;
    color: #991b1b;
}

.modern-alert-success {
    background: #d1fae5;
    border-color: #a7f3d0;
    color: #065f46;
}

.alert-icon {
    font-size: 20px;
    flex-shrink: 0;
}

.alert-content {
    flex: 1;
}

.success-actions {
    margin-top: 12px;
}

/* Форма */
.modern-auth-form {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.form-section {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.section-label {
    font-size: 16px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}

/* Выбор типа аккаунта */
.account-type-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.account-type-card {
    position: relative;
    display: block;
    padding: 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
}

.account-type-card:hover {
    border-color: #3b82f6;
    background: #f8fafc;
}

.account-type-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.account-type-card input[type="radio"]:checked + .card-content {
    color: #3b82f6;
}

.account-type-card:has(input[type="radio"]:checked) {
    border-color: #3b82f6;
    background: #f0f9ff;
}

.account-type-card:has(input[type="radio"]:checked) .card-check {
    opacity: 1;
    transform: scale(1);
}

.card-content {
    display: flex;
    align-items: center;
    gap: 16px;
}

.card-icon {
    font-size: 32px;
    flex-shrink: 0;
}

.card-info h3 {
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 4px;
}

.card-info p {
    font-size: 14px;
    color: #6b7280;
    line-height: 1.4;
}

.card-check {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 20px;
    height: 20px;
    background: #3b82f6;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    opacity: 0;
    transform: scale(0);
    transition: all 0.3s ease;
}

/* Сетка полей */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 20px;
}

.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-field label {
    font-size: 14px;
    font-weight: 500;
    color: #374151;
}

.input-wrapper {
    position: relative;
}

.input-wrapper input {
    width: 100%;
    padding: 12px 40px 12px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: white;
}

.input-wrapper input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.input-wrapper input.valid {
    border-color: #10b981;
}

.input-wrapper input.invalid {
    border-color: #ef4444;
}

.input-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    color: #9ca3af;
    pointer-events: none;
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    font-size: 16px;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: background 0.2s ease;
}

.password-toggle:hover {
    background: rgba(0, 0, 0, 0.05);
}

.validation-message {
    font-size: 12px;
    color: #ef4444;
    margin-top: 4px;
    min-height: 16px;
}

/* Индикатор силы пароля */
.password-strength {
    margin-top: 8px;
}

.strength-bar {
    height: 4px;
    background: #e5e7eb;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 4px;
}

.strength-fill {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength-text {
    font-size: 12px;
    color: #6b7280;
}

/* Кнопки */
.modern-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 16px 24px;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.modern-btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.modern-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

.modern-btn-full {
    width: 100%;
}

.btn-loader {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    display: none;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.modern-btn.loading .btn-text {
    opacity: 0;
}

.modern-btn.loading .btn-loader {
    display: block;
}

/* Футер */
.auth-footer {
    text-align: center;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #e5e7eb;
}

.auth-footer p {
    color: #6b7280;
    margin: 0;
}

.auth-footer a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
}

.auth-footer a:hover {
    text-decoration: underline;
}

/* Адаптивность */
@media (max-width: 1200px) {
    .modern-auth-container {
        max-width: 900px;
    }
    
    .form-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 768px) {
    .modern-auth-card {
        padding: 30px 40px;
        margin: 20px;
    }
    
    .account-type-grid {
        grid-template-columns: 1fr;
    }
    
    .form-grid, .form-grid-2 {
        grid-template-columns: 1fr;
    }
    
    .auth-header h1 {
        font-size: 24px;
    }
    
    .section-label {
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .modern-auth-section {
        padding: 30px 0;
    }
    
    .modern-auth-card {
        padding: 20px;
        margin: 10px;
    }
    
    .auth-icon {
        width: 50px;
        height: 50px;
    }
    
    .auth-header h1 {
        font-size: 22px;
    }
}
</style>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
// Функция переключения видимости пароля
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const button = field.nextElementSibling.nextElementSibling;
    
    if (field.type === 'password') {
        field.type = 'text';
        button.textContent = '🙈';
    } else {
        field.type = 'password';
        button.textContent = '👁️';
    }
}

// Маска для телефона
function formatPhone(input) {
    // Получаем только цифры
    let value = input.value.replace(/\D/g, '');
    
    // Если начинается с 8, заменяем на 7
    if (value.startsWith('8')) {
        value = '7' + value.slice(1);
    }
    
    let result = '';
    
    if (value.length > 0) {
        if (value.startsWith('7')) {
            // Российский номер +7 (XXX) XXX-XX-XX
            result = '+7';
            if (value.length > 1) {
                result += ' (' + value.substring(1, 4);
            }
            if (value.length >= 4) {
                result += ') ' + value.substring(4, 7);
            }
            if (value.length >= 7) {
                result += '-' + value.substring(7, 9);
            }
            if (value.length >= 9) {
                result += '-' + value.substring(9, 11);
            }
        } else {
            // Другие номера
            result = value.substring(0, 11);
        }
    }
    
    input.value = result;
}

// Проверка email в реальном времени
function validateEmail(email) {
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return emailRegex.test(email);
}

// Проверка телефона
function validatePhone(phone) {
    const cleanPhone = phone.replace(/\D/g, '');
    return cleanPhone.length >= 10 && cleanPhone.length <= 11;
}

// Проверка имени (только буквы и дефисы)
function validateName(name) {
    const nameRegex = /^[а-яёА-ЯЁa-zA-Z\-\s]+$/;
    return nameRegex.test(name) && name.length >= 2;
}

// Валидация в реальном времени
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    const inputs = form.querySelectorAll('input');
    
    // Настройка масок и валидации для каждого поля
    inputs.forEach(input => {
        // Маска для телефона
        if (input.type === 'tel') {
            input.addEventListener('input', function(e) {
                formatPhone(this);
                validateField(this);
            });
        }
        
        // Валидация имен
        if (input.name === 'first_name' || input.name === 'last_name' || input.name === 'middle_name') {
            input.addEventListener('input', function() {
                // Убираем цифры и спецсимволы кроме дефиса
                this.value = this.value.replace(/[^а-яёА-ЯЁa-zA-Z\-\s]/g, '');
                validateField(this);
            });
        }
        
        // Валидация email
        if (input.type === 'email') {
            input.addEventListener('input', function() {
                // Убираем пробелы и приводим к нижнему регистру
                this.value = this.value.replace(/\s/g, '').toLowerCase();
                validateField(this);
            });
        }
        
        // Общая валидация при потере фокуса
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
    
    // Проверка силы пароля
    const passwordField = document.getElementById('password');
    if (passwordField) {
        passwordField.addEventListener('input', function() {
            checkPasswordStrength(this.value);
            validateField(this);
        });
    }
    
    // Проверка совпадения паролей
    const confirmPasswordField = document.getElementById('confirm_password');
    if (confirmPasswordField) {
        confirmPasswordField.addEventListener('input', function() {
            checkPasswordMatch();
        });
        
        // Также проверяем при изменении основного пароля
        if (passwordField) {
            passwordField.addEventListener('input', function() {
                if (confirmPasswordField.value) {
                    checkPasswordMatch();
                }
            });
        }
    }
    
    // Валидация формы перед отправкой
    form.addEventListener('submit', function(e) {
        let isValid = true;
        const requiredInputs = form.querySelectorAll('input[required]');
        
        requiredInputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        // Проверяем выбор типа аккаунта
        const userTypeSelected = form.querySelector('input[name="user_type"]:checked');
        if (!userTypeSelected) {
            alert('Пожалуйста, выберите тип аккаунта');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            return false;
        }
        
        // Анимация отправки формы
        const submitBtn = form.querySelector('.modern-btn-primary');
        submitBtn.classList.add('loading');
    });
});

function validateField(field) {
    const wrapper = field.closest('.input-wrapper');
    const message = wrapper ? wrapper.querySelector('.validation-message') : null;
    
    // Сброс состояния
    field.classList.remove('valid', 'invalid');
    if (message) message.textContent = '';
    
    // Проверка обязательных полей
    if (field.value.trim() === '' && field.required) {
        field.classList.add('invalid');
        if (message) message.textContent = 'Это поле обязательно для заполнения';
        return false;
    }
    
    // Если поле пустое и не обязательное, считаем валидным
    if (field.value.trim() === '' && !field.required) {
        return true;
    }
    
    // Валидация имен
    if (field.name === 'first_name' || field.name === 'last_name') {
        if (!validateName(field.value)) {
            field.classList.add('invalid');
            if (message) message.textContent = 'Имя должно содержать только буквы (минимум 2 символа)';
            return false;
        }
    }
    
    // Валидация отчества (необязательное, но если заполнено - проверяем)
    if (field.name === 'middle_name' && field.value.trim() !== '') {
        if (!validateName(field.value)) {
            field.classList.add('invalid');
            if (message) message.textContent = 'Отчество должно содержать только буквы';
            return false;
        }
    }
    
    // Валидация email
    if (field.type === 'email') {
        if (!validateEmail(field.value)) {
            field.classList.add('invalid');
            if (message) message.textContent = 'Введите корректный email адрес';
            return false;
        }
    }
    
    // Валидация телефона
    if (field.type === 'tel') {
        if (!validatePhone(field.value)) {
            field.classList.add('invalid');
            if (message) message.textContent = 'Введите корректный номер телефона';
            return false;
        }
    }
    
    // Валидация пароля
    if (field.type === 'password' && field.id === 'password') {
        if (field.value.length < 6) {
            field.classList.add('invalid');
            if (message) message.textContent = 'Пароль должен содержать минимум 6 символов';
            return false;
        }
    }
    
    field.classList.add('valid');
    return true;
}

function checkPasswordStrength(password) {
    const strengthBar = document.querySelector('.strength-fill');
    const strengthText = document.querySelector('.strength-text');
    
    let strength = 0;
    let text = 'Слабый пароль';
    let color = '#ef4444';
    
    if (password.length >= 6) strength += 1;
    if (password.match(/[a-z]/)) strength += 1;
    if (password.match(/[A-Z]/)) strength += 1;
    if (password.match(/[0-9]/)) strength += 1;
    if (password.match(/[^a-zA-Z0-9]/)) strength += 1;
    
    switch (strength) {
        case 0:
        case 1:
            text = 'Очень слабый';
            color = '#ef4444';
            break;
        case 2:
            text = 'Слабый';
            color = '#f59e0b';
            break;
        case 3:
            text = 'Средний';
            color = '#eab308';
            break;
        case 4:
            text = 'Хороший';
            color = '#22c55e';
            break;
        case 5:
            text = 'Отличный';
            color = '#10b981';
            break;
    }
    
    strengthBar.style.width = (strength * 20) + '%';
    strengthBar.style.background = color;
    strengthText.textContent = text;
    strengthText.style.color = color;
}

function checkPasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const confirmField = document.getElementById('confirm_password');
    const message = confirmField.closest('.input-wrapper').querySelector('.validation-message');
    
    confirmField.classList.remove('valid', 'invalid');
    message.textContent = '';
    
    if (confirmPassword === '') return;
    
    if (password !== confirmPassword) {
        confirmField.classList.add('invalid');
        message.textContent = 'Пароли не совпадают';
        return false;
    }
    
    confirmField.classList.add('valid');
    return true;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
