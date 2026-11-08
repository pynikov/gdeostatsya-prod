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

<div class="bookings-module">
    <div class="module-header">
        <h2>📨 Заявки на бронирование</h2>
        <p>Управление заявками на ваши объекты</p>
    </div>
    
    <div class="bookings-filters" style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
        <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
            <div>
                <label for="status-filter" style="margin-right: 5px; font-weight: 500;">Статус:</label>
                <select id="status-filter" data-gde-onchange="filterBookings()" style="padding: 5px 10px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">Все</option>
                    <option value="new">🆕 Новые</option>
                    <option value="in_discussion">💬 В обсуждении</option>
                    <option value="confirmed">✅ Подтверждены</option>
                    <option value="cancelled">❌ Отменены</option>
                    <option value="completed">🏁 Завершены</option>
                </select>
            </div>
            <div>
                <label for="property-filter" style="margin-right: 5px; font-weight: 500;">Объект:</label>
                <select id="property-filter" data-gde-onchange="filterBookings()" style="padding: 5px 10px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">Все объекты</option>
                </select>
            </div>
            <button data-gde-onclick="loadOwnerBookings()" style="background: #007bff; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                🔄 Обновить
            </button>
        </div>
    </div>
    
    <div id="bookings-content">
        <div style="text-align: center; padding: 60px 20px; color: #718096;">
            <div style="font-size: 4rem; margin-bottom: 20px;">⏳</div>
            <h3 style="margin-bottom: 15px; color: #4a5568;">Загружаем заявки...</h3>
        </div>
    </div>
</div>

<!-- Модальное окно чата -->
<div id="chatModal" class="chat-modal" role="dialog" aria-modal="true" aria-labelledby="owner-booking-chat-title" aria-hidden="true" tabindex="-1" style="display: none;">
    <div class="chat-modal-content">
        <div class="chat-header">
            <h3 id="owner-booking-chat-title">💬 Чат по заявке</h3>
            <button type="button" class="chat-close" aria-label="Закрыть чат" data-gde-onclick="closeChatModal()">&times;</button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <!-- Сообщения будут загружены динамически -->
        </div>
        <div class="chat-input">
            <input type="text" id="chatMessageInput" aria-label="Сообщение по заявке" placeholder="Введите сообщение..." maxlength="1000">
            <button data-gde-onclick="sendChatMessage()">Отправить</button>
        </div>
    </div>
</div>

<style>
.bookings-module {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.module-header h2 {
    margin: 0 0 5px 0;
    color: #2d3748;
    font-size: 1.5rem;
}

.module-header p {
    margin: 0 0 20px 0;
    color: #718096;
}

.booking-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.booking-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.booking-guest-info h3 {
    margin: 0 0 5px 0;
    color: #2d3748;
    font-size: 1.2rem;
}

.booking-guest-info p {
    margin: 0;
    color: #718096;
    font-size: 0.9rem;
}

.booking-status {
    display: flex;
    align-items: center;
    gap: 10px;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    color: white;
}

.unread-badge {
    background: #e53e3e;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
}

.booking-details {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.booking-detail {
    display: flex;
    align-items: center;
    gap: 5px;
}

.booking-message {
    background: #f7fafc;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    border-left: 4px solid #667eea;
}

.booking-message p {
    margin: 0;
    color: #4a5568;
    font-style: italic;
}

.booking-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.btn {
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
}

.btn-success {
    background: #38a169;
    color: white;
}

.btn-success:hover {
    background: #2f855a;
}

.btn-danger {
    background: #e53e3e;
    color: white;
}

.btn-danger:hover {
    background: #c53030;
}

.booking-meta {
    margin-top: 10px;
    font-size: 0.8rem;
    color: #a0aec0;
}

@media (max-width: 768px) {
    .booking-header {
        flex-direction: column;
        gap: 10px;
    }
    
    .booking-details {
        flex-direction: column;
        gap: 10px;
    }
    
    .booking-actions {
        justify-content: center;
    }
    
    .bookings-filters > div {
        flex-direction: column;
        gap: 10px;
    }
}

/* Стили для чата */
.chat-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-modal-content {
    background: white;
    border-radius: 12px;
    width: 90%;
    max-width: 600px;
    height: 80%;
    max-height: 600px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.chat-header {
    padding: 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8f9fa;
    border-radius: 12px 12px 0 0;
}

.chat-header h3 {
    margin: 0;
    color: #2d3748;
}

.chat-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #718096;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s;
}

.chat-close:hover {
    background: #e2e8f0;
    color: #2d3748;
}

.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.chat-message {
    max-width: 80%;
    padding: 12px 16px;
    border-radius: 12px;
    word-wrap: break-word;
}

.guest-message {
    align-self: flex-start;
    background: #f7fafc;
    border: 1px solid #e2e8f0;
}

.owner-message {
    align-self: flex-end;
    background: #3182ce;
    color: white;
}

.message-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
    font-size: 0.85rem;
}

.message-time {
    opacity: 0.7;
    font-size: 0.75rem;
}

.message-text {
    line-height: 1.4;
}

.chat-input {
    padding: 20px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 10px;
    background: #f8f9fa;
    border-radius: 0 0 12px 12px;
}

.chat-input input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
}

