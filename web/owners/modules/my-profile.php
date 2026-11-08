<?php
require_once __DIR__ . '/../../includes/security.php';
require_once dirname(dirname(__DIR__)) . '/includes/config.php';

// Проверяем авторизацию
if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
    echo '<div class="alert alert-danger">Доступ запрещен</div>';
    exit;
}

$owner_id = $_SESSION['owner_id'];
$pdo = getDBConnection();

// Получаем данные владельца
$stmt = $pdo->prepare("SELECT * FROM owners WHERE id = ?");
$stmt->execute([$owner_id]);
$owner = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$owner) {
    echo '<div class="alert alert-danger">Владелец не найден</div>';
    exit;
}
?>

<div class="profile-container">
    <div class="profile-header">
        <h2>👤 Мой профиль</h2>
        <div id="notification-area"></div>
    </div>
    
    <form id="profile-form" method="POST">
        <!-- Блок: Личная информация -->
        <div class="profile-card">
            <div class="card-header">
                <h3>👤 Личная информация</h3>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">Имя *</label>
                        <input type="text" id="first_name" name="first_name" required
                               value="<?php echo htmlspecialchars($owner['first_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Фамилия *</label>
                        <input type="text" id="last_name" name="last_name" required
                               value="<?php echo htmlspecialchars($owner['last_name'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="middle_name">Отчество</label>
                    <input type="text" id="middle_name" name="middle_name"
                           value="<?php echo htmlspecialchars($owner['middle_name'] ?? ''); ?>">
                </div>
            </div>
        </div>
        
        <!-- Блок: Контактная информация -->
        <div class="profile-card">
            <div class="card-header">
                <h3>📞 Контактная информация</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="email">Электронная почта *</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($owner['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон *</label>
                    <input type="text" id="phone" name="phone" required
                           value="<?php echo htmlspecialchars($owner['phone'] ?? ''); ?>"
                           placeholder="+7 (999) 999-99-99">
                </div>
                
                <div class="form-group">
                    <label for="company_name">Название компании *</label>
                    <input type="text" id="company_name" name="company_name" required
                           value="<?php echo htmlspecialchars($owner['company_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="inn">ИНН организации *</label>
                    <input type="text" id="inn" name="inn" required
                           value="<?php echo htmlspecialchars($owner['inn'] ?? ''); ?>"
                           placeholder="123456789012" maxlength="12">
                </div>
            </div>
        </div>
        
        <!-- Блок: Информация об аккаунте -->
        <div class="profile-card">
            <div class="card-header">
                <h3>ℹ️ Информация об аккаунте</h3>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-label">Статус аккаунта</div>
                        <div class="info-value">
                            <?php 
                            $status = $owner['status'] ?? 'pending';
                            $statusText = [
                                'active' => 'Активный',
                                'pending' => 'На модерации', 
                                'blocked' => 'Заблокирован'
                            ];
                            $statusClass = [
                                'active' => 'status-active',
                                'pending' => 'status-pending',
                                'blocked' => 'status-blocked'
                            ];
                            ?>
                            <span class="status-badge <?php echo $statusClass[$status]; ?>">
                                <?php echo $statusText[$status]; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-label">Верификация</div>
                        <div class="info-value">
                            <?php $verified = $owner['is_verified'] ?? 0; ?>
                            <span class="verification-badge <?php echo $verified ? 'verified' : 'not-verified'; ?>">
                                <?php echo $verified ? '✅ Верифицирован' : '❌ Не верифицирован'; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-label">Дата регистрации</div>
                        <div class="info-value">
                            <?php 
                            $created = $owner['created_at'] ?? date('Y-m-d H:i:s');
                            echo date('d.m.Y в H:i', strtotime($created));
                            ?>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-label">Последнее обновление</div>
                        <div class="info-value">
                            <?php 
                            $updated = $owner['updated_at'] ?? $owner['created_at'] ?? date('Y-m-d H:i:s');
                            echo date('d.m.Y в H:i', strtotime($updated));
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Блок: Действия для профиля -->
        <div class="profile-card">
            <div class="card-body">
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Сохранить профиль</button>
                    <button type="button" id="reset-btn" class="btn btn-secondary">🔄 Отменить изменения</button>
                </div>
            </div>
        </div>
    </form>
    
    <!-- Отдельная форма для смены пароля -->
    <div class="profile-card">
        <div class="card-header">
            <h3>🔒 Смена пароля</h3>
        </div>
        <div class="card-body">
            <form id="password-form" method="POST">
                <div class="form-group">
                    <label for="current_password">Текущий пароль *</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">Новый пароль *</label>
                    <input type="password" id="new_password" name="new_password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Подтвердите пароль *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-warning">🔒 Изменить пароль</button>
                    <button type="button" id="clear-password-btn" class="btn btn-secondary">🗑️ Очистить поля</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.profile-container {
    width: 100%;
    padding: 20px;
    margin: 0;
    background: #f8f9fa;
    min-height: 100vh;
    box-sizing: border-box;
}

.profile-header {
    background: white;
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.profile-header h2 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 28px;
    font-weight: 700;
}

.profile-card {
    background: white;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
    overflow: hidden;
    transition: all 0.3s ease;
}

.profile-card:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 20px 25px;
    border-bottom: 1px solid #e9ecef;
}

.card-header h3 {
    margin: 0;
    color: #333;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-body {
    padding: 25px;
}

.form-row {
    display: flex;
    gap: 20px;
    width: 100%;
}

.form-group {
    margin-bottom: 20px;
    flex: 1;
    width: 100%;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
    background: white;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
    background: #f8f9ff;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    width: 100%;
}

.info-card {
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.info-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #007bff, #28a745, #ffc107, #dc3545);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

.info-card:hover::before {
    opacity: 1;
}

.info-label {
    font-size: 12px;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
    margin-bottom: 8px;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 14px;
    font-weight: 500;
    color: #333;
}

.status-badge, .verification-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-active {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-blocked {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.verified {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.not-verified {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin: 0;
    padding: 0;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    box-shadow: 0 4px 15px rgba(0,123,255,0.3);
}

.btn-secondary {
    background: linear-gradient(135deg, #6c757d, #545b62);
    color: white;
    box-shadow: 0 4px 15px rgba(108,117,125,0.3);
}

.btn-success {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    color: white;
    box-shadow: 0 4px 15px rgba(40,167,69,0.3);
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #212529;
    box-shadow: 0 4px 15px rgba(255,193,7,0.3);
    font-weight: 700;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.btn:active {
    transform: translateY(0);
}

.notification {
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 4px;
    font-weight: 500;
}

.notification.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.notification.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.notification.info {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn {
        width: 100%;
    }
}
</style>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">(() => {
const profileRoot = document.querySelector('.profile-container');
if (!profileRoot) return;

// Функция показа всплывающих уведомлений
window.showNotification = function(message, type = 'info') {
    // Создаем контейнер для уведомлений если его нет
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            max-width: 350px;
            pointer-events: none;
        `;
        document.body.appendChild(container);
    }
    
    // Создаем уведомление
    const toast = document.createElement('div');
    toast.style.cssText = `
        margin-bottom: 10px;
        padding: 16px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        transform: translateX(400px);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        pointer-events: auto;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        min-height: 50px;
        display: flex;
        align-items: center;
        gap: 12px;
    `;
    
    // Определяем цвета и иконки для разных типов
    const styles = {
        success: {
            bg: 'linear-gradient(135deg, #28a745, #20c997)',
            color: '#ffffff',
            icon: '✅',
            border: '1px solid rgba(255,255,255,0.2)'
        },
        error: {
            bg: 'linear-gradient(135deg, #dc3545, #e74c3c)',
            color: '#ffffff', 
            icon: '❌',
            border: '1px solid rgba(255,255,255,0.2)'
        },
        info: {
            bg: 'linear-gradient(135deg, #17a2b8, #3498db)',
            color: '#ffffff',
            icon: 'ℹ️',
            border: '1px solid rgba(255,255,255,0.2)'
        },
        warning: {
            bg: 'linear-gradient(135deg, #ffc107, #f39c12)',
            color: '#212529',
            icon: '⚠️',
            border: '1px solid rgba(0,0,0,0.1)'
        }
    };
    
    const style = styles[type] || styles.info;
    
    toast.style.background = style.bg;
    toast.style.color = style.color;
    toast.style.border = style.border;
    
    // Добавляем содержимое
    toast.innerHTML = `
        <span style="font-size: 18px; flex-shrink: 0;">${style.icon}</span>
        <span style="flex: 1; line-height: 1.4;">${message}</span>
        <span style="font-size: 12px; opacity: 0.8; flex-shrink: 0;">×</span>
    `;
    
    // Добавляем анимированную полоску прогресса
    const progressBar = document.createElement('div');
    progressBar.style.cssText = `
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        background: rgba(255,255,255,0.3);
        width: 100%;
        transform-origin: left;
        animation: progressShrink 4s linear forwards;
    `;
    toast.appendChild(progressBar);
    
    // Добавляем CSS анимацию для прогресс-бара
    if (!document.getElementById('toast-styles')) {
        const styleSheet = document.createElement('style');
        styleSheet.id = 'toast-styles';
        styleSheet.textContent = `
            @keyframes progressShrink {
                from { transform: scaleX(1); }
                to { transform: scaleX(0); }
            }
            @keyframes toastShake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(styleSheet);
    }
    
    container.appendChild(toast);
    
    // Анимация появления
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
        toast.style.opacity = '1';
    }, 50);
    
    // Функция удаления
    const removeToast = () => {
        toast.style.transform = 'translateX(400px)';
        toast.style.opacity = '0';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 400);
    };
    
    // Автоматическое скрытие через 4 секунды
    const autoHide = setTimeout(removeToast, 4000);
    
    // Скрытие по клику
    toast.addEventListener('click', () => {
        clearTimeout(autoHide);
        removeToast();
    });
    
    // Эффект при наведении - останавливаем таймер
    toast.addEventListener('mouseenter', () => {
        clearTimeout(autoHide);
        progressBar.style.animationPlayState = 'paused';
    });
    
    // При уходе мыши - быстро скрываем
    toast.addEventListener('mouseleave', () => {
        setTimeout(removeToast, 500);
    });
    
    return toast;
};

// Маска для телефона
window.initPhoneMask = function() {
    const phoneInput = document.getElementById('phone');
    if (!phoneInput) return;
    
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        
        if (value.startsWith('8')) {
            value = '7' + value.slice(1);
        }
        if (value.startsWith('7')) {
            value = value.slice(1);
        }
        
        if (value.length > 10) {
            value = value.slice(0, 10);
        }
        
        let formatted = '+7';
        if (value.length > 0) {
            formatted += ' (' + value.slice(0, 3);
            if (value.length > 3) {
                formatted += ') ' + value.slice(3, 6);
                if (value.length > 6) {
                    formatted += '-' + value.slice(6, 8);
                    if (value.length > 8) {
                        formatted += '-' + value.slice(8, 10);
                    }
                }
            }
        }
        
        e.target.value = formatted;
    });
    
    phoneInput.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && e.target.value === '+7') {
            e.preventDefault();
        }
    });
    
    // Устанавливаем начальное значение
    if (!phoneInput.value || phoneInput.value === '') {
        phoneInput.value = '+7';
    }
};

