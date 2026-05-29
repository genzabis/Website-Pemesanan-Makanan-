<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$username = getUsername();
$roomId = $_GET['id'] ?? 1;
$roomName = $_GET['name'] ?? 'Chat Room';

// Sample messages for demo
$sampleMessages = [
    ['user' => 'Admin', 'message' => 'Selamat datang di ' . $roomName . '!', 'time' => '10:00', 'isMe' => false],
    ['user' => $username, 'message' => 'Halo, terima kasih!', 'time' => '10:01', 'isMe' => true],
    ['user' => 'Admin', 'message' => 'Ada yang bisa kami bantu?', 'time' => '10:02', 'isMe' => false],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $roomName ?> - RAMENKU</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #740938;
            --primary-light: #cc2b52;
            --secondary: #ff6b6b;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            background: #f0f2f5;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        /* Header */
        .chat-header {
            background: white;
            padding: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .back-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f8f9fa;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .back-btn:active {
            transform: scale(0.9);
        }
        
        .room-info {
            flex: 1;
        }
        
        .room-name {
            font-weight: 800;
            font-size: 1.125rem;
            color: #212529;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .room-icon {
            color: var(--primary);
            font-size: 1rem;
        }
        
        .room-status {
            font-size: 0.75rem;
            color: #27ae60;
        }
        
        /* Messages Area */
        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        /* Message Bubble */
        .message-bubble {
            display: flex;
            gap: 0.5rem;
            max-width: 80%;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .message-bubble.me {
            align-self: flex-end;
            flex-direction: row-reverse;
        }
        
        .message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        
        .message-bubble.me .message-avatar {
            background: #27ae60;
        }
        
        .message-content {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .message-user {
            font-size: 0.7rem;
            font-weight: 600;
            color: #6c757d;
        }
        
        .message-bubble.me .message-user {
            text-align: right;
        }
        
        .message-text {
            background: white;
            padding: 0.75rem 1rem;
            border-radius: 16px;
            font-size: 0.875rem;
            color: #212529;
            box-shadow: 0 1px 2px rgba(0,0,0,0.08);
        }
        
        .message-bubble.me .message-text {
            background: var(--primary);
            color: white;
            border-bottom-right-radius: 4px;
        }
        
        .message-bubble:not(.me) .message-text {
            border-bottom-left-radius: 4px;
        }
        
        .message-time {
            font-size: 0.65rem;
            color: #adb5bd;
        }
        
        .message-bubble.me .message-time {
            text-align: right;
        }
        
        /* Input Area */
        .input-area {
            background: white;
            padding: 1rem;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.08);
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }
        
        .message-input {
            flex: 1;
            border: 2px solid #e9ecef;
            border-radius: 24px;
            padding: 0.75rem 1rem;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .message-input:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .send-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(116, 9, 56, 0.3);
        }
        
        .send-btn:hover:not(:disabled) {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(116, 9, 56, 0.4);
        }
        
        .send-btn:active {
            transform: scale(0.9);
        }
        
        .send-btn:disabled {
            background: #dee2e6;
            cursor: not-allowed;
            box-shadow: none;
        }
        
        /* Date Divider */
        .date-divider {
            text-align: center;
            margin: 1rem 0;
        }
        
        .date-text {
            display: inline-block;
            background: rgba(0,0,0,0.05);
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.7rem;
            color: #6c757d;
        }
        
        /* Typing Indicator */
        .typing-indicator {
            display: none;
            align-items: center;
            gap: 0.5rem;
            max-width: 80%;
            padding: 0.5rem 0;
        }
        
        .typing-indicator.show {
            display: flex;
        }
        
        .typing-dots {
            background: white;
            padding: 0.75rem 1rem;
            border-radius: 16px;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.08);
            display: flex;
            gap: 0.25rem;
        }
        
        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #adb5bd;
            animation: typing 1.4s infinite;
        }
        
        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }
        
        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.7;
            }
            30% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }
        
        /* Attachment Button */
        .attach-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #f8f9fa;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            color: #6c757d;
        }
        
        .attach-btn:hover {
            background: #e9ecef;
            color: var(--primary);
        }
        
        .attach-btn:active {
            transform: scale(0.9);
        }
        
        /* Room Info Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-overlay.show {
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .room-info-modal {
            background: white;
            border-radius: 24px 24px 0 0;
            width: 100%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        
        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #212529;
        }
        
        .close-modal {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f8f9fa;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #6c757d;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .room-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            margin: 0 auto 1rem;
        }
        
        .room-title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 800;
            color: #212529;
            margin-bottom: 0.5rem;
        }
        
        .room-members {
            text-align: center;
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }
        
        .info-section {
            margin-bottom: 1.5rem;
        }
        
        .info-section-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: white;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
        }
        
        .info-text {
            flex: 1;
        }
        
        .info-label {
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 0.125rem;
        }
        
        .info-value {
            font-weight: 600;
            color: #212529;
            font-size: 0.875rem;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
            margin-top: 1.5rem;
        }
        
        .action-btn {
            padding: 0.75rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .action-btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
        }
        
        .action-btn-secondary {
            background: #f8f9fa;
            color: #495057;
        }
        
        .action-btn:active {
            transform: scale(0.95);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="chat-header">
        <button class="back-btn" onclick="window.location.href='messages.php'">
            <i class="fas fa-arrow-left"></i>
        </button>
        <div class="room-info">
            <div class="room-name"><?= $roomName ?></div>
            <div class="room-status">
                <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Online
            </div>
        </div>
        <button class="back-btn" onclick="showRoomInfo()">
            <i class="fas fa-info-circle"></i>
        </button>
    </div>

    <!-- Messages Area -->
    <div class="messages-area" id="messagesArea">
        <div class="date-divider">
            <span class="date-text">Hari Ini</span>
        </div>
        
        <?php foreach ($sampleMessages as $msg): ?>
        <div class="message-bubble <?= $msg['isMe'] ? 'me' : '' ?>">
            <div class="message-avatar">
                <?= strtoupper(substr($msg['user'], 0, 1)) ?>
            </div>
            <div class="message-content">
                <div class="message-user"><?= $msg['user'] ?></div>
                <div class="message-text"><?= $msg['message'] ?></div>
                <div class="message-time"><?= $msg['time'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Input Area -->
    <div class="input-area">
        <input type="text" 
               class="message-input" 
               id="messageInput" 
               placeholder="Ketik pesan..."
               onkeypress="handleKeyPress(event)">
        <button class="send-btn" id="sendBtn" onclick="sendMessage()">
            <i class="fas fa-paper-plane"></i>
        </button>
    </div>

    <!-- Room Info Modal -->
    <div class="modal-overlay" id="roomInfoModal" onclick="closeModal(event)">
        <div class="room-info-modal" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h2 class="modal-title">Info Room</h2>
                <button class="close-modal" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="room-avatar">
                    <?= strtoupper(substr($roomName, 0, 1)) ?>
                </div>
                <h3 class="room-title"><?= $roomName ?></h3>
                <p class="room-members">
                    <i class="fas fa-users"></i> 150 members
                </p>

                <div class="info-section">
                    <div class="info-section-title">Informasi Room</div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-hashtag"></i>
                        </div>
                        <div class="info-text">
                            <div class="info-label">Room ID</div>
                            <div class="info-value"><?= $roomId ?></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="info-text">
                            <div class="info-label">Dibuat</div>
                            <div class="info-value">23 Mei 2026</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="info-text">
                            <div class="info-label">Privasi</div>
                            <div class="info-value">Public Room</div>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <div class="info-section-title">Deskripsi</div>
                    <div class="info-item">
                        <div class="info-text">
                            <p style="margin: 0; color: #495057; font-size: 0.875rem; line-height: 1.5;">
                                Room chat untuk diskusi seputar menu ramen, promo, dan layanan customer service RAMENKU.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="action-btn action-btn-primary" onclick="muteRoom()">
                        <i class="fas fa-bell-slash"></i>
                        Mute
                    </button>
                    <button class="action-btn action-btn-secondary" onclick="shareRoom()">
                        <i class="fas fa-share-alt"></i>
                        Share
                    </button>
                    <button class="action-btn action-btn-secondary" onclick="searchMessages()">
                        <i class="fas fa-search"></i>
                        Cari Pesan
                    </button>
                    <button class="action-btn action-btn-secondary" onclick="leaveRoom()">
                        <i class="fas fa-sign-out-alt"></i>
                        Keluar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script>
    
    <script>
        const { state, showToast } = window.RamenkuApp;
        const messagesArea = document.getElementById('messagesArea');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const username = '<?= $username ?>';
        const roomId = Number(new URLSearchParams(window.location.search).get('id')) || <?= (int) $roomId ?>;
        const roomName = '<?= htmlspecialchars($roomName, ENT_QUOTES) ?>';
        
        const renderMessage = ({ user, message, time, isMe }) => {
            const messageBubble = document.createElement('div');
            messageBubble.className = `message-bubble ${isMe ? 'me' : ''}`.trim();
            messageBubble.innerHTML = `
                <div class="message-avatar">${String(user).charAt(0).toUpperCase()}</div>
                <div class="message-content">
                    <div class="message-user">${user}</div>
                    <div class="message-text">${message}</div>
                    <div class="message-time">${time}</div>
                </div>
            `;
            messagesArea.appendChild(messageBubble);
        };

        const renderStoredMessages = () => {
            messagesArea.querySelectorAll('.message-bubble').forEach((item) => item.remove());
            const storedMessages = state.getChatMessages(roomId, username, roomName);
            storedMessages.forEach(renderMessage);
        };
        
        // Auto scroll to bottom
        const scrollToBottom = () => {
            messagesArea.scrollTop = messagesArea.scrollHeight;
        };
        
        renderStoredMessages();
        scrollToBottom();
        
        // Get current time
        const getCurrentTime = () => {
            const now = new Date();
            return now.getHours().toString().padStart(2, '0') + ':' + 
                   now.getMinutes().toString().padStart(2, '0');
        };
        
        // Send message
        const sendMessage = () => {
            const message = messageInput.value.trim();
            
            if (!message) return;
            
            const roomMessages = state.getChatMessages(roomId, username, roomName);
            roomMessages.push({ user: username, message, time: getCurrentTime(), isMe: true });
            state.saveChatMessages(roomId, roomMessages);
            renderStoredMessages();

            messageInput.value = '';
            sendBtn.disabled = true;
            scrollToBottom();
            
            // Simulate reply after 2 seconds
            setTimeout(() => {
                const replyBubble = document.createElement('div');
                replyBubble.className = 'message-bubble';
                replyBubble.innerHTML = `
                    <div class="message-avatar">A</div>
                    <div class="message-content">
                        <div class="message-user">Admin</div>
                        <div class="message-text">Terima kasih atas pesannya! Kami akan segera membantu Anda.</div>
                        <div class="message-time">${getCurrentTime()}</div>
                    </div>
                `;
                const updatedRoomMessages = state.getChatMessages(roomId, username, roomName);
                updatedRoomMessages.push({ user: 'Admin', message: 'Terima kasih atas pesannya! Kami akan segera membantu Anda.', time: getCurrentTime(), isMe: false });
                state.saveChatMessages(roomId, updatedRoomMessages);
                renderStoredMessages();
                scrollToBottom();
            }, 2000);
        };
        
        // Handle enter key
        const handleKeyPress = (event) => {
            if (event.key === 'Enter') {
                sendMessage();
            }
        };
        
        // Enable/disable send button
        messageInput.addEventListener('input', () => {
            sendBtn.disabled = !messageInput.value.trim();
        });
        
        // Show room info modal
        const showRoomInfo = () => {
            document.getElementById('roomInfoModal').classList.add('show');
        };
        
        // Close modal
        const closeModal = (event) => {
            if (!event || event.target.id === 'roomInfoModal') {
                document.getElementById('roomInfoModal').classList.remove('show');
            }
        };
        
        // Room actions
        const muteRoom = () => {
            showToast('Room berhasil di-mute!');
            closeModal();
        };
        
        const shareRoom = () => {
            const roomUrl = window.location.href;
            if (navigator.share) {
                navigator.share({
                    title: '<?= $roomName ?>',
                    text: 'Join room chat RAMENKU!',
                    url: roomUrl
                }).catch(() => {});
            } else {
                navigator.clipboard.writeText(roomUrl);
                showToast('Link room berhasil disalin!');
            }
        };
        
        const searchMessages = () => {
            showToast('Fitur pencarian akan segera hadir!');
        };
        
        const leaveRoom = () => {
            if (confirm('Yakin ingin keluar dari room ini?')) {
                showToast('Anda telah keluar dari room');
                setTimeout(() => {
                    window.location.href = 'messages.php';
                }, 1500);
            }
        };
        
        // Show toast notification
        window.sendMessage = sendMessage;
        window.handleKeyPress = handleKeyPress;
        window.showRoomInfo = showRoomInfo;
        window.closeModal = closeModal;
        window.muteRoom = muteRoom;
        window.shareRoom = shareRoom;
        window.searchMessages = searchMessages;
        window.leaveRoom = leaveRoom;
        
        // Initial button state
        sendBtn.disabled = true;
    </script>
</body>
</html>