.chat-input input:focus {
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
}

.chat-input button {
    padding: 12px 20px;
    background: #3182ce;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: background-color 0.2s;
}

.chat-input button:hover {
    background: #2c5aa0;
}

.chat-input button:disabled {
    background: #a0aec0;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .chat-modal-content {
        width: 95%;
        height: 90%;
        margin: 20px;
    }
    
    .chat-message {
        max-width: 90%;
    }
}
</style>

<script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">(() => {
'use strict';
const moduleRoot = document.querySelector('.bookings-module');
if (!moduleRoot) return;
const moduleHost = moduleRoot.parentElement;
const lifetime = new AbortController();
let bookingsRequest = null;
let chatRequest = null;
const isCurrent = () => moduleRoot.isConnected && moduleHost.querySelector('.bookings-module') === moduleRoot;
const ownerBookingsElement = id => isCurrent() ? moduleHost.querySelector('#' + id) : null;
const observer = new MutationObserver(() => {
    if (isCurrent()) return;
    lifetime.abort();
    bookingsRequest?.abort();
    chatRequest?.abort();
    observer.disconnect();
});
observer.observe(moduleHost, {childList:true});

let allBookings = [];
let filteredBookings = [];
let currentChatRequestId = null;
let chatReturnTarget = null;
let currentPagination = null;

// Функция для загрузки заявок владельца
async function loadOwnerBookings(page = 1) {
    const bookingsContent = ownerBookingsElement('bookings-content');
    if (!bookingsContent) return;
    const statusControl = ownerBookingsElement('status-filter');
    const propertyControl = ownerBookingsElement('property-filter');
    if (!statusControl || !propertyControl) return;
    bookingsRequest?.abort();
    const request = new AbortController();
    bookingsRequest = request;
    try {
        // Получаем фильтры
        const statusFilter = statusControl.value;
        const propertyFilter = propertyControl.value;
        
        // Формируем URL с параметрами
        let url = `${window.location.origin}/api/booking-requests.php?page=${page}`;
        if (statusFilter) url += `&status=${statusFilter}`;
        if (propertyFilter) url += `&property_id=${propertyFilter}`;
        
        const response = await fetch(url, {signal:request.signal});
        const data = await response.json();
        if (!isCurrent() || !bookingsContent.isConnected || bookingsRequest !== request || request.signal.aborted) return;
        if (data.success) {
            allBookings = data.requests;
            filteredBookings = data.requests; // Заполняем filteredBookings
            currentPagination = data.pagination;
            
            // Заполняем фильтр объектов только при первой загрузке
            if (page === 1 && !statusFilter && !propertyFilter) {
                populatePropertyFilter();
            }
            
            // Отображаем заявки
            displayBookings();
        } else {
            showError('Ошибка загрузки: ' + (data.error || 'Неизвестная ошибка'));
        }
        
    } catch (error) {
        if (error.name === 'AbortError' || !isCurrent() || bookingsRequest !== request) return;
        console.error('Ошибка при загрузке заявок:', error);
        showError('Не удалось загрузить заявки');
    }
}

