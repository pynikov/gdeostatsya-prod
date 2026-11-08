<?php
require_once __DIR__ . '/../includes/security.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';

// Проверяем авторизацию гостя
if (!isset($_SESSION['guest_logged_in']) || !$_SESSION['guest_logged_in']) {
    header('Location: /login.php');
    exit;
}

$page_title = 'Личный кабинет — ГдеОстаться.ру';

// Получаем данные гостя
$stmt = $pdo->prepare("SELECT * FROM guests WHERE id = ?");
$stmt->execute([$_SESSION['guest_id']]);
$guest = $stmt->fetch();

if (!$guest) {
    session_destroy();
    header('Location: /login.php');
    exit;
}

// Обработка обновления профиля
$success_message = '';
$error_message = '';

if ($_POST && isset($_POST['update_profile'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $citizenship = trim($_POST['citizenship'] ?? '');
    
    $errors = [];
    
    if (empty($first_name)) $errors[] = 'Укажите имя';
    if (empty($last_name)) $errors[] = 'Укажите фамилию';
    if (empty($phone)) $errors[] = 'Укажите телефон';
    if (empty($citizenship)) $errors[] = 'Укажите гражданство';
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE guests 
            SET first_name = ?, last_name = ?, middle_name = ?, phone = ?, citizenship = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        if ($stmt->execute([$first_name, $last_name, $middle_name, $phone, $citizenship, $_SESSION['guest_id']])) {
            $success_message = 'Профиль успешно обновлен!';
            // Обновляем данные в сессии
            $_SESSION['guest_name'] = $first_name . ' ' . $last_name;
            // Перезагружаем данные гостя
            $stmt = $pdo->prepare("SELECT * FROM guests WHERE id = ?");
            $stmt->execute([$_SESSION['guest_id']]);
            $guest = $stmt->fetch();
        } else {
            $error_message = 'Ошибка при обновлении профиля';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>

<?php include dirname(__DIR__) . '/includes/header.php'; ?>

<style>
.booking-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    opacity: 0;
    animation: fadeIn 0.3s ease forwards;
}

.booking-modal-content {
    background: white;
    border-radius: 20px;
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    transform: translateY(30px);
    animation: slideIn 0.3s ease forwards;
}

.booking-modal-header {
    padding: 25px 30px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 20px 20px 0 0;
}

.booking-modal-header h3 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
}

.booking-modal-close {
    font-size: 28px;
    cursor: pointer;
    color: white;
    opacity: 0.8;
    transition: opacity 0.2s ease;
}

.booking-modal-close:hover {
    opacity: 1;
}

.booking-modal-body {
    padding: 30px;
}

.booking-form-group {
    margin-bottom: 20px;
}

.booking-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2d3748;
}

.booking-form-group input,
.booking-form-group textarea,
.booking-form-group select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.booking-form-group input:focus,
.booking-form-group textarea:focus,
.booking-form-group select:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.booking-form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn-cancel,
.btn-submit {
    flex: 1;
    padding: 14px 20px;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-cancel {
    background: #f1f5f9;
    color: #64748b;
}

.btn-cancel:hover {
    background: #e2e8f0;
    transform: translateY(-1px);
}

.btn-submit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.rating-stars .star {
    cursor: pointer;
    font-size: 1.5rem;
    transition: all 0.2s ease;
    opacity: 0.3;
}

.rating-stars .star:hover,
.rating-stars .star.active {
    opacity: 1;
    transform: scale(1.1);
}

.rating-stars .star.active {
    filter: drop-shadow(0 0 5px #f39c12);
}

@keyframes fadeIn {
    to { opacity: 1; }
}

@keyframes slideIn {
    to { transform: translateY(0); }
}

@media (max-width: 768px) {
    .booking-modal-content {
        width: 95%;
        margin: 20px;
    }
    
    .booking-modal-header,
    .booking-modal-body {
        padding: 20px;
    }
    
    .booking-form-actions {
        flex-direction: column;
    }
}
</style>

<main class="main">
    <div class="container">
        <!-- Заголовок кабинета -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px; border-radius: 20px; margin-bottom: 40px; text-align: center;">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px;">
                👤 Добро пожаловать, <?php echo htmlspecialchars($guest['first_name']); ?>!
            </h1>
            <p style="font-size: 1.2rem; opacity: 0.9;">
                Посмотрите профиль, заявки и переписку на вымышленных данных
            </p>
        </div>

        <div class="guest-layout" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,2fr); gap: 40px; align-items: start;">
            
            <!-- Боковое меню -->
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom: 25px; color: #2d3748; font-size: 1.3rem;">📋 Меню кабинета</h3>
                
                <nav style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="#profile" data-gde-onclick="showSection('profile')" id="profile-tab" 
                       style="padding: 12px 15px; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.3s ease; background: #667eea; color: white;">
                        👤 Мой профиль
                    </a>
                    <a href="#bookings" data-gde-onclick="showSection('bookings')" id="bookings-tab"
                       style="padding: 12px 15px; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.3s ease;">
                        📋 Мои бронирования
                    </a>
                    <a href="#favorites" data-gde-onclick="showSection('favorites')" id="favorites-tab"
                       style="padding: 12px 15px; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.3s ease;">
                        ❤️ Избранное
                    </a>
                    <a href="#reviews" data-gde-onclick="showSection('reviews')" id="reviews-tab"
                       style="padding: 12px 15px; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.3s ease;">
                        ⭐ Мои отзывы
                    </a>
                    <a href="#chat" data-gde-onclick="showSection('chat')" id="chat-tab"
                       style="padding: 12px 15px; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.3s ease;">
                        💬 Чат с отелями
                    </a>
                    <a href="#settings" data-gde-onclick="showSection('settings')" id="settings-tab"
                       style="padding: 12px 15px; border-radius: 8px; text-decoration: none; color: #4a5568; transition: all 0.3s ease;">
                        ⚙️ Настройки
                    </a>
                </nav>
                
                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                    <div style="text-align: center; color: #718096; font-size: 0.9rem;">
                        <p>Член с <?php echo date('d.m.Y', strtotime($guest['created_at'])); ?></p>
                        <p style="margin-top: 10px;">
                            <a href="<?php echo BASE_URL; ?>/logout" style="color: #e53e3e; text-decoration: none; font-weight: 600;">
                                🚪 Выйти
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Основной контент -->
            <div>
                <!-- Сообщения -->
                <?php if ($success_message): ?>
                    <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #38a169;">
                        ✅ <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div style="background: #fed7d7; color: #742a2a; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #e53e3e;">
                        ❌ <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <!-- Секция: Мой профиль -->
                <div id="profile-section" class="dashboard-section" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <h2 style="color: #2d3748; margin-bottom: 30px; font-size: 1.8rem;">👤 Мой профиль</h2>
                    
                    <form method="POST">
                        <input type="hidden" name="update_profile" value="1">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Фамилия *</label>
                                <input type="text" name="last_name" value="<?php echo htmlspecialchars($guest['last_name']); ?>" required
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Имя *</label>
                                <input type="text" name="first_name" value="<?php echo htmlspecialchars($guest['first_name']); ?>" required
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Отчество</label>
                            <input type="text" name="middle_name" value="<?php echo htmlspecialchars($guest['middle_name']); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Электронная почта</label>
                                <input type="email" value="<?php echo htmlspecialchars($guest['email']); ?>" disabled
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: #f7fafc; color: #718096;">
                                <small style="color: #718096;">Адрес почты нельзя изменить</small>
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Телефон *</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($guest['phone']); ?>" required
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Гражданство *</label>
                                <input type="text" name="citizenship" value="<?php echo htmlspecialchars($guest['citizenship']); ?>" required
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Дата рождения</label>
                                <input type="text" value="<?php echo date('d.m.Y', strtotime($guest['birth_date'])); ?>" disabled
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: #f7fafc; color: #718096;">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 30px;">
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Серия паспорта</label>
                                <input type="text" value="<?php echo htmlspecialchars($guest['passport_series']); ?>" disabled
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: #f7fafc; color: #718096;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600;">Номер паспорта</label>
                                <input type="text" value="<?php echo htmlspecialchars($guest['passport_number']); ?>" disabled
                                       style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: #f7fafc; color: #718096;">
                            </div>
                        </div>
                        
                        <button type="submit" 
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                            💾 Сохранить изменения
                        </button>
                    </form>
                </div>

                <!-- Секция: Мои бронирования -->
                <div id="bookings-section" class="dashboard-section" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); display: none;">
                    <h2 style="color: #2d3748; margin-bottom: 30px; font-size: 1.8rem;">📋 Мои заявки на бронирование</h2>
                    
                    <div id="bookings-content">
                        <div style="text-align: center; padding: 60px 20px; color: #718096;">
                            <div style="font-size: 4rem; margin-bottom: 20px;">⏳</div>
                            <h3 style="margin-bottom: 15px; color: #4a5568;">Загружаем заявки...</h3>
                        </div>
                    </div>
                </div>

                <!-- Секция: Избранное -->
                <div id="favorites-section" class="dashboard-section" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); display: none;">
                    <h2 style="color: #2d3748; margin-bottom: 30px; font-size: 1.8rem;">❤️ Избранное</h2>
                    
                    <div id="favorites-content">
                        <div style="text-align: center; padding: 60px 20px; color: #718096;">
                            <div style="font-size: 4rem; margin-bottom: 20px;">⏳</div>
                            <h3 style="margin-bottom: 15px; color: #4a5568;">Загружаем избранное...</h3>
                        </div>
                    </div>
                </div>

                <!-- Секция: Мои отзывы -->
                <div id="reviews-section" class="dashboard-section" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); display: none;">
                    <h2 style="color: #2d3748; margin-bottom: 30px; font-size: 1.8rem;">⭐ Мои отзывы</h2>
                    
                    <div id="reviews-content">
                        <div style="text-align: center; padding: 60px 20px; color: #718096;">
                            <div style="font-size: 4rem; margin-bottom: 20px;">⭐</div>
                            <h3 style="margin-bottom: 15px; color: #4a5568;">Загружаем отзывы...</h3>
                        </div>
                    </div>
                    
                    <div id="reviews-pagination" style="margin-top: 30px; text-align: center; display: none;">
                        <!-- Пагинация будет добавлена через JavaScript -->
                    </div>
                </div>

                <!-- Модальное окно редактирования отзыва -->
                <div id="editReviewModal" class="booking-modal" style="display: none;">
                    <div class="booking-modal-content">
                        <div class="booking-modal-header">
                            <h3>✏️ Редактировать отзыв</h3>
                            <span class="booking-modal-close" data-gde-onclick="closeEditReviewModal()">&times;</span>
                        </div>
                        <div class="booking-modal-body">
                            <div class="booking-property-info">
                                <h4 id="edit-property-name"></h4>
                                <p id="edit-property-city"></p>
                            </div>

                            <form id="editReviewForm">
                                <input type="hidden" id="edit-review-id">
                                <div class="booking-form-group">
                                    <label for="edit-rating">Оценка:</label>
                                    <div class="rating-stars" id="edit-rating-stars" style="display: flex; gap: 5px; margin-bottom: 10px;">
                                        <span class="star" data-rating="1">⭐</span>
                                        <span class="star" data-rating="2">⭐</span>
                                        <span class="star" data-rating="3">⭐</span>
                                        <span class="star" data-rating="4">⭐</span>
                                        <span class="star" data-rating="5">⭐</span>
                                    </div>
                                    <input type="hidden" id="edit-rating" name="rating" required>
                                </div>

                                <div class="booking-form-group">
                                    <label for="edit-review-text">Ваш отзыв:</label>
                                    <textarea id="edit-review-text" name="review_text" rows="5" required 
                                              placeholder="Поделитесь своими впечатлениями о проживании..."></textarea>
                                </div>

                                <div class="booking-form-actions">
                                    <button type="button" data-gde-onclick="closeEditReviewModal()" class="btn-cancel">Отмена</button>
                                    <button type="submit" class="btn-submit">Сохранить изменения</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Секция: Чат с отелями -->
                <div id="chat-section" class="dashboard-section" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); display: none;">
                    <h2 style="color: #2d3748; margin-bottom: 30px; font-size: 1.8rem;">💬 Чат с отелями</h2>

                    <div class="chat-conversations-list" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.1);">
                        <div style="padding: 25px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <h3 style="margin: 0; font-size: 1.3rem; font-weight: 600; display: flex; align-items: center;">
                                💬 Мои разговоры с отелями
                            </h3>
                            <p style="margin: 8px 0 0 0; opacity: 0.9; font-size: 0.95rem;">Нажмите на разговор, чтобы открыть переписку</p>
                        </div>
                        
                        <div id="conversations-list" style="padding: 20px;">
                            <div style="text-align: center; padding: 60px 20px; color: #718096;">
                                <div style="font-size: 4rem; margin-bottom: 20px; opacity: 0.7;">💬</div>
                                <h3 style="margin: 0 0 10px 0; color: #4a5568;">Загружаем разговоры...</h3>
                                <p style="font-size: 14px; opacity: 0.8;">Пожалуйста, подождите</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Секция: Настройки -->
                <div id="settings-section" class="dashboard-section" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); display: none;">
                    <h2 style="color: #2d3748; margin-bottom: 30px; font-size: 1.8rem;">⚙️ Настройки</h2>
                    
                    <div style="display: grid; gap: 30px;">
                        <!-- Настройки пагинации -->
                        <div style="padding: 20px; border: 1px solid #e2e8f0; border-radius: 10px;">
                            <h3 style="color: #4a5568; margin-bottom: 15px;">📄 Отображение</h3>
                            <p style="color: #718096; margin-bottom: 15px;">Настройте количество элементов на странице</p>
                            
                            <form id="paginationSettingsForm" style="margin-bottom: 20px;">
                                <div style="margin-bottom: 15px;">
                                    <label for="paginationLimit" style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">
                                        Заявок и избранного на странице:
                                    </label>
                                    <select id="paginationLimit" name="pagination_limit" style="width: 200px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                        <option value="5">5 элементов</option>
                                        <option value="10">10 элементов</option>
                                        <option value="15">15 элементов</option>
                                        <option value="20">20 элементов</option>
                                        <option value="25">25 элементов</option>
                                        <option value="50">50 элементов</option>
                                    </select>
                                    <small style="display: block; margin-top: 5px; color: #666; font-size: 12px;">
                                        Применяется к заявкам на бронирование и избранным объектам
                                    </small>
                                </div>
                                
                                <div style="margin-bottom: 15px;">
                                    <label for="reviewsPerPage" style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">
                                        Отзывов на странице:
                                    </label>
                                    <select id="reviewsPerPage" name="reviews_per_page" style="width: 200px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                        <option value="3">3 отзыва</option>
                                        <option value="5">5 отзывов</option>
                                        <option value="10">10 отзывов</option>
                                        <option value="15">15 отзывов</option>
                                        <option value="20">20 отзывов</option>
                                    </select>
                                    <small style="display: block; margin-top: 5px; color: #666; font-size: 12px;">
                                        Применяется к отображению ваших отзывов
                                    </small>
                                </div>
                                
                                <button type="submit" style="background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; margin-right: 10px;">
                                    💾 Сохранить
                                </button>
                                <button type="button" data-gde-onclick="resetPaginationSettings()" style="background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer;">
                                    🔄 Сбросить
                                </button>
                            </form>
                            
                            <div id="paginationMessage" style="display: none; padding: 10px; border-radius: 4px; margin-top: 10px;"></div>
                        </div>
                        
                        <div style="padding: 20px; border: 1px solid #e2e8f0; border-radius: 10px;">
                            <h3 style="color: #4a5568; margin-bottom: 15px;">🔒 Безопасность</h3>
                            <p style="color: #718096; margin-bottom: 15px;">Измените пароль для входа в аккаунт</p>
                            <button type="button" disabled title="Доступно в полной версии кабинета" class="btn btn-secondary">
                                Изменить пароль
                            </button>
                        </div>
                        
                        <div style="padding: 20px; border: 1px solid #e2e8f0; border-radius: 10px;">
                            <h3 style="color: #4a5568; margin-bottom: 15px;">📧 Уведомления</h3>
                            <p style="color: #718096; margin-bottom: 15px;">Настройте получение уведомлений на email</p>
                            <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                <input type="checkbox" checked> Уведомления о бронированиях
                            </label>
                            <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                <input type="checkbox" checked> Специальные предложения
                            </label>
                            <label style="display: flex; align-items: center; gap: 10px;">
                                <input type="checkbox"> Новости и обновления
                            </label>
                        </div>
                        
                        <div style="padding: 20px; border: 1px solid #fed7d7; border-radius: 10px; background: #fef5e7;">
                            <h3 style="color: #c53030; margin-bottom: 15px;">⚠️ Опасная зона</h3>
                            <p style="color: #744210; margin-bottom: 15px;">Удаление аккаунта необратимо. Все ваши данные будут потеряны.</p>
                            <button style="background: #e53e3e; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer;">
                                Удалить аккаунт
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
const BASE_URL = <?php echo gde_json(BASE_URL); ?>;