// Маска для email
window.initEmailMask = function() {
    const emailInput = document.getElementById('email');
    if (!emailInput) return;
    
    emailInput.addEventListener('input', function(e) {
        // Удаляем недопустимые символы
        let value = e.target.value.replace(/[^a-zA-Z0-9@._-]/g, '');
        e.target.value = value;
    });
};

window.saveProfile = function() {
    const form = document.getElementById('profile-form');
    if (!form) return;
    
    const formData = new FormData(form);
    
    // Показываем уведомление о начале сохранения
    showNotification('Сохранение профиля...', 'info');
    
    fetch('/owners/modules/save-profile.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(text => {
        if (!form.isConnected) return;
        try {
            const data = JSON.parse(text);
            if (data.success) {
                showNotification(data.success, 'success');
            } else if (data.error) {
                showNotification(data.error, 'error');
            } else {
                showNotification('Неизвестный ответ сервера', 'warning');
            }
        } catch (e) {
            showNotification('Ошибка обработки ответа сервера: ' + text.substring(0, 100), 'error');
        }
    })
    .catch(error => {
        if (!form.isConnected) return;
        showNotification('Ошибка соединения: ' + error.message, 'error');
    });
};

window.changePassword = function() {
    const form = document.getElementById('password-form');
    if (!form) return;
    
    const formData = new FormData(form);
    formData.append('change_password', '1');
    
    // Показываем уведомление о начале смены пароля
    showNotification('Изменение пароля...', 'info');
    
    fetch('/owners/modules/save-profile.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(text => {
        if (!form.isConnected) return;
        try {
            const data = JSON.parse(text);
            if (data.success) {
                showNotification(data.success, 'success');
                // Очищаем поля пароля
                document.getElementById('current_password').value = '';
                document.getElementById('new_password').value = '';
                document.getElementById('confirm_password').value = '';
            } else if (data.error) {
                showNotification(data.error, 'error');
            } else {
                showNotification('Неизвестный ответ сервера', 'warning');
            }
        } catch (e) {
            showNotification('Ошибка обработки ответа сервера: ' + text.substring(0, 100), 'error');
        }
    })
    .catch(error => {
        if (!form.isConnected) return;
        showNotification('Ошибка соединения: ' + error.message, 'error');
    });
};