// Функция для заполнения фильтра объектов
function populatePropertyFilter() {
    const propertyFilter = ownerBookingsElement('property-filter');
    if (!propertyFilter) return;
    const properties = [...new Set(allBookings.map(booking => ({
        id: booking.property_id,
        name: booking.property_name
    })))];
    
    // Очищаем существующие опции (кроме "Все объекты")
    propertyFilter.innerHTML = '<option value="">Все объекты</option>';
    
    properties.forEach(property => {
        const option = document.createElement('option');
        option.value = property.id;
        option.textContent = property.name;
        propertyFilter.appendChild(option);
    });
}

function ownerBookingId(value) {
    const number = Number(value);
    return Number.isSafeInteger(number) && number > 0 ? number : 0;
}

function ownerBookingPlural(value, forms) {
    const number = Math.abs(Math.trunc(Number(value) || 0));
    const lastTwo = number % 100;
    const last = number % 10;
    return forms[lastTwo >= 11 && lastTwo <= 14 ? 2 : last === 1 ? 0 : last >= 2 && last <= 4 ? 1 : 2];
}

// Функция для отображения заявок
function displayBookings() {
    const bookingsContent = ownerBookingsElement('bookings-content');
    if (!bookingsContent) return;
    
    if (filteredBookings.length === 0) {
        bookingsContent.innerHTML = `
            <div style="text-align: center; padding: 60px 20px; color: #718096;">
                <div style="font-size: 4rem; margin-bottom: 20px;">📋</div>
                <h3 style="margin-bottom: 15px; color: #4a5568;">Заявок не найдено</h3>
                <p>Пока нет заявок на бронирование ваших объектов</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    
    filteredBookings.forEach(booking => {
        const statusCode = ['new','in_discussion','confirmed','cancelled','completed'].includes(booking.status) ? booking.status : 'unknown';
        const statusInfo = getStatusInfo(statusCode);
        const bookingId = ownerBookingId(booking.id);
        const nights = Math.max(0, Math.trunc(Number(booking.nights_count) || 0));
        const guests = Math.max(0, Math.trunc(Number(booking.guests_count) || 0));
        const unread = Math.max(0, Math.trunc(Number(booking.unread_by_owner) || 0));
        const unreadBadge = unread > 0 ? 
            `<span class="unread-badge">${unread}</span>` : '';
        
        html += `
            <div class="booking-card">
                <div class="booking-header">
                    <div class="booking-guest-info">
                        <h3>👤 ${gdeEscapeHtml(booking.first_name)} ${gdeEscapeHtml(booking.last_name)}</h3>
                        <p>🏨 ${gdeEscapeHtml(booking.property_name)} • ${gdeEscapeHtml(booking.city)}</p>
                        <p>📧 ${gdeEscapeHtml(booking.guest_email)} • 📞 ${gdeEscapeHtml(booking.guest_phone || 'Не указан')}</p>
                    </div>
                    <div class="booking-status">
                        <span class="status-badge" data-status="${statusCode}">
                            ${statusInfo.icon} ${statusInfo.text}
                        </span>
                        ${unreadBadge}
                    </div>
                </div>
                
                <div class="booking-details">
                    <div class="booking-detail">
                        <span>📅</span>
                        <span>${gdeEscapeHtml(booking.check_in_formatted)} - ${gdeEscapeHtml(booking.check_out_formatted)}</span>
                        <span style="color: #718096; font-size: 0.9rem;">(${nights} ${ownerBookingPlural(nights, ['ночь','ночи','ночей'])})</span>
                    </div>
                    <div class="booking-detail">
                        <span>👥</span>
                        <span>${guests} ${ownerBookingPlural(guests, ['гость','гостя','гостей'])}</span>
                    </div>
                </div>
                
                ${booking.initial_message ? `
                    <div class="booking-message">
                        <p>"${gdeEscapeHtml(booking.initial_message)}"</p>
                    </div>
                ` : ''}
                
                <div class="booking-actions">
                    <button data-gde-onclick="openBookingChat(${bookingId})" class="btn btn-primary">
                        💬 Открыть чат
                    </button>
                    ${booking.status === 'new' || booking.status === 'in_discussion' ? `
                        <button data-gde-onclick="confirmBooking(${bookingId})" class="btn btn-success">
                            ✅ Подтвердить
                        </button>
                        <button data-gde-onclick="rejectBooking(${bookingId})" class="btn btn-danger">
                            ❌ Отклонить
                        </button>
                    ` : ''}
                </div>
                
                <div class="booking-meta">
                    Создана: ${gdeEscapeHtml(booking.created_formatted)}
                </div>
            </div>
        `;
    });
    
    // Добавляем пагинацию если есть
    if (currentPagination && currentPagination.total_pages > 1) {
        html += createOwnerPagination(currentPagination);
    }
    
    const focusedAction = bookingsContent.contains(document.activeElement)
        ? document.activeElement.getAttribute('data-gde-onclick') : null;
    bookingsContent.innerHTML = html;
    if (focusedAction) {
        [...bookingsContent.querySelectorAll('button[data-gde-onclick]')]
            .find(button => !button.disabled && button.getAttribute('data-gde-onclick') === focusedAction)?.focus({preventScroll:true});
    }
}

// Функция для фильтрации заявок
function filterBookings() {
    // Перезагружаем данные с новыми фильтрами
    loadOwnerBookings(1);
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

// Функция для подтверждения заявки
async function confirmBooking(requestId) {
    if (!isCurrent()) return;
    if (!confirm('Подтвердить эту заявку на бронирование?')) {
        return;
    }
    
    try {
        const response = await fetch(`${window.location.origin}/api/booking-requests.php`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                request_id: requestId,
                action: 'confirm'
            })
        });
        
        const data = await response.json();
        if (!isCurrent()) return;
        if (data.success) {
            showSuccess('Заявка подтверждена');
            loadOwnerBookings();
        } else {
            showError('Ошибка: ' + (data.error || 'Неизвестная ошибка'));
        }
    } catch (error) {
        if (error.name === 'AbortError' || !isCurrent()) return;
        console.error('Error:', error);
        showError('Произошла ошибка при подтверждении заявки');
    }
}

// Функция для отклонения заявки
async function rejectBooking(requestId) {
    if (!isCurrent()) return;
    if (!confirm('Отклонить эту заявку на бронирование?')) {
        return;
    }
    
    try {
        const response = await fetch(`${window.location.origin}/api/booking-requests.php`, {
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
        if (!isCurrent()) return;
        if (data.success) {
            showSuccess('Заявка отклонена');
            loadOwnerBookings();
        } else {
            showError('Ошибка: ' + (data.error || 'Неизвестная ошибка'));
        }
    } catch (error) {
        if (error.name === 'AbortError' || !isCurrent()) return;
        console.error('Error:', error);
        showError('Произошла ошибка при отклонении заявки');
    }
}

// Функция для открытия чата
function openBookingChat(requestId) {
    const modal = ownerBookingsElement('chatModal');
    if (!modal) return;
    requestId = ownerBookingId(requestId);
    if (!requestId) return;
    chatReturnTarget = document.activeElement;
    currentChatRequestId = requestId;
    modal.style.display = 'block';
    modal.setAttribute('aria-hidden', 'false');
    (chatFocusables(modal)[0] || modal).focus({preventScroll:true});
    loadChatMessages(requestId);
}

// Функция для показа ошибки
function showError(message) {
    const bookingsContent = ownerBookingsElement('bookings-content');
    if (!bookingsContent) return;
    bookingsContent.innerHTML = `
        <div style="text-align: center; padding: 60px 20px; color: #e53e3e;">
            <div style="font-size: 4rem; margin-bottom: 20px;">❌</div>
            <h3 style="margin-bottom: 15px;">Ошибка</h3>
            <p>${gdeEscapeHtml(message)}</p>
        </div>
    `;
}

// Функция для показа успеха
function showSuccess(message) {
    if (!isCurrent()) return;
    // Создаем временное уведомление
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #38a169;
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-weight: 500;
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Функции для работы с чатом
async function loadChatMessages(requestId) {
    if (!isCurrent()) return;
    chatRequest?.abort();
    const request = new AbortController();
    chatRequest = request;
    try {
        const response = await fetch(`${window.location.origin}/api/booking-messages.php?request_id=${requestId}`, {signal:request.signal});
        const data = await response.json();
        if (!isCurrent() || chatRequest !== request || request.signal.aborted || currentChatRequestId !== requestId) return;
        if (data.success) {
            displayChatMessages(data.messages);
            // Отмечаем сообщения как прочитанные
            // Read receipts remain unchanged in the portfolio demo.
        } else {
            showError('Ошибка загрузки сообщений: ' + (data.error || 'Неизвестная ошибка'));
        }
    } catch (error) {
        if (error.name === 'AbortError' || !isCurrent()) return;
        console.error('Error:', error);
        showError('Произошла ошибка при загрузке сообщений');
    }
}

function displayChatMessages(messages) {
    const messagesContainer = ownerBookingsElement('chatMessages');
    if (!messagesContainer) return;
    messagesContainer.innerHTML = '';
    
    messages.forEach(message => {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${message.sender_type === 'owner' ? 'owner-message' : 'guest-message'}`;
        
        const time = new Date(message.created_at).toLocaleString('ru-RU');
        const senderName = message.sender_type === 'owner' ? 'Вы' : message.sender_name;
        
        messageDiv.innerHTML = `
            <div class="message-header">
                <strong>${gdeEscapeHtml(senderName)}</strong>
                <span class="message-time">${time}</span>
            </div>
            <div class="message-text">${gdeEscapeHtml(message.message)}</div>
        `;
        
        messagesContainer.appendChild(messageDiv);
    });
    
    // Прокручиваем к последнему сообщению
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

