<?php
require_once __DIR__ . '/includes/security.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

// Проверяем авторизацию
$is_guest = isset($_SESSION['guest_logged_in']) && $_SESSION['guest_logged_in'];
$is_owner = isset($_SESSION['owner_logged_in']) && $_SESSION['owner_logged_in'];

if (!$is_guest && !$is_owner) {
    header('Location: /login.php');
    exit;
}

$conversation_id = $_GET['conversation_id'] ?? null;
$property_name = 'Чат';
$property_city = '';

if (!$conversation_id) {
    header('Location: '.($is_owner?'/owners?tab=bookings':'/guest-dashboard#chat'));
    exit;
}

// Проверяем доступ к разговору
if ($is_guest) {
    $stmt = $pdo->prepare("SELECT c.id,p.name property_name,p.city property_city FROM chat_conversations c JOIN properties p ON p.id=c.property_id WHERE c.id = ? AND c.guest_id = ?");
    $stmt->execute([$conversation_id, $_SESSION['guest_id']]);
} else {
    $stmt = $pdo->prepare("SELECT c.id,p.name property_name,p.city property_city FROM chat_conversations c JOIN properties p ON p.id=c.property_id WHERE c.id = ? AND c.owner_id = ?");
    $stmt->execute([$conversation_id, $_SESSION['owner_id']]);
}

$conversation=$stmt->fetch(PDO::FETCH_ASSOC);
if (!$conversation) {
    header('Location: '.($is_owner?'/owners?tab=bookings':'/guest-dashboard#chat'));
    exit;
}

$property_name=$conversation['property_name'];$property_city=$conversation['property_city'];
$page_title = "Чат: {$property_name}";
include __DIR__ . '/includes/header.php';
?>

