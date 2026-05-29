<?php
require_once '../config/config.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit();
}

$username = getUsername();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - RAMENKU</title>
    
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
            background: #f8f9fa;
            padding-bottom: 80px;
        }
        
        /* Header - ShopeeFood Style */
        .app-header {
            background: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .header-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #212529;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .header-icon {
            color: var(--primary);
        }
        
        /* Messages Container */
        .messages-container {
            padding: 1rem;
        }
        
        /* Message Item - ShopeeFood Style */
        .message-item {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            display: flex;
            gap: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        
        .message-item:active {
            transform: scale(0.98);
        }
        
        .message-item.unread {
            background: #fff8f8;
        }
        
        .message-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.125rem;
            flex-shrink: 0;
        }
        
        .message-content {
            flex: 1;
            min-width: 0;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.25rem;
        }
        
        .message-from {
            font-weight: 600;
            color: #212529;
            font-size: 0.875rem;
        }
        
        .message-time {
            font-size: 0.75rem;
            color: #6c757d;
        }
        
        .message-text {
            color: #6c757d;
            font-size: 0.875rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .message-item.unread .message-text {
            color: #212529;
            font-weight: 500;
        }
        
        .unread-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 8px;
            height: 8px;
            background: var(--secondary);
            border-radius: 50%;
        }
        
        /* Empty State */
        .empty-messages {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-icon {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
        
        .empty-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
        }
        
        .empty-text {
            color: #6c757d;
        }
        
        /* FAB Button */
        .fab-button {
            position: fixed;
            bottom: 100px;
            right: 1rem;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(116, 9, 56, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 999;
        }
        
        .fab-button:active {
            transform: scale(0.9);
        }
        
        /* Bottom Nav - ShopeeFood Style */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            display: flex;
            justify-content: space-around;
            padding: 0.75rem 0;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.08);
            z-index: 1000;
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.7rem;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-item.active {
            color: var(--primary);
        }
        
        .nav-item i {
            font-size: 1.25rem;
        }
        
        .badge-dot {
            position: absolute;
            top: -2px;
            right: 8px;
            width: 8px;
            height: 8px;
            background: var(--secondary);
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <h1 class="header-title">
            <i class="fas fa-comment header-icon"></i>
            Chat
        </h1>
    </header>

    <!-- Chat Rooms -->
    <div class="messages-container" id="messagesContainer"></div>

    <!-- FAB Button -->
    <button class="fab-button" onclick="startNewChat()">
        <i class="fas fa-plus"></i>
    </button>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="home.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="special.php" class="nav-item">
            <i class="fas fa-star"></i>
            <span>Promo</span>
        </a>
        <a href="cart.php" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Cart</span>
        </a>
        <a href="messages.php" class="nav-item active">
            <span class="badge-dot"></span>
            <i class="fas fa-comment"></i>
            <span>Chat</span>
        </a>
        <a href="profile.php" class="nav-item">
            <i class="fas fa-user"></i>
            <span>Akun</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script>
    
    <script>
        const { state, showToast } = window.RamenkuApp;
        const messagesContainer = document.getElementById('messagesContainer');

        const renderRooms = () => {
            const rooms = state.getChatRooms();
            if (!rooms.length) {
                messagesContainer.innerHTML = `
                    <div class="empty-messages">
                        <i class="fas fa-comments empty-icon"></i>
                        <div class="empty-title">Belum Ada Chat Room</div>
                        <p class="empty-text">Buat room baru atau join room yang ada</p>
                    </div>
                `;
                return;
            }

            messagesContainer.innerHTML = rooms.map((room) => `
                <div class="message-item ${room.unread > 0 ? 'unread' : ''}" data-room-id="${room.id}" data-room-name="${encodeURIComponent(room.name)}">
                    ${room.unread > 0 ? '<span class="unread-badge"></span>' : ''}
                    <div class="message-avatar" style="background: ${room.color};">
                        <i class="fas fa-${room.icon}"></i>
                    </div>
                    <div class="message-content">
                        <div class="message-header">
                            <span class="message-from">${room.name}</span>
                            <span class="message-time">${room.time}</span>
                        </div>
                        <div class="message-text">${room.lastMessage}</div>
                        <div style="font-size: 0.7rem; color: #adb5bd; margin-top: 0.25rem;">
                            <i class="fas fa-users" style="font-size: 0.65rem;"></i> ${room.members} members
                        </div>
                    </div>
                </div>
            `).join('');

            messagesContainer.querySelectorAll('.message-item').forEach((item) => {
                item.addEventListener('click', () => {
                    openChatRoom(item.dataset.roomId, decodeURIComponent(item.dataset.roomName || ''));
                });
            });
        };

        const openChatRoom = (id, name) => {
            window.location.href = `room_chat.php?id=${id}&name=${encodeURIComponent(name)}`;
        };
        
        const startNewChat = () => {
            const roomName = prompt('Nama Chat Room Baru:');
            if (roomName && roomName.trim()) {
                const rooms = state.getChatRooms();
                const newId = rooms.length ? Math.max(...rooms.map(room => Number(room.id) || 0)) + 1 : 1;
                state.saveChatRooms([
                    {
                        id: newId,
                        name: roomName.trim(),
                        unread: 0,
                        color: '#740938',
                        icon: 'comments',
                        time: 'Baru saja',
                        lastMessage: 'Room baru dibuat',
                        members: 1
                    },
                    ...rooms
                ]);
                showToast(`Room "${roomName}" berhasil dibuat!`);
                renderRooms();
                setTimeout(() => {
                    openChatRoom(newId, roomName.trim());
                }, 800);
            }
        };

        window.openChatRoom = openChatRoom;
        window.startNewChat = startNewChat;
        renderRooms();
    </script>
</body>
</html>