// Инициализация при загрузке
setTimeout(function() {
    if (!profileRoot.isConnected) return;
    // Инициализируем маски
    initPhoneMask();
    initEmailMask();
    
    // Обработчик основной формы профиля
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveProfile();
        });
    }
    
    // Обработчик формы смены пароля
    const passwordForm = document.getElementById('password-form');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Проверяем совпадение паролей
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword !== confirmPassword) {
                showNotification('Пароли не совпадают!', 'error');
                return;
            }
            
            if (newPassword.length < 6) {
                showNotification('Пароль должен содержать минимум 6 символов!', 'error');
                return;
            }
            
            changePassword();
        });
    }
    
    // Кнопка сброса профиля
    const resetBtn = document.getElementById('reset-btn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if (confirm('Отменить все изменения в профиле?')) {
                location.reload();
            }
        });
    }
    
    // Кнопка очистки полей пароля
    const clearPasswordBtn = document.getElementById('clear-password-btn');
    if (clearPasswordBtn) {
        clearPasswordBtn.addEventListener('click', function() {
            document.getElementById('current_password').value = '';
            document.getElementById('new_password').value = '';
            document.getElementById('confirm_password').value = '';
            showNotification('Поля пароля очищены', 'info');
        });
    }
    

}, 500);

})();
</script>
