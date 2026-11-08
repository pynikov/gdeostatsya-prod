<?php
require_once __DIR__ . '/../includes/security.php';
require_once dirname(__DIR__) . '/includes/config.php';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Валидация
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($password)) {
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
            
            // Проверяем, не существует ли уже пользователь с таким email
            $stmt = $pdo->prepare("SELECT id FROM owners WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Пользователь с таким email уже существует';
            } else {
                // Создаем нового владельца
                $stmt = $pdo->prepare("INSERT INTO owners (first_name, last_name, email, phone, password, status, created_at) VALUES (?, ?, ?, ?, ?, 'active', NOW())");
                $stmt->execute([$first_name, $last_name, $email, $phone, md5($password)]);
                
                $success = 'Регистрация успешно завершена! Теперь вы можете войти в систему.';
                
                // Очищаем поля формы
                $first_name = $last_name = $email = $phone = '';
            }
        } catch (PDOException $e) {
            $error = 'Ошибка при регистрации: ' . 'Ошибка обработки данных';
        }
    }
}

$page_title = 'Регистрация владельца - ГдеОстаться.ру';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    
    
    
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="<?php echo BASE_URL; ?>/" style="text-decoration: none; color: inherit;">Где<span class="logo-accent">О</span>статься<span class="logo-dot">•</span>ру</a></h1>
                </div>
                <div class="header-right">
                    <nav class="nav">
                        <a href="<?php echo BASE_URL; ?>/" class="nav-link">Главная</a>
                        <a href="<?php echo BASE_URL; ?>/about" class="nav-link">О компании</a>
                        <a href="<?php echo BASE_URL; ?>/catalog" class="nav-link">Каталог</a>
                        <a href="<?php echo BASE_URL; ?>/owners.php" class="nav-link">Владельцам</a>
                        <a href="<?php echo BASE_URL; ?>/clients.php" class="nav-link">Клиентам</a>
                        <a href="<?php echo BASE_URL; ?>/agents.php" class="nav-link">Агентам</a>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="auth-section">
            <div class="container">
                <div class="auth-container">
                    <div class="auth-card">
                        <h1>Регистрация владельца</h1>
                        <p>Создайте аккаунт для размещения своих объектов</p>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="auth-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">Имя *</label>
                                    <input type="text" id="first_name" name="first_name" required 
                                           value="<?php echo htmlspecialchars($first_name ?? ''); ?>"
                                           placeholder="Введите ваше имя">
                                </div>
                                
                                <div class="form-group">
                                    <label for="last_name">Фамилия *</label>
                                    <input type="text" id="last_name" name="last_name" required 
                                           value="<?php echo htmlspecialchars($last_name ?? ''); ?>"
                                           placeholder="Введите вашу фамилию">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                       placeholder="Введите ваш email">
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Телефон *</label>
                                <input type="tel" id="phone" name="phone" required 
                                       value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                                       placeholder="+7 (999) 123-45-67">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="password">Пароль *</label>
                                    <input type="password" id="password" name="password" required 
                                           placeholder="Минимум 6 символов">
                                </div>
                                
                                <div class="form-group">
                                    <label for="confirm_password">Подтвердите пароль *</label>
                                    <input type="password" id="confirm_password" name="confirm_password" required 
                                           placeholder="Повторите пароль">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" required>
                                    <span class="checkmark"></span>
                                    Я согласен с <a href="<?php echo BASE_URL; ?>/terms.php" target="_blank">условиями использования</a> и <a href="<?php echo BASE_URL; ?>/privacy.php" target="_blank">политикой конфиденциальности</a>
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-full">Зарегистрироваться</button>
                        </form>
                        
                        <div class="auth-links">
                            <p>Уже есть аккаунт? <a href="<?php echo BASE_URL; ?>/login.php">Войти в систему</a></p>
                        </div>
                        
                        <div class="registration-info">
                            <h3>Преимущества регистрации:</h3>
                            <ul>
                                <li>✓ Размещение неограниченного количества объектов</li>
                                <li>✓ Управление бронированиями и календарем</li>
                                <li>✓ Статистика и аналитика доходов</li>
                                <li>✓ Прямая связь с гостями</li>
                                <li>✓ Техническая поддержка 24/7</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include dirname(__DIR__) . '/includes/footer.php'; ?>
</body>
</html>