async function sendChatMessage() {
    if (!isCurrent()) return;
    const messageInput = ownerBookingsElement('chatMessageInput');
    if (!messageInput) return;
    const message = messageInput.value.trim();
    
    if (!message) {
        return;
    }
    
    try {
        const response = await fetch(`${window.location.origin}/api/booking-messages.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                request_id: currentChatRequestId,
                message: message
            })
        });
        
        const data = await response.json();
        if (!isCurrent()) return;
        if (data.success) {
            messageInput.value = '';
            loadChatMessages(currentChatRequestId);
            // Обновляем список заявок для обновления счетчиков
            loadOwnerBookings();
        } else {
            showError('Ошибка отправки сообщения: ' + (data.error || 'Неизвестная ошибка'));
        }
    } catch (error) {
        if (error.name === 'AbortError' || !isCurrent()) return;
        console.error('Error:', error);
        showError('Произошла ошибка при отправке сообщения');
    }
}

async function markMessagesAsRead(requestId) {
    if (!isCurrent()) return;
    try {
        await fetch(`${window.location.origin}/api/booking-messages.php`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                request_id: requestId
            })
        });
    } catch (error) {
        if (error.name === 'AbortError' || !isCurrent()) return;
        console.error('Error marking messages as read:', error);
    }
}

function closeChatModal() {
    const modal = ownerBookingsElement('chatModal');
    if (!modal) return;
    chatRequest?.abort();
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    currentChatRequestId = null;
    const returnAction = chatReturnTarget?.getAttribute('data-gde-onclick');
    const returnTarget = chatReturnTarget?.isConnected ? chatReturnTarget : returnAction
        ? [...moduleRoot.querySelectorAll('button[data-gde-onclick]')].find(button => !button.disabled && button.getAttribute('data-gde-onclick') === returnAction)
        : null;
    returnTarget?.focus({preventScroll:true});
    chatReturnTarget = null;
    // Обновляем список заявок для обновления счетчиков
    loadOwnerBookings();
}

function chatFocusables(modal) {
    return [...modal.querySelectorAll('button:not(:disabled),input:not(:disabled):not([type=hidden]),select:not(:disabled),textarea:not(:disabled),a[href],[tabindex]:not([tabindex="-1"])')]
        .filter(element => element.getClientRects().length && getComputedStyle(element).visibility !== 'hidden');
}

document.addEventListener('keydown', function(event) {
    const modal = ownerBookingsElement('chatModal');
    if (!modal || modal.style.display === 'none') return;
    if (event.key === 'Escape') {
        event.preventDefault();
        event.stopPropagation();
        closeChatModal();
    } else if (event.key === 'Tab') {
        const elements = chatFocusables(modal), first = elements[0], last = elements[elements.length - 1];
        if (!first) { event.preventDefault(); modal.focus(); }
        else if (event.shiftKey && (document.activeElement === first || !modal.contains(document.activeElement))) {
            event.preventDefault(); last.focus();
        } else if (!event.shiftKey && (document.activeElement === last || !modal.contains(document.activeElement))) {
            event.preventDefault(); first.focus();
        }
    } else if (event.key === 'Enter' && event.target.id === 'chatMessageInput' && !event.target.disabled) {
        event.preventDefault();
        sendChatMessage();
    }
}, {capture:true, signal:lifetime.signal});

document.addEventListener('focusin', function(event) {
    const modal = ownerBookingsElement('chatModal');
    if (modal && modal.style.display !== 'none' && !modal.contains(event.target)) {
        (chatFocusables(modal)[0] || modal).focus({preventScroll:true});
    }
}, {signal:lifetime.signal});

// Создание пагинации для владельца
function createOwnerPagination(pagination) {
    const current_page = ownerBookingId(pagination.current_page) || 1;
    const total_pages = ownerBookingId(pagination.total_pages) || 1;
    const total_items = ownerBookingId(pagination.total_items);
    const items_per_page = ownerBookingId(pagination.items_per_page) || 10;
    const start = total_items && filteredBookings.length ? (current_page - 1) * items_per_page + 1 : 0;
    const end = start ? Math.min(start + filteredBookings.length - 1, total_items) : 0;
    
    if (total_pages <= 1) return '';
    
    let html = `
        <div class="owner-booking-pagination" style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; text-align: center;">
            <div style="margin-bottom: 15px; color: #666; font-size: 14px;">
                Показаны заявки ${start}–${end} из ${total_items}
            </div>
            <nav class="owner-booking-pagination-nav" aria-label="Страницы заявок" style="display: flex; justify-content: center; align-items: center; gap: 5px; flex-wrap: wrap;">
    `;
    
    // Кнопка "Предыдущая"
    if (current_page > 1) {
        html += `<button data-gde-onclick="loadOwnerBookings(${current_page - 1})" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">‹ Пред</button>`;
    }
    
    // Номера страниц
    const startPage = Math.max(1, current_page - 2);
    const endPage = Math.min(total_pages, current_page + 2);
    
    if (startPage > 1) {
        html += `<button data-gde-onclick="loadOwnerBookings(1)" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">1</button>`;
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
            html += `<span aria-current="page" style="${style}">${i}</span>`;
        } else {
            html += `<button data-gde-onclick="loadOwnerBookings(${i})" style="${style}">${i}</button>`;
        }
    }
    
    if (endPage < total_pages) {
        if (endPage < total_pages - 1) {
            html += `<span style="padding: 8px 4px; color: #666;">...</span>`;
        }
        html += `<button data-gde-onclick="loadOwnerBookings(${total_pages})" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">${total_pages}</button>`;
    }
    
    // Кнопка "Следующая"
    if (current_page < total_pages) {
        html += `<button data-gde-onclick="loadOwnerBookings(${current_page + 1})" style="padding: 8px 12px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; margin: 2px;">След ›</button>`;
    }
    
    html += `
            </nav>
        </div>
    `;
    
    return html;
}

// Функции для показа сообщений
function showError(message) {
    const bookingsContent = ownerBookingsElement('bookings-content');
    if (!bookingsContent) return;
    bookingsContent.innerHTML = `
        <div style="text-align: center; padding: 60px 20px; color: #e53e3e;">
            <div style="font-size: 4rem; margin-bottom: 20px;">❌</div>
            <h3 style="margin-bottom: 15px; color: #e53e3e;">Ошибка</h3>
            <p>${gdeEscapeHtml(message)}</p>
            <button data-gde-onclick="loadOwnerBookings()" style="margin-top: 20px; background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                🔄 Попробовать снова
            </button>
        </div>
    `;
}

function showSuccess(message) {
    if (!isCurrent()) return;
    // Показываем уведомление в верхней части страницы
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #38a169;
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10001;
        font-weight: 500;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Убираем уведомление через 3 секунды
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

Object.assign(window, {loadOwnerBookings, filterBookings, openBookingChat, confirmBooking, rejectBooking, sendChatMessage, closeChatModal});
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => loadOwnerBookings(), {once:true, signal:lifetime.signal});
} else {
    loadOwnerBookings();
}
})();
</script>