<style>
        .chat-container {
            max-width: 1200px;
            margin: 20px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            height: 80vh;
            display: flex;
            flex-direction: column;
        }
        
        .chat-header {
            padding: 20px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .chat-header h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .chat-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 1rem;
        }
        
        .chat-messages {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
            background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        }
        
        .chat-input-area {
            padding: 25px 30px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-top: 1px solid #e2e8f0;
        }
        
        .message {
            margin-bottom: 20px;
            display: flex;
            animation: fadeInUp 0.3s ease;
        }
        
        .message.own {
            justify-content: flex-end;
        }
        
        .message-content {
            max-width: 75%;
            position: relative;
        }
        
        .message-bubble {
            padding: 16px 20px;
            border-radius: 20px;
            position: relative;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .message.own .message-bubble {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px 20px 6px 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .message:not(.own) .message-bubble {
            background: white;
            border: 1px solid #e2e8f0;
            color: #2d3748;
            border-radius: 20px 20px 20px 6px;
        }
        
        .message-sender {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 8px;
            color: #667eea;
            display: flex;
            align-items: center;
        }
        
        .message-text {
            line-height: 1.5;
            font-size: 15px;
            word-wrap: break-word;
            margin-bottom: 8px;
        }
        
        .message-time {
            font-size: 0.75rem;
            opacity: 0.8;
            text-align: right;
        }
        
        .input-container {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }
        
        .input-wrapper {
            flex: 1;
            position: relative;
        }
        
        .message-input {
            width: 100%;
            min-height: 50px;
            max-height: 120px;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 25px;
            font-size: 15px;
            outline: none;
            resize: none;
            font-family: inherit;
            line-height: 1.4;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .message-input:focus {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        
        .input-hint {
            position: absolute;
            bottom: 8px;
            right: 15px;
            font-size: 11px;
            color: #a0aec0;
        }
        
        .send-button {
            padding: 15px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            min-width: 120px;
        }
        
        .send-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .back-button {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            background: rgba(255,255,255,0.3);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .loading {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }
        
        .loading-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.7;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }
    </style>

<div class="chat-container">
        <div class="chat-header">
            <div>
                <h1>🏨 <?= htmlspecialchars($property_name) ?></h1>
                <?php if ($property_city): ?>
                    <p>📍 <?= htmlspecialchars($property_city) ?></p>
                <?php endif; ?>
            </div>
            <button class="back-button" data-gde-onclick="window.close()">
                ← Закрыть чат
            </button>
        </div>
        
        <div id="chat-messages" class="chat-messages">
            <div class="loading">
                <div class="loading-icon">💬</div>
                <h3>Загружаем сообщения...</h3>
                <p>Пожалуйста, подождите</p>
            </div>
        </div>
        
        <div class="chat-input-area">
            <div class="input-container">
                <div class="input-wrapper">
                    <textarea id="message-input" class="message-input" placeholder="Введите ваше сообщение..." 
                           data-gde-onkeypress="if(event.key==='Enter' && !event.shiftKey){event.preventDefault(); sendMessage();}"
                           data-gde-oninput="this.style.height='50px'; this.style.height=Math.min(this.scrollHeight, 120)+'px';"></textarea>
                    <div class="input-hint">
                        Enter - отправить, Shift+Enter - новая строка
                    </div>
                </div>
                <button class="send-button" data-gde-onclick="sendMessage()">
                    📤 Отправить
                </button>
            </div>
        </div>
    </div>

    <script nonce="<?=gde_e(GDE_SCRIPT_NONCE)?>" data-gde-trusted="static">
        const BASE_URL = '<?= BASE_URL ?>';
        const conversationId = <?= (int)$conversation_id ?>;
        let isGuest = <?= $is_guest ? 'true' : 'false' ?>;
        
        // Загружаем сообщения при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            loadMessages();
            // Обновляем сообщения каждые 3 секунды
            setInterval(loadMessages, 3000);
        });
        
        function loadMessages() {
            const chatMessages = document.getElementById('chat-messages');
            
            fetch(`${BASE_URL}/api/chat.php?messages=1&conversation_id=${conversationId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.messages.length === 0) {
                            chatMessages.innerHTML = `
                                <div class="loading">
                                    <div style="font-size: 3rem; margin-bottom: 15px;">💬</div>
                                    <h3>Сообщений пока нет</h3>
                                    <p>Начните разговор!</p>
                                </div>
                            `;
                        } else {
                            let messagesHtml = '';
                            data.messages.forEach(message => {
                                const isOwn = (isGuest && message.sender_type === 'guest') || (!isGuest && message.sender_type === 'owner');
                                const messageTime = new Date(message.created_at).toLocaleString('ru-RU');
                                
                                messagesHtml += `
                                    <div class="message ${isOwn ? 'own' : ''}">
                                        <div class="message-content">
                                            ${!isOwn ? `<div class="message-sender"><span style="margin-right: 6px;">👤</span>${gdeEscapeHtml(message.sender_name)}</div>` : ''}
                                            <div class="message-bubble">
                                                <div class="message-text">${gdeEscapeHtml(message.message).replace(/\n/g, '<br>')}</div>
                                                <div class="message-time">
                                                    ${isOwn ? '✓' : '📨'} ${messageTime}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                            
                            chatMessages.innerHTML = messagesHtml;
                            chatMessages.scrollTop = chatMessages.scrollHeight;
                        }
                    } else {
                        chatMessages.innerHTML = `
                            <div class="loading">
                                <div style="font-size: 3rem; margin-bottom: 15px; color: #e53e3e;">❌</div>
                                <h3>Ошибка загрузки сообщений</h3>
                                <p>${data.error || 'Попробуйте обновить страницу'}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    chatMessages.innerHTML = `
                        <div class="loading">
                            <div style="font-size: 3rem; margin-bottom: 15px; color: #e53e3e;">❌</div>
                            <h3>Ошибка соединения</h3>
                            <p>Проверьте подключение к интернету</p>
                        </div>
                    `;
                });
        }
        
        function sendMessage() {
            const messageInput = document.getElementById('message-input');
            const message = messageInput.value.trim();
            
            if (!message) return;
            
            const sendButton = document.querySelector('.send-button');
            sendButton.disabled = true;
            sendButton.textContent = '📤 Отправка...';
            
            fetch(`${BASE_URL}/api/chat.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    conversation_id: conversationId,
                    message: message
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageInput.value = '';
                    messageInput.style.height = '50px';
                    loadMessages();
                } else {
                    alert('Ошибка отправки сообщения: ' + (data.error || 'Неизвестная ошибка'));
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Ошибка соединения. Попробуйте еще раз.');
            })
            .finally(() => {
                sendButton.disabled = false;
                sendButton.textContent = '📤 Отправить';
            });
        }
    </script>

<?php include __DIR__ . '/includes/footer.php'; ?>