function showSection(sectionName) {
    if(!['profile','bookings','favorites','reviews','chat','settings'].includes(sectionName))return;
    history.replaceState(null,'','#'+sectionName);
    // Скрываем все секции
    const sections = document.querySelectorAll('.dashboard-section');
    sections.forEach(section => {
        section.style.display = 'none';
    });
    
    // Убираем активный класс со всех табов
    const tabs = document.querySelectorAll('[id$="-tab"]');
    tabs.forEach(tab => {
        tab.style.background = 'transparent';
        tab.style.color = '#4a5568';
    });
    
    // Показываем выбранную секцию
    document.getElementById(sectionName + '-section').style.display = 'block';
    
    // Если это секция избранного, загружаем данные (только если еще не загружены)
    if (sectionName === 'favorites') {
        const favoritesContent = document.getElementById('favorites-content');
        if (!favoritesContent.dataset.loaded) {
            loadFavorites();
        }
    }
    
    if (sectionName === 'bookings') {
        const bookingsContent = document.getElementById('bookings-content');
        if (!bookingsContent.dataset.loaded) {
            loadBookingRequests();
        }
    }
    
    // Активируем выбранный таб
    const activeTab = document.getElementById(sectionName + '-tab');
    activeTab.style.background = '#667eea';
    activeTab.style.color = 'white';
}

