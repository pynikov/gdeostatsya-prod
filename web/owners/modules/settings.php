<?php
require_once __DIR__ . '/../../includes/security.php';
require_once dirname(dirname(__DIR__)) . '/includes/config.php';

// Проверяем авторизацию
if (!isset($_SESSION['owner_logged_in']) || !$_SESSION['owner_logged_in']) {
    http_response_code(403);
    echo '<div class="error">Доступ запрещен</div>';
    exit;
}
?>

<div class="settings-module">
    <div class="module-header">
        <h2>⚙️ Настройки</h2>
        <p>Настройки аккаунта и отображения</p>
    </div>
    
    <div class="settings-content">
        <!-- Настройки пагинации -->
        <div class="settings-section">
            <div class="section-header">
                <h3>📄 Отображение данных</h3>
                <p>Настройте количество элементов на странице</p>
            </div>
            
            <form id="ownerPaginationForm" class="settings-form">
                <div class="form-group">
                    <label for="ownerPaginationLimit">Заявок на бронирование на странице:</label>
                    <select id="ownerPaginationLimit" name="pagination_limit">
                        <option value="5">5 заявок</option>
                        <option value="10">10 заявок</option>
                        <option value="15">15 заявок</option>
                        <option value="20">20 заявок</option>
                        <option value="25">25 заявок</option>
                        <option value="50">50 заявок</option>
                    </select>
                    <small>Применяется к списку заявок на бронирование</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Сохранить настройки</button>
                    <button type="button" class="btn btn-secondary" data-gde-onclick="resetOwnerSettings()">🔄 Сбросить</button>
                </div>
            </form>
            
            <div id="ownerSettingsMessage" class="message" style="display: none;"></div>
        </div>
        
        <!-- Другие настройки -->
        <div class="settings-section">
            <div class="section-header">
                <h3>🔒 Безопасность</h3>
                <p>Управление паролем и безопасностью аккаунта</p>
            </div>
            
            <div class="placeholder-actions">
                <button class="btn btn-outline" disabled>Изменить пароль</button>
                <button class="btn btn-outline" disabled>Настройки безопасности</button>
            </div>
        </div>
        
        <div class="settings-section">
            <div class="section-header">
                <h3>📧 Уведомления</h3>
                <p>Настройки получения уведомлений</p>
            </div>
            
            <div class="placeholder-actions">
                <button class="btn btn-outline" disabled>Настроить уведомления</button>
            </div>
        </div>
        
        <div class="settings-section coming-soon-section">
            <div class="coming-soon">
                <strong>🚧 В разработке</strong><br>
                Дополнительные настройки будут доступны в следующих обновлениях
            </div>
        </div>
    </div>
</div>

<style>
.settings-module {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.module-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
}

.module-header h2 {
    margin: 0 0 5px 0;
    font-size: 24px;
}

.module-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.settings-content {
    padding: 20px;
}

.settings-section {
    margin-bottom: 30px;
    padding: 20px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
}

.settings-section:last-child {
    margin-bottom: 0;
}

.section-header h3 {
    margin: 0 0 5px 0;
    color: #2d3748;
    font-size: 18px;
}

.section-header p {
    margin: 0 0 20px 0;
    color: #718096;
    font-size: 14px;
}

.settings-form .form-group {
    margin-bottom: 20px;
}

.settings-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #2d3748;
}

.settings-form select {
    width: 100%;
    max-width: 300px;
    padding: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    background: white;
}

.settings-form select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.25);
}

.settings-form small {
    display: block;
    margin-top: 5px;
    color: #718096;
    font-size: 12px;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: #5a67d8;
}

.btn-secondary {
    background: #718096;
    color: white;
}

.btn-secondary:hover:not(:disabled) {
    background: #4a5568;
}

.btn-outline {
    background: transparent;
    color: #718096;
    border: 1px solid #e2e8f0;
}

.btn-outline:hover:not(:disabled) {
    background: #f7fafc;
    border-color: #cbd5e0;
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.placeholder-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.message {
    padding: 10px 15px;
    border-radius: 6px;
    margin-top: 15px;
}

.message.success {
    background: #f0fff4;
    color: #22543d;
    border: 1px solid #9ae6b4;
}

.message.error {
    background: #fed7d7;
    color: #742a2a;
    border: 1px solid #feb2b2;
}

.coming-soon-section {
    background: #f7fafc;
    border-color: #e2e8f0;
}

.coming-soon {
    text-align: center;
    color: #718096;
    font-size: 14px;
}

.coming-soon strong {
    color: #4a5568;
}

@media (max-width: 768px) {
    .form-actions, .placeholder-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        text-align: center;
    }
}
</style>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
// Загрузка настроек владельца
async function loadOwnerSettings() {
    const input = document.getElementById('ownerPaginationLimit');
    if (!input) return;
    try {
        const response = await fetch('/api/settings.php');
        const data = await response.json();
        
        if (!input.isConnected) return;
        if (data.success && data.settings.pagination_limit) {
            input.value = data.settings.pagination_limit;
        }
    } catch (error) {
        console.error('Ошибка загрузки настроек:', error);
    }
}

// Сохранение настроек владельца
document.getElementById('ownerPaginationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    
    submitBtn.disabled = true;
    submitBtn.textContent = '💾 Сохраняем...';
    
    try {
        const formData = {
            settings: {
                pagination_limit: document.getElementById('ownerPaginationLimit').value
            }
        };
        
        const response = await fetch('/api/settings.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        if (!e.target.isConnected) return;
        if (data.success) {
            showOwnerMessage('Настройки успешно сохранены!', 'success');
            // Перезагружаем заявки если модуль открыт
            if (typeof loadBookings === 'function') {
                loadBookings();
            }
        } else {
            showOwnerMessage('Ошибка: ' + (data.error || 'Неизвестная ошибка'), 'error');
        }
    } catch (error) {
        if (!e.target.isConnected) return;
        showOwnerMessage('Ошибка сети: ' + error.message, 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    }
});

// Сброс настроек владельца
function resetOwnerSettings() {
    if (confirm('Сбросить настройки к значениям по умолчанию?')) {
        document.getElementById('ownerPaginationLimit').value = '10';
        document.getElementById('ownerPaginationForm').dispatchEvent(new Event('submit'));
    }
}

// Показ сообщений
function showOwnerMessage(text, type) {
    const messageDiv = document.getElementById('ownerSettingsMessage');
    if (!messageDiv) return;
    messageDiv.textContent = text;
    messageDiv.className = `message ${type}`;
    messageDiv.style.display = 'block';
    
    // Автоматически скрываем сообщение через 5 секунд
    setTimeout(() => {
        messageDiv.style.display = 'none';
    }, 5000);
}

// Загружаем настройки при загрузке модуля
loadOwnerSettings();
</script>
