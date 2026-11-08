<?php
require_once __DIR__ . '/../../includes/security.php';
// Модуль настроек для гостя
?>

<div class="settings-section">
    <div class="settings-header">
        <h3>⚙️ Настройки</h3>
        <p>Персонализируйте свой кабинет</p>
    </div>
    
    <div class="settings-content">
        <form id="guestSettingsForm">
            <div class="settings-group">
                <h4>📄 Пагинация</h4>
                <div class="form-group">
                    <label for="paginationLimit">Количество элементов на странице:</label>
                    <select id="paginationLimit" name="pagination_limit">
                        <option value="5">5 элементов</option>
                        <option value="10">10 элементов</option>
                        <option value="15">15 элементов</option>
                        <option value="20">20 элементов</option>
                        <option value="25">25 элементов</option>
                        <option value="50">50 элементов</option>
                    </select>
                    <small>Применяется к заявкам на бронирование и избранным объектам</small>
                </div>
            </div>
            
            <div class="settings-actions">
                <button type="submit" class="btn-save">💾 Сохранить настройки</button>
                <button type="button" class="btn-reset" data-gde-onclick="resetGuestSettings()">🔄 Сбросить</button>
            </div>
        </form>
    </div>
</div>

<style>
.settings-section {
    background: white;
    border-radius: 12px;
    padding: 0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.settings-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 12px 12px 0 0;
}

.settings-header h3 {
    margin: 0 0 5px 0;
    font-size: 20px;
}

.settings-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.settings-content {
    padding: 20px;
}

.settings-group {
    margin-bottom: 25px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.settings-group h4 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 16px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

.form-group select {
    width: 100%;
    max-width: 300px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    background: white;
}

.form-group select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.25);
}

.form-group small {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 12px;
}

.settings-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-start;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.btn-save {
    background: #28a745;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.3s;
}

.btn-save:hover {
    background: #218838;
}

.btn-save:disabled {
    background: #6c757d;
    cursor: not-allowed;
}

.btn-reset {
    background: #6c757d;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.3s;
}

.btn-reset:hover {
    background: #5a6268;
}

.success-message {
    background: #d4edda;
    color: #155724;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    border: 1px solid #c3e6cb;
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    border: 1px solid #f5c6cb;
}

@media (max-width: 768px) {
    .settings-actions {
        flex-direction: column;
    }
    
    .btn-save, .btn-reset {
        width: 100%;
    }
}
</style>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
// Загрузка настроек при инициализации
async function loadGuestSettings() {
    try {
        const response = await fetch('/api/settings.php');
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('paginationLimit').value = data.settings.pagination_limit;
        }
    } catch (error) {
        console.error('Ошибка загрузки настроек:', error);
    }
}

// Сохранение настроек
document.getElementById('guestSettingsForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.querySelector('.btn-save');
    const originalText = submitBtn.textContent;
    
    submitBtn.disabled = true;
    submitBtn.textContent = '💾 Сохраняем...';
    
    // Удаляем предыдущие сообщения
    const existingMessages = document.querySelectorAll('.success-message, .error-message');
    existingMessages.forEach(msg => msg.remove());
    
    try {
        const formData = {
            settings: {
                pagination_limit: document.getElementById('paginationLimit').value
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
        
        if (data.success) {
            showMessage('Настройки успешно сохранены!', 'success');
            // Обновляем другие модули, если они загружены
            if (typeof loadGuestBookings === 'function') {
                loadGuestBookings();
            }
        } else {
            showMessage('Ошибка: ' + (data.error || 'Неизвестная ошибка'), 'error');
        }
    } catch (error) {
        showMessage('Ошибка сети: ' + error.message, 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    }
});

// Сброс настроек
function resetGuestSettings() {
    if (confirm('Сбросить все настройки к значениям по умолчанию?')) {
        document.getElementById('paginationLimit').value = '10';
        document.getElementById('guestSettingsForm').dispatchEvent(new Event('submit'));
    }
}

// Показ сообщений
function showMessage(text, type) {
    const messageDiv = document.createElement('div');
    messageDiv.className = type === 'success' ? 'success-message' : 'error-message';
    messageDiv.textContent = text;
    
    const form = document.getElementById('guestSettingsForm');
    form.insertBefore(messageDiv, form.firstChild);
    
    // Автоматически скрываем сообщение через 5 секунд
    setTimeout(() => {
        if (messageDiv.parentNode) {
            messageDiv.remove();
        }
    }, 5000);
}

// Загружаем настройки при загрузке модуля
loadGuestSettings();
</script>