function syncGuestSection(){const selected=location.hash.slice(1);if(['profile','bookings','favorites','reviews','chat','settings'].includes(selected))showSection(selected);}
document.addEventListener('DOMContentLoaded',syncGuestSection);
window.addEventListener('hashchange',syncGuestSection);

// Эффекты при наведении на табы
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('[id$="-tab"]');
    tabs.forEach(tab => {
        tab.addEventListener('mouseenter', function() {
            if (this.style.background !== 'rgb(102, 126, 234)') {
                this.style.background = '#f7fafc';
            }
        });
        
        tab.addEventListener('mouseleave', function() {
            if (this.style.background !== 'rgb(102, 126, 234)') {
                this.style.background = 'transparent';
            }
        });
    });
});

async function loadFavorites() {
    const favoritesContent = document.getElementById('favorites-content');
    
    try {
        const response = await fetch('<?php echo BASE_URL; ?>/api/favorites.php');
        const data = await response.json();
        
        if (data.favorites && data.favorites.length > 0) {
            // Отображаем избранные объекты в виде списка
            let html = '<div style="display: flex; flex-direction: column; gap: 15px;">';
            
            data.favorites.forEach(property => {
                const mainImage = gdeImageUrl(property.main_image);
                const stars = '⭐'.repeat(property.official_stars || 0) + '☆'.repeat(5 - (property.official_stars || 0));
                const price = property.price_from_rub ? 
                    `от ${new Intl.NumberFormat('ru-RU').format(property.price_from_rub)} ₽ за ночь` : 
                    'Цена по запросу';
                
                html += `
                    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; transition: transform 0.2s ease;">
                        <div style="position: relative; flex-shrink: 0;">
                            <img src="${mainImage}" alt="${gdeEscapeHtml(property.name)}" 
                                 style="width: 120px; height: 90px; object-fit: cover;"
                                 data-gde-onerror="this.src='<?php echo BASE_URL; ?>/images/housing-XyGvEj587Mc.jpg'">
                            <button class="favorite-btn is-favorite" 
                                    data-property-id="${property.id}"
                                    title="Удалить из избранного"
                                    style="position: absolute; top: 5px; right: 5px; background: rgba(255,255,255,0.9); border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                ❤️
                            </button>
                        </div>
                        <div style="padding: 15px 20px; flex-grow: 1; display: flex; justify-content: space-between; align-items: center;">
                            <div style="flex-grow: 1;">
                                <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; color: #2d3748;">
                                    <a href="<?php echo BASE_URL; ?>/property.php?id=${property.id}" style="text-decoration: none; color: inherit; hover: color: #667eea;">
                                        ${gdeEscapeHtml(property.name)}
                                    </a>
                                </h3>
                                <div style="color: #667eea; margin-bottom: 3px; font-size: 0.9rem;">${stars}</div>
                                <div style="color: #718096; font-size: 0.9rem;">
                                    📍 ${gdeEscapeHtml(property.city)}
                                </div>
                            </div>
                            <div style="text-align: right; margin-left: 20px;">
                                <div style="color: #2d3748; font-weight: 600; margin-bottom: 10px; font-size: 1rem;">
                                    ${price}
                                </div>
                                <a href="<?php echo BASE_URL; ?>/property.php?id=${property.id}" 
                                   style="background: #667eea; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; display: inline-block; transition: background 0.2s ease;">
                                    Подробнее
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            favoritesContent.innerHTML = html;
        } else {
            // Нет избранных объектов
            favoritesContent.innerHTML = `
                <div style="text-align: center; padding: 60px 20px; color: #718096;">
                    <div style="font-size: 4rem; margin-bottom: 20px;">❤️</div>
                    <h3 style="margin-bottom: 15px; color: #4a5568;">Избранных объектов пока нет</h3>
                    <p style="margin-bottom: 30px;">Добавляйте понравившиеся отели в избранное для быстрого доступа</p>
                    <a href="<?php echo BASE_URL; ?>/catalog" 
                       style="background: #667eea; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
                        🏨 Посмотреть отели
                    </a>
                </div>
            `;
        }
        
        // Устанавливаем флаг, что данные загружены
        favoritesContent.dataset.loaded = 'true';
        
        // Добавляем обработчики для кнопок избранного
        const favoriteButtons = favoritesContent.querySelectorAll('.favorite-btn');
        favoriteButtons.forEach(button => {
            button.addEventListener('click', async function(e) {
                e.preventDefault();
                const propertyId = this.dataset.propertyId;
                
                try {
                    const response = await fetch('<?php echo BASE_URL; ?>/api/favorites.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            action: 'remove',
                            property_id: propertyId
                        })
                    });
                    
                    const data = await response.json();
                    if (data.success) {
                        // Показываем уведомление об успехе
                        showNotification('Удалено из избранного', 'success');
                        // Перезагружаем избранное
                        favoritesContent.dataset.loaded = 'false';
                        loadFavorites();
                    } else {
                        showNotification('Ошибка: ' + (data.message || 'Неизвестная ошибка'), 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('Произошла ошибка при обработке запроса', 'error');
                }
            });
        });
        
    } catch (error) {
        console.error('Ошибка при загрузке избранного:', error);
        favoritesContent.innerHTML = `
            <div style="text-align: center; padding: 60px 20px; color: #e53e3e;">
                <div style="font-size: 4rem; margin-bottom: 20px;">❌</div>
                <h3 style="margin-bottom: 15px;">Ошибка загрузки</h3>
                <p>Не удалось загрузить избранные объекты</p>
            </div>
        `;
        
        // Устанавливаем флаг, что данные загружены (даже с ошибкой)
        favoritesContent.dataset.loaded = 'true';
    }
}

// Функция для показа уведомлений
function showNotification(message, type = 'success') {
    // Удаляем существующие уведомления
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Создаем новое уведомление
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    
    // Стили для уведомления
    const backgroundColor = type === 'success' ? '#48bb78' : '#f56565';
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${backgroundColor};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-weight: 500;
        max-width: 300px;
        word-wrap: break-word;
        animation: slideIn 0.3s ease-out;
    `;
    
    // Добавляем CSS анимацию, если её еще нет
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Добавляем уведомление на страницу
    document.body.appendChild(notification);
    
    // Автоматически удаляем уведомление через 3 секунды
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 3000);
}

// Функция для загрузки заявок на бронирование
async function loadBookingRequests(page = 1) {
    const bookingsContent = document.getElementById('bookings-content');
    
    try {
        const response = await fetch(`/api/booking-requests.php?page=${page}`);
        const data = await response.json();
        
        if (data.success && data.requests.length > 0) {
            let html = '';
            
            data.requests.forEach(request => {
                const statusInfo = getStatusInfo(request.status);
                const unreadBadge = request.unread_by_guest > 0 ? 
                    `<span style="background: #e53e3e; color: white; padding: 2px 8px; border-radius: 12px; font-size: 12px; margin-left: 10px;">${request.unread_by_guest}</span>` : '';
                
                html += `
                    <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 20px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                        <div style="display: flex; justify-content: between; align-items: flex-start; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <h3 style="margin: 0 0 5px 0; color: #2d3748; font-size: 1.2rem;">🏨 ${gdeEscapeHtml(request.property_name)}</h3>
                                <p style="margin: 0; color: #718096; font-size: 0.9rem;">${gdeEscapeHtml(request.city)}</p>
                            </div>
                            <div style="text-align: right;">
                                <span style="background: ${statusInfo.color}; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">
                                    ${statusInfo.icon} ${statusInfo.text}
                                </span>
                                ${unreadBadge}
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 20px; margin-bottom: 15px; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>📅</span>
                                <span style="color: #4a5568;">${request.check_in_formatted} - ${request.check_out_formatted}</span>
                                <span style="color: #718096; font-size: 0.9rem;">(${request.nights_count} ${request.nights_count === 1 ? 'ночь' : request.nights_count < 5 ? 'ночи' : 'ночей'})</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span>👥</span>
                                <span style="color: #4a5568;">${request.guests_count} ${request.guests_count === 1 ? 'гость' : request.guests_count < 5 ? 'гостя' : 'гостей'}</span>
                            </div>
                        </div>
                        
                        ${request.initial_message ? `
                            <div style="background: #f7fafc; padding: 12px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #667eea;">
                                <p style="margin: 0; color: #4a5568; font-style: italic;">"${gdeEscapeHtml(request.initial_message)}"</p>
                            </div>
                        ` : ''}
                        
                        <div style="display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
                            <button data-gde-onclick="openBookingChat(${request.id})" 
                                    style="background: #667eea; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                                💬 Открыть чат
                            </button>
                            ${request.status === 'new' || request.status === 'in_discussion' ? `
                                <button data-gde-onclick="cancelBookingRequest(${request.id})" 
                                        style="background: #e53e3e; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                                    ❌ Отменить
                                </button>
                            ` : ''}
                        </div>
                        
                        <div style="margin-top: 10px; font-size: 0.8rem; color: #a0aec0;">
                            Создана: ${request.created_formatted}
                        </div>
                    </div>
                `;
            });
            
            // Добавляем пагинацию если есть
            if (data.pagination && data.pagination.total_pages > 1) {
                html += createPagination(data.pagination, 'loadBookingRequests');
            }
            
            bookingsContent.innerHTML = html;
        } else {
            bookingsContent.innerHTML = `
                <div style="text-align: center; padding: 60px 20px; color: #718096;">
                    <div style="font-size: 4rem; margin-bottom: 20px;">📋</div>
                    <h3 style="margin-bottom: 15px; color: #4a5568;">У вас пока нет заявок</h3>
                    <p style="margin-bottom: 30px;">Найдите идеальное жилье и сделайте первую заявку на бронирование!</p>
                    <a href="/catalog" 
                       style="background: #667eea; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
                        🔍 Найти жилье
                    </a>
                </div>
            `;
        }
        
        // Устанавливаем флаг, что данные загружены
        bookingsContent.dataset.loaded = 'true';
        
    } catch (error) {
        console.error('Ошибка при загрузке заявок:', error);
        bookingsContent.innerHTML = `
            <div style="text-align: center; padding: 60px 20px; color: #e53e3e;">
                <div style="font-size: 4rem; margin-bottom: 20px;">❌</div>
                <h3 style="margin-bottom: 15px;">Ошибка загрузки</h3>
                <p>Не удалось загрузить заявки на бронирование</p>
            </div>
        `;
        
        // Устанавливаем флаг, что данные загружены (даже с ошибкой)
        bookingsContent.dataset.loaded = 'true';
    }
}

// Функция для получения информации о статусе
function getStatusInfo(status) {
    const statusMap = {
        'new': { text: 'Новая', color: '#3182ce', icon: '🆕' },
        'in_discussion': { text: 'В обсуждении', color: '#d69e2e', icon: '💬' },
        'confirmed': { text: 'Подтверждена', color: '#38a169', icon: '✅' },
        'cancelled': { text: 'Отменена', color: '#e53e3e', icon: '❌' },
        'completed': { text: 'Завершена', color: '#805ad5', icon: '🏁' }
    };
    
    return statusMap[status] || { text: 'Неизвестно', color: '#718096', icon: '❓' };
}

// Функция для открытия чата заявки
async function openBookingChat(requestId) {
    const response=await fetch(`/api/booking-requests.php?id=${requestId}`);const data=await response.json();
    const chatResponse=await fetch('/api/chat.php?conversations=1');const chats=await chatResponse.json();
    const chat=(chats.conversations||[]).find(c=>Number(c.property_id)===Number(data.request?.property_id));
    if(chat)window.location.href='/chat.php?conversation_id='+Number(chat.id);
    else{showSection('chat');}
}

// Функция для отмены заявки
async function cancelBookingRequest(requestId) {
    if (!confirm('Вы уверены, что хотите отменить эту заявку?')) {
        return;
    }
    
    try {
        const response = await fetch('/api/booking-requests.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                request_id: requestId,
                action: 'cancel'
            })
        });
        
        const data = await response.json();
        if (data.success) {
            showNotification('Заявка отменена', 'success');
            // Перезагружаем заявки
            document.getElementById('bookings-content').dataset.loaded = 'false';
            loadBookingRequests();
        } else {
            showNotification('Ошибка: ' + (data.error || 'Неизвестная ошибка'), 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Произошла ошибка при отмене заявки', 'error');
    }
}

// Загрузка настроек пагинации
async function loadPaginationSettings() {
    try {
        const response = await fetch('<?php echo BASE_URL; ?>/api/settings.php');
        const data = await response.json();
        
        if (data.success && data.settings.pagination_limit) {
            document.getElementById('paginationLimit').value = data.settings.pagination_limit;
        }
        
        // Загружаем настройку отзывов из localStorage
        const reviewsPerPage = localStorage.getItem('reviewsPerPage') || '5';
        document.getElementById('reviewsPerPage').value = reviewsPerPage;
    } catch (error) {
        console.error('Ошибка загрузки настроек:', error);
    }
}

// Сохранение настроек пагинации
document.getElementById('paginationSettingsForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    
    submitBtn.disabled = true;
    submitBtn.textContent = '💾 Сохраняем...';
    
    try {
        const formData = {
            settings: {
                pagination_limit: document.getElementById('paginationLimit').value
            }
        };
        
        // Сохраняем настройку отзывов в localStorage
        const reviewsPerPage = document.getElementById('reviewsPerPage').value;
        localStorage.setItem('reviewsPerPage', reviewsPerPage);
        
        const response = await fetch('<?php echo BASE_URL; ?>/api/settings.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showPaginationMessage('Настройки успешно сохранены!', 'success');
            // Перезагружаем заявки с новыми настройками
            document.getElementById('bookings-content').dataset.loaded = 'false';
            if (document.getElementById('bookings-section').style.display !== 'none') {
                loadBookingRequests();
            }
            // Перезагружаем отзывы с новыми настройками
            if (document.getElementById('reviews-section').style.display !== 'none') {
                loadReviews();
            }
        } else {
            showPaginationMessage('Ошибка: ' + (data.error || 'Неизвестная ошибка'), 'error');
        }
    } catch (error) {
        showPaginationMessage('Ошибка сети: ' + error.message, 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    }
});

// Сброс настроек пагинации
function resetPaginationSettings() {
    if (confirm('Сбросить настройки пагинации к значениям по умолчанию?')) {
        document.getElementById('paginationLimit').value = '10';
        document.getElementById('paginationSettingsForm').dispatchEvent(new Event('submit'));
    }
}

// Показ сообщений для настроек пагинации
function showPaginationMessage(text, type) {
    const messageDiv = document.getElementById('paginationMessage');
    messageDiv.textContent = text;
    messageDiv.style.display = 'block';
    
    if (type === 'success') {
        messageDiv.style.background = '#d4edda';
        messageDiv.style.color = '#155724';
        messageDiv.style.border = '1px solid #c3e6cb';
    } else {
        messageDiv.style.background = '#f8d7da';
        messageDiv.style.color = '#721c24';
        messageDiv.style.border = '1px solid #f5c6cb';
    }
    
    // Автоматически скрываем сообщение через 5 секунд
    setTimeout(() => {
        messageDiv.style.display = 'none';
    }, 5000);
}

// Создание пагинации
function createPagination(pagination, functionName) {
    const { current_page, total_pages, total_items, items_per_page } = pagination;
    
    if (total_pages <= 1) return '';
    
    let html = `
        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; text-align: center;">
            <div style="margin-bottom: 15px; color: #666; font-size: 14px;">
                Показано ${Math.min(items_per_page, total_items)} из ${total_items} элементов
            </div>
            <div style="display: flex; justify-content: center; align-items: center; gap: 5px; flex-wrap: wrap;">
    `;
    
    // Кнопка "Предыдущая"
    if (current_page > 1) {
        html += `<button data-gde-onclick="${functionName}(${current_page - 1})" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">‹ Пред</button>`;
    }
    
    // Номера страниц
    const startPage = Math.max(1, current_page - 2);
    const endPage = Math.min(total_pages, current_page + 2);
    
    if (startPage > 1) {
        html += `<button data-gde-onclick="${functionName}(1)" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">1</button>`;
        if (startPage > 2) {
            html += `<span style="padding: 8px 4px; color: #666;">...</span>`;
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const isActive = i === current_page;
        const style = isActive 
            ? "padding: 8px 12px; border: 1px solid #007bff; background: #007bff; color: white; border-radius: 4px; margin: 2px;"
            : "padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;";
        
        if (isActive) {
            html += `<span style="${style}">${i}</span>`;
        } else {
            html += `<button data-gde-onclick="${functionName}(${i})" style="${style}">${i}</button>`;
        }
    }
    
    if (endPage < total_pages) {
        if (endPage < total_pages - 1) {
            html += `<span style="padding: 8px 4px; color: #666;">...</span>`;
        }
        html += `<button data-gde-onclick="${functionName}(${total_pages})" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">${total_pages}</button>`;
    }
    
    // Кнопка "Следующая"
    if (current_page < total_pages) {
        html += `<button data-gde-onclick="${functionName}(${current_page + 1})" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">След ›</button>`;
    }
    
    html += `
            </div>
        </div>
    `;
    
    return html;
}

// Переменные для чата
let currentConversationId = null;
let currentPropertyId = null;

// Функции для отзывов
function loadReviews(page = 1) {
    const reviewsContent = document.getElementById('reviews-content');
    const reviewsPagination = document.getElementById('reviews-pagination');
    
    // Получаем настройки пагинации
    const reviewsPerPage = localStorage.getItem('reviewsPerPage') || 5;
    
    fetch(`${BASE_URL}/api/reviews.php?guest_reviews=1&page=${page}&limit=${reviewsPerPage}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.reviews.length === 0) {
                    reviewsContent.innerHTML = `
                        <div style="text-align: center; padding: 60px 20px; color: #718096;">
                            <div style="font-size: 4rem; margin-bottom: 20px;">⭐</div>
                            <h3 style="margin-bottom: 15px; color: #4a5568;">Отзывов пока нет</h3>
                            <p style="margin-bottom: 30px;">После проживания вы сможете оставить отзыв о качестве обслуживания</p>
                        </div>
                    `;
                    reviewsPagination.style.display = 'none';
                } else {
                    let reviewsHtml = '';
                    data.reviews.forEach(review => {
                        const stars = '⭐'.repeat(review.rating);
                        const canEdit = false;
                        const createdDate = new Date(review.created_at).toLocaleDateString('ru-RU');
                        
                        reviewsHtml += `
                            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                                    <div>
                                        <h4 style="margin: 0 0 5px 0; color: #2d3748;">${gdeEscapeHtml(review.property_name)}</h4>
                                        <p style="margin: 0; color: #718096; font-size: 0.9rem;">${gdeEscapeHtml(review.city)}</p>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 1.2rem; margin-bottom: 5px;">${stars}</div>
                                        <div style="color: #718096; font-size: 0.8rem;">${createdDate}</div>
                                    </div>
                                </div>
                                <p style="color: #4a5568; line-height: 1.6; margin-bottom: 15px;">${gdeEscapeHtml(review.review_text)}</p>
                                ${canEdit ? `
                                    <div style="display: flex; gap: 10px;">
                                        <button data-gde-onclick="editReview(${review.id}, '${gdeEscapeHtml(review.property_name)}', '${gdeEscapeHtml(review.city)}', ${review.rating}, '${review.review_text.replace(/'/g, "\\'")}')" 
                                                style="padding: 8px 16px; background: #667eea; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                                            ✏️ Редактировать
                                        </button>
                                        <button data-gde-onclick="deleteReview(${review.id})" 
                                                style="padding: 8px 16px; background: #e53e3e; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                                            🗑️ Удалить
                                        </button>
                                    </div>
                                ` : `
                                    <div style="color: #718096; font-size: 0.8rem; font-style: italic;">
                                        Срок редактирования истек (7 дней)
                                    </div>
                                `}
                            </div>
                        `;
                    });
                    
                    reviewsContent.innerHTML = reviewsHtml;
                    
                    // Создаем пагинацию
                    if (data.pagination.pages > 1) {
                        createReviewsPagination(data.pagination);
                        reviewsPagination.style.display = 'block';
                    } else {
                        reviewsPagination.style.display = 'none';
                    }
                }
            } else {
                reviewsContent.innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; color: #e53e3e;">
                        <h3>Ошибка загрузки отзывов</h3>
                        <p>${data.error}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            reviewsContent.innerHTML = `
                <div style="text-align: center; padding: 40px 20px; color: #e53e3e;">
                    <h3>Ошибка загрузки отзывов</h3>
                    <p>Произошла ошибка при загрузке данных</p>
                </div>
            `;
        });
}

function createReviewsPagination(pagination) {
    const paginationContainer = document.getElementById('reviews-pagination');
    let paginationHtml = '';
    
    // Предыдущая страница
    if (pagination.page > 1) {
        paginationHtml += `<button data-gde-onclick="loadReviews(${pagination.page - 1})" style="margin: 0 5px; padding: 8px 12px; border: 1px solid #e2e8f0; background: white; border-radius: 6px; cursor: pointer;">‹ Назад</button>`;
    }
    
    // Номера страниц
    for (let i = 1; i <= pagination.pages; i++) {
        const isActive = i === pagination.page;
        paginationHtml += `<button data-gde-onclick="loadReviews(${i})" style="margin: 0 5px; padding: 8px 12px; border: 1px solid #e2e8f0; background: ${isActive ? '#667eea' : 'white'}; color: ${isActive ? 'white' : '#4a5568'}; border-radius: 6px; cursor: pointer;">${i}</button>`;
    }
    
    // Следующая страница
    if (pagination.page < pagination.pages) {
        paginationHtml += `<button data-gde-onclick="loadReviews(${pagination.page + 1})" style="margin: 0 5px; padding: 8px 12px; border: 1px solid #e2e8f0; background: white; border-radius: 6px; cursor: pointer;">Вперед ›</button>`;
    }
    
    paginationContainer.innerHTML = paginationHtml;
}

function editReview(reviewId, propertyName, propertyCity, rating, reviewText) {
    document.getElementById('edit-review-id').value = reviewId;
    document.getElementById('edit-property-name').textContent = propertyName;
    document.getElementById('edit-property-city').textContent = propertyCity;
    document.getElementById('edit-rating').value = rating;
    document.getElementById('edit-review-text').value = reviewText;
    
    // Устанавливаем звездочки
    const stars = document.querySelectorAll('#edit-rating-stars .star');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
    
    document.getElementById('editReviewModal').style.display = 'flex';
}

function closeEditReviewModal() {
    document.getElementById('editReviewModal').style.display = 'none';
}

function deleteReview(reviewId) {
    if (confirm('Вы уверены, что хотите удалить этот отзыв?')) {
        fetch(`${BASE_URL}/api/reviews.php?review_id=${reviewId}`, {
            method: 'DELETE'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Отзыв успешно удален');
                loadReviews();
            } else {
                alert('Ошибка: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Произошла ошибка при удалении отзыва');
        });
    }
}

// Функции для чата
function loadConversations() {
    const conversationsList = document.getElementById('conversations-list');
    
    fetch(`${BASE_URL}/api/chat.php?conversations=1`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.conversations.length === 0) {
                    conversationsList.innerHTML = `
                        <div style="text-align: center; padding: 40px 20px; color: #718096;">
                            <div style="font-size: 3rem; margin-bottom: 15px;">💬</div>
                            <p>Разговоров пока нет</p>
                            <p style="font-size: 0.9rem; margin-top: 10px;">Начните общение с отелем на странице объекта</p>
                        </div>
                    `;
                } else {
                    // Очищаем контейнер
                    conversationsList.innerHTML = '';
                    
                    data.conversations.forEach(conversation => {
                        const lastMessageTime = conversation.last_message_time ? 
                            new Date(conversation.last_message_time).toLocaleDateString('ru-RU') : '';
                        
                        // Создаем элемент разговора
                        const conversationDiv = document.createElement('div');
                        conversationDiv.className = 'conversation-item';
                        conversationDiv.style.cssText = 'margin-bottom: 15px; padding: 20px; border-radius: 15px; cursor: pointer; transition: all 0.3s ease; background: #f8f9fa; border: 2px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05);';
                        
                        // Добавляем обработчики событий
                        conversationDiv.addEventListener('click', function() {
                            console.log('Клик по разговору:', conversation.id, conversation.property_name, conversation.city);
                            openChatPage(conversation.id, conversation.property_name, conversation.city);
                        });
                        
                        conversationDiv.addEventListener('mouseover', function() {
                            this.style.background = '#e6f3ff';
                            this.style.borderColor = '#667eea';
                            this.style.transform = 'translateY(-2px)';
                        });
                        
                        conversationDiv.addEventListener('mouseout', function() {
                            this.style.background = '#f8f9fa';
                            this.style.borderColor = '#e2e8f0';
                            this.style.transform = 'translateY(0)';
                        });
                        
                        // Создаем содержимое
                        let unreadBadge = '';
                        if (conversation.unread_count > 0) {
                            unreadBadge = '<span style="background: #e53e3e; color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.8rem; margin-left: 5px;">' + conversation.unread_count + '</span>';
                        }
                        
                        let timeDiv = '';
                        if (lastMessageTime) {
                            timeDiv = '<div style="color: #a0aec0; font-size: 0.85rem; margin-bottom: 5px;">⏰ ' + lastMessageTime + '</div>';
                        }
                        
                        let messageDiv = '';
                        if (conversation.last_message) {
                            messageDiv = '<div style="color: #4a5568; font-size: 0.95rem; line-height: 1.4;"><strong>Последнее сообщение:</strong><br>"' + gdeEscapeHtml(conversation.last_message) + '"</div>';
                        } else {
                            messageDiv = '<div style="color: #a0aec0; font-size: 0.9rem; font-style: italic;">Нет сообщений. Начните разговор!</div>';
                        }
                        
                        conversationDiv.innerHTML = 
                            '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">' +
                                '<div style="display: flex; align-items: center; flex: 1;">' +
                                    '<div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px; font-size: 1.5rem;">🏨</div>' +
                                    '<div style="flex: 1;">' +
                                        '<h3 style="margin: 0 0 5px 0; color: #2d3748; font-size: 1.3rem; font-weight: 600; display: flex; align-items: center;">' +
                                            gdeEscapeHtml(conversation.property_name) + unreadBadge +
                                        '</h3>' +
                                        '<p style="margin: 0; color: #718096; font-size: 1rem; display: flex; align-items: center;">' +
                                            '<span style="margin-right: 8px;">📍</span>' + gdeEscapeHtml(conversation.city) +
                                        '</p>' +
                                    '</div>' +
                                '</div>' +
                                '<div style="text-align: right;">' +
                                    timeDiv +
                                    '<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 8px 16px; border-radius: 20px; font-size: 0.9rem; font-weight: 600;">' +
                                        '💬 Открыть чат' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                            '<div style="padding: 15px; background: rgba(248,249,250,0.8); border-radius: 10px; border-left: 4px solid #667eea;">' +
                                messageDiv +
                            '</div>';
                        
                        // Добавляем элемент в контейнер
                        conversationsList.appendChild(conversationDiv);
                    });
                }
            } else {
                conversationsList.innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; color: #e53e3e;">
                        <p>Ошибка загрузки разговоров</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            conversationsList.innerHTML = `
                <div style="text-align: center; padding: 40px 20px; color: #e53e3e;">
                    <p>Ошибка загрузки разговоров</p>
                </div>
            `;
        });
}

function openChatPage(conversationId, propertyName, propertyCity) {
    console.log('openChatPage вызвана с параметрами:', conversationId, propertyName, propertyCity);
    console.log('BASE_URL:', BASE_URL);
    // Открываем страницу чата в новой вкладке
    const chatUrl = `${BASE_URL}/chat.php?conversation_id=${conversationId}&property_name=${encodeURIComponent(propertyName)}&property_city=${encodeURIComponent(propertyCity)}`;
    console.log('Открываем URL:', chatUrl);
    window.open(chatUrl, '_blank');
}

function selectConversation(conversationId, propertyName, propertyCity) {
    currentConversationId = conversationId;
    
    // Обновляем заголовок чата
    document.getElementById('chat-title').textContent = propertyName;
    document.getElementById('chat-subtitle').textContent = propertyCity;
    document.getElementById('chat-header').style.display = 'block';
    document.getElementById('chat-input-area').style.display = 'block';
    
    // Загружаем сообщения
    loadMessages(conversationId);
}

function loadMessages(conversationId) {
    const chatMessages = document.getElementById('chat-messages');
    
    fetch(`${BASE_URL}/api/chat.php?messages=1&conversation_id=${conversationId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.messages.length === 0) {
                    chatMessages.innerHTML = `
                        <div style="text-align: center; padding: 40px 20px; color: #718096;">
                            <div style="font-size: 3rem; margin-bottom: 15px;">💬</div>
                            <p>Сообщений пока нет</p>
                            <p style="font-size: 0.9rem;">Начните разговор!</p>
                        </div>
                    `;
                } else {
                    let messagesHtml = '';
                    data.messages.forEach(message => {
                        const isOwn = message.sender_type === 'guest';
                        const messageTime = new Date(message.created_at).toLocaleString('ru-RU');
                        
                        messagesHtml += `
                            <div style="margin-bottom: 20px; display: flex; ${isOwn ? 'justify-content: flex-end' : 'justify-content: flex-start'}; animation: fadeInUp 0.3s ease;">
                                <div style="max-width: 75%; position: relative;">
                                    ${!isOwn ? `<div style="font-weight: 600; font-size: 0.85rem; margin-bottom: 8px; color: #667eea; display: flex; align-items: center;"><span style="margin-right: 6px;">👤</span>${gdeEscapeHtml(message.sender_name)}</div>` : ''}
                                    <div style="padding: 16px 20px; border-radius: ${isOwn ? '20px 20px 6px 20px' : '20px 20px 20px 6px'}; ${isOwn ? 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);' : 'background: white; border: 1px solid #e2e8f0; color: #2d3748; box-shadow: 0 2px 8px rgba(0,0,0,0.08);'} position: relative;">
                                        <div style="line-height: 1.5; font-size: 15px; word-wrap: break-word;">${gdeEscapeHtml(message.message).replace(/\n/g, '<br>')}</div>
                                        <div style="font-size: 0.75rem; margin-top: 8px; opacity: 0.8; text-align: right;">
                                            ${isOwn ? '✓' : '📨'} ${messageTime}
                                        </div>
                                        ${isOwn ? '<div style="position: absolute; bottom: -6px; right: 15px; width: 0; height: 0; border-left: 12px solid transparent; border-right: 0; border-top: 12px solid #764ba2;"></div>' : '<div style="position: absolute; bottom: -6px; left: 15px; width: 0; height: 0; border-right: 12px solid transparent; border-left: 0; border-top: 12px solid #e2e8f0;"></div>'}
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    chatMessages.innerHTML = messagesHtml;
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }
                
                // Обновляем список разговоров (для счетчика непрочитанных)
                loadConversations();
            } else {
                chatMessages.innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; color: #e53e3e;">
                        <p>Ошибка загрузки сообщений</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            chatMessages.innerHTML = `
                <div style="text-align: center; padding: 40px 20px; color: #e53e3e;">
                    <p>Ошибка загрузки сообщений</p>
                </div>
            `;
        });
}

function sendMessage() {
    const messageInput = document.getElementById('chat-message-input');
    const message = messageInput.value.trim();
    
    if (!message || !currentConversationId) {
        return;
    }
    
    const sendBtn = document.getElementById('chat-send-btn');
    sendBtn.disabled = true;
    sendBtn.textContent = 'Отправляем...';
    
    fetch(`${BASE_URL}/api/chat.php`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            conversation_id: currentConversationId,
            message: message,
            property_id: currentPropertyId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageInput.value = '';
            loadMessages(currentConversationId);
        } else {
            alert('Ошибка: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при отправке сообщения');
    })
    .finally(() => {
        sendBtn.disabled = false;
        sendBtn.textContent = 'Отправить';
    });
}

// Обработка Enter в поле ввода сообщения
document.addEventListener('DOMContentLoaded', function() {
    const messageInput = document.getElementById('chat-message-input');
    if (messageInput) {
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    }
});

// Обновляем функцию showSection для загрузки данных
const originalShowSection = showSection;
showSection = function(sectionName) {
    originalShowSection(sectionName);
    
    // Загружаем данные для соответствующих секций
    if (sectionName === 'reviews') {
        loadReviews();
    } else if (sectionName === 'chat') {
        loadConversations();
        
        // Проверяем URL параметры для автоматического начала чата
        const urlParams = new URLSearchParams(window.location.search);
        const propertyId = urlParams.get('property');
        if (propertyId) {
            currentPropertyId = propertyId;
            // Можно добавить логику для автоматического создания разговора
        }
    }
};

// Обработчики для модального окна редактирования отзыва
document.addEventListener('DOMContentLoaded', function() {
    // Обработка рейтинга звездочками в модальном окне редактирования
    const editStars = document.querySelectorAll('#edit-rating-stars .star');
    editStars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            document.getElementById('edit-rating').value = rating;
            
            editStars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.add('active');
                } else {
                    s.classList.remove('active');
                }
            });
        });
    });
    
    // Отправка формы редактирования отзыва
    document.getElementById('editReviewForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            review_id: document.getElementById('edit-review-id').value,
            rating: document.getElementById('edit-rating').value,
            review_text: document.getElementById('edit-review-text').value
        };
        
        if (!formData.rating) {
            alert('Пожалуйста, поставьте оценку');
            return;
        }
        
        const submitBtn = document.querySelector('#editReviewForm .btn-submit');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Сохраняем...';
        
        fetch(`${BASE_URL}/api/reviews.php`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Отзыв успешно обновлен!');
                closeEditReviewModal();
                loadReviews();
            } else {
                alert('Ошибка: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Произошла ошибка при обновлении отзыва');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Сохранить изменения';
        });
    });
});

// Загружаем настройки при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    loadPaginationSettings();
});
</script>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
