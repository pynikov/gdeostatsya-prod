<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/config.php';

// Проверяем авторизацию владельца
$owner_logged_in = isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'];
$owner_id = $owner_logged_in ? $_SESSION['owner_id'] : null;

// Получаем данные владельца если авторизован
$owner_data = null;
if ($owner_logged_in) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM owners WHERE id = ?");
    $stmt->execute([$owner_id]);
    $owner_data = $stmt->fetch();
}

$page_title = 'Кабинет владельца - ГдеОстаться.ру';

if ($owner_logged_in) {
    include __DIR__ . '/../includes/header.php';
}
?>

<?php if ($owner_logged_in): ?>
        <main>
            <div class="dashboard-container">
                <div class="container">
                    <div class="dashboard-header">
                        <h1>Кабинет владельца</h1>
                        <div class="welcome-info">
                            <p class="welcome-greeting">Добро пожаловать, <strong><?php echo htmlspecialchars($owner_data['first_name'] . ' ' . $owner_data['last_name']); ?></strong>!</p>
                            <div class="owner-details">
                                <span class="owner-email">✉️ <?php echo htmlspecialchars($owner_data['email']); ?></span>
                                <span class="owner-status status-<?php echo $owner_data['status']; ?>">
                                    <?php echo $owner_data['status'] === 'active' ? '✓ Активная компания' : '✗ Неактивная компания'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Меню вкладок -->
                    <div class="dashboard-tabs">
                        <button class="tab-button active" data-tab="statistics">📊 Статистика</button>
                        <button class="tab-button" data-tab="profile">🏨 Профиль объекта</button>
                        <button class="tab-button" data-tab="my-profile">👤 Мой профиль</button>
                        <button class="tab-button" data-tab="bookings">📅 Бронирования</button>
                        <button class="tab-button" data-tab="reviews">⭐ Отзывы</button>
                        <button class="tab-button" data-tab="settings">⚙️ Настройки</button>
                    </div>
                    
                    <!-- Контент модулей -->
                    <div class="dashboard-content">
                        <div id="module-content">
                            <!-- Здесь будет загружаться контент модулей -->
                            <div class="loading">Загрузка...</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    <?php else: ?>
        <!-- Неавторизованный пользователь - показываем лендинг -->
        <?php include __DIR__ . '/../includes/header.php'; ?>
        
        <main>
            <section class="hero-section">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title">Разместите свой объект на ГдеОстаться.ру</h1>
                        <p class="hero-subtitle">Посмотрите каталог жилья и возможности кабинета владельца</p>
                        <div class="hero-actions">
                            <a href="<?php echo BASE_URL; ?>/login" class="btn btn-primary">Войти в кабинет</a>
                            <a href="<?php echo BASE_URL; ?>/catalog" class="btn btn-secondary">Посмотреть каталог</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="features-section">
                <div class="container">
                    <h2>Преимущества размещения</h2>
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">📈</div>
                            <h3>Увеличение дохода</h3>
                            <p>Привлекайте больше гостей и увеличивайте загрузку вашего объекта</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">🎯</div>
                            <h3>Целевая аудитория</h3>
                            <p>Объекты размещения в городах и регионах России</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">⚡</div>
                            <h3>Простое управление</h3>
                            <p>Удобный кабинет для управления бронированиями и ценами</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">🛡️</div>
                            <h3>Безопасность</h3>
                            <p>История заявок и переписка с гостями в одном разделе</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    <?php endif; ?>

    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
        // JavaScript для работы с вкладками
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const moduleContent = document.getElementById('module-content');
            if(!moduleContent)return;
            let moduleRequest=null;
            
            // Функция загрузки модуля
            function loadModule(moduleName) {
                if(moduleRequest)moduleRequest.abort();
                const request=new AbortController();moduleRequest=request;
                moduleContent.innerHTML = '<div class="loading">Загрузка...</div>';
                
                // Получаем текущие URL параметры
                const urlParams = new URLSearchParams(window.location.search);
                const queryString = urlParams.toString();
                const url = `/owners/modules/${moduleName}.php${queryString ? '?' + queryString : ''}`;
                
                fetch(url,{signal:request.signal})
                    .then(async response => {
                        if(!response.ok)throw new Error('Не удалось загрузить раздел');
                        const policy=response.headers.get('Content-Security-Policy')||'';
                        const match=policy.match(/'nonce-([A-Za-z0-9+/=]+)'/);
                        return {html:await response.text(),responseNonce:match?match[1]:''};
                    })
                    .then(({html,responseNonce}) => {
                        if(request.signal.aborted)return;
                        moduleContent.innerHTML = html;
                        
                        // Выполняем скрипты в загруженном HTML
                        const scripts = moduleContent.querySelectorAll('script');
                        scripts.forEach(script => {
                            if(!responseNonce||script.nonce!==responseNonce||script.getAttribute('data-gde-trusted')!=='static') return;
                            const newScript = document.createElement('script');
                            newScript.nonce=document.querySelector('meta[name="gde-script-nonce"]').content;
                            if (script.src) {
                                newScript.src = script.src;
                            } else {
                                newScript.textContent = script.textContent;
                            }
                            document.head.appendChild(newScript);
                            document.head.removeChild(newScript);
                        });
                    })
                    .catch(error => {
                        if(error.name==='AbortError'||request.signal.aborted)return;
                        moduleContent.innerHTML = '<div class="error">Ошибка загрузки модуля</div>';
                        console.error('Error:', error);
                    });
            }
            
            // Обработчики кликов по вкладкам
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Убираем активный класс со всех кнопок
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    // Добавляем активный класс к текущей кнопке
                    this.classList.add('active');
                    
                    // Загружаем соответствующий модуль
                    const tabName = this.getAttribute('data-tab');
                    const address=new URL(location.href);address.hash='';address.searchParams.set('tab',tabName);history.replaceState(null,'',address);
                    loadModule(tabName);
                });
            });
            
            // Загружаем модуль статистики по умолчанию
            const initialTab=new URLSearchParams(location.search).get('tab')||location.hash.slice(1)||'statistics';
            const allowedTabs=['statistics','profile','my-profile','bookings','reviews','settings'];
            const chosen=allowedTabs.includes(initialTab)?initialTab:'statistics';
            tabButtons.forEach(btn=>btn.classList.toggle('active',btn.dataset.tab===chosen));
            loadModule(chosen);
            window.addEventListener('hashchange',()=>{
                const selected=location.hash.slice(1);
                if(!allowedTabs.includes(selected))return;
                const address=new URL(location.href);address.searchParams.set('tab',selected);history.replaceState(null,'',address);
                tabButtons.forEach(btn=>btn.classList.toggle('active',btn.dataset.tab===selected));
                loadModule(selected);
            });
        });
        
        // Функция удаления объекта (глобальная)
        function deleteProperty(propertyId, propertyName) {
            if (confirm(`Вы уверены, что хотите удалить объект "${propertyName}"?\n\nЭто действие нельзя отменить. Будут удалены:\n- Все данные объекта\n- Все изображения\n- Все бронирования\n- Все отзывы\n- Все связанные файлы`)) {
                // Показываем индикатор загрузки
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = 'Удаление...';
                button.disabled = true;
                
                // Отправляем запрос на удаление
                fetch('<?php echo BASE_URL; ?>/api/delete-property.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        property_id: propertyId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Объект успешно удален');
                        location.reload(); // Перезагружаем страницу
                    } else {
                        alert('Ошибка при удалении: ' + (data.error || 'Неизвестная ошибка'));
                        button.textContent = originalText;
                        button.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Ошибка при удалении объекта');
                    button.textContent = originalText;
                    button.disabled = false;
                });
            }
        }

        // Обработка формы реквизитов (используем делегирование событий)
        document.addEventListener('submit', function(e) {
            if (e.target && e.target.id === 'requisites-form') {
                console.log('Requisites form submitted!');
                e.preventDefault();
                
                const form = e.target;
                const formData = new FormData(form);
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                
                submitBtn.textContent = '⏳ Сохранение...';
                submitBtn.disabled = true;
                
                fetch('/owners/modules/requisites.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        alert('✅ ' + data.message);
                        // Обновляем отображаемые данные
                        const innInput = form.querySelector('#inn');
                        const companyInput = form.querySelector('#company_name');
                        if (innInput) innInput.value = formData.get('inn');
                        if (companyInput) companyInput.value = formData.get('company_name');
                    } else {
                        const errors = data.errors || ['Произошла ошибка'];
                        alert('❌ ' + errors.join(', '));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Ошибка при сохранении');
                })
                .finally(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
            }
        });

        // Валидация ИНН (используем делегирование событий)
        document.addEventListener('input', function(e) {
            if (e.target && e.target.id === 'inn') {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 12) {
                    value = value.substring(0, 12);
                }
                e.target.value = value;
            }
        });
    </script>

    <style>
    /* Красивые стили для улучшенного приветствия */
    .dashboard-header {
        text-align: center;
        padding: 30px 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        border: 1px solid #e9ecef;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0,123,255,0.03) 0%, transparent 70%);
        animation: subtle-pulse 4s ease-in-out infinite;
    }

    @keyframes subtle-pulse {
        0%, 100% { opacity: 0.5; }
        50% { opacity: 1; }
    }

    .dashboard-header h1 {
        margin: 0 0 20px 0;
        font-size: 32px;
        font-weight: 700;
        color: #2c3e50;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        position: relative;
        z-index: 2;
    }

    .welcome-info {
        position: relative;
        z-index: 2;
    }

    .welcome-greeting {
        margin: 0 0 20px 0;
        font-size: 18px;
        color: #495057;
        font-weight: 400;
        line-height: 1.4;
    }

    .welcome-greeting strong {
        color: #007bff;
        font-weight: 600;
        text-shadow: 0 1px 2px rgba(0,123,255,0.1);
    }

    .owner-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        max-width: 500px;
        margin: 0 auto;
    }

    .owner-email, .owner-status {
        font-size: 14px;
        font-weight: 600;
        padding: 12px 20px;
        border-radius: 25px;
        border: 1px solid;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        line-height: 1;
        box-sizing: border-box;
    }

    .owner-email {
        background: linear-gradient(135deg, #d1ecf1, #bee5eb);
        border-color: #17a2b8;
        color: #0c5460;
        box-shadow: 0 2px 8px rgba(23,162,184,0.2);
    }

    .owner-email:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(23,162,184,0.3);
        background: linear-gradient(135deg, #bee5eb, #a6d4db);
    }

    .owner-status {
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .owner-status::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }

    .owner-status:hover::before {
        left: 100%;
    }

    .owner-status.status-active {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        border-color: #28a745;
        color: #155724;
        box-shadow: 0 2px 8px rgba(40,167,69,0.2);
    }

    .owner-status.status-active:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(40,167,69,0.3);
        background: linear-gradient(135deg, #c3e6cb, #b8dabd);
    }

    .owner-status.status-inactive {
        background: linear-gradient(135deg, #f8d7da, #f5c6cb);
        border-color: #dc3545;
        color: #721c24;
        box-shadow: 0 2px 8px rgba(220,53,69,0.2);
    }

    .owner-status.status-inactive:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(220,53,69,0.3);
        background: linear-gradient(135deg, #f5c6cb, #f1b0b7);
    }

    /* Улучшенные стили для вкладок с увеличенным шрифтом */
    .dashboard-tabs {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        padding: 12px;
        margin-bottom: 20px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tab-button {
        background: transparent;
        border: none;
        padding: 14px 24px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #6c757d;
        white-space: nowrap;
    }

    .tab-button:hover {
        background: #f8f9fa;
        color: #495057;
    }

    .tab-button.active {
        background: #007bff;
        color: white;
    }

    .dashboard-content {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        min-height: 400px;
        overflow: hidden;
    }

    .loading {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 200px;
        font-size: 16px;
        color: #6c757d;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 25px 15px;
        }
        
        .dashboard-header h1 {
            font-size: 28px;
        }
        
        .welcome-greeting {
            font-size: 16px;
        }
        
        .owner-details {
            grid-template-columns: 1fr;
            gap: 12px;
            max-width: 300px;
        }
        
        .owner-email, .owner-status {
            font-size: 13px;
            padding: 10px 16px;
        }
        
        .dashboard-tabs {
            padding: 8px;
        }
        
        .tab-button {
            padding: 12px 18px;
            font-size: 15px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-header {
            padding: 20px 10px;
        }
        
        .dashboard-header h1 {
            font-size: 24px;
        }
        
        .welcome-greeting {
            font-size: 15px;
        }
    }
    </style>
<?php include __DIR__ . '/../includes/footer.php'; ?>
