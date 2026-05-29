const APP_STORAGE_KEYS = {
    cart: 'ramenku_cart',
    favorites: 'ramenku_favorites',
    orders: 'ramenku_orders',
    profile: 'ramenku_profile',
    settings: 'ramenku_settings',
    chatRooms: 'ramenku_chat_rooms',
    chatMessages: 'ramenku_chat_messages'
};

const PRODUCT_CATALOG = {
    1: { id: 1, name: 'Ramen Original', price: 35000, image: 'ramen1.jpg', rating: 4.8 },
    2: { id: 2, name: 'Ramen Spicy', price: 38000, image: 'ramen2.jpg', rating: 4.9 },
    3: { id: 3, name: 'Ramen Seafood', price: 42000, image: 'ramen3.jpg', rating: 4.7 },
    4: { id: 4, name: 'Ramen Vegetarian', price: 33000, image: 'ramen4.jpg', rating: 4.6 },
    5: { id: 5, name: 'Ramen Deluxe', price: 50000, image: 'ramen5.jpg', rating: 5.0 },
    6: { id: 6, name: 'Ramen Chicken', price: 36000, image: 'ramen6.jpg', rating: 4.8 }
};

const createStorage = (key, fallback) => {
    try {
        const raw = localStorage.getItem(key);
        return raw ? JSON.parse(raw) : fallback;
    } catch (error) {
        console.warn(`Gagal membaca storage ${key}`, error);
        return fallback;
    }
};

const saveStorage = (key, value) => {
    localStorage.setItem(key, JSON.stringify(value));
};

const formatCurrency = (amount) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
}).format(amount);

const showToast = (message, type = 'success') => {
    const colors = {
        success: '#27ae60',
        error: '#e74c3c',
        info: '#3498db',
        warning: '#f39c12'
    };

    const icons = {
        success: 'check-circle',
        error: 'times-circle',
        info: 'info-circle',
        warning: 'exclamation-circle'
    };

    const toast = document.createElement('div');
    toast.style.cssText = `position:fixed;bottom:100px;left:50%;transform:translateX(-50%);background:${colors[type]};color:white;padding:12px 24px;border-radius:24px;font-size:14px;z-index:99999;box-shadow:0 4px 12px rgba(0,0,0,0.2);max-width:90%;text-align:center;`;
    toast.innerHTML = `<i class="fas fa-${icons[type]} me-2"></i>${message}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
};

const DEFAULT_CHAT_ROOMS = [
    { id: 1, name: 'Customer Service', icon: 'headset', color: '#740938', lastMessage: 'Selamat datang! Ada yang bisa kami bantu?', time: '10:30', unread: 2, members: 2 },
    { id: 2, name: 'Promo & Diskon', icon: 'tags', color: '#27ae60', lastMessage: 'Flash sale hari ini! Diskon 30%', time: '09:15', unread: 1, members: 150 },
    { id: 3, name: 'Delivery Update', icon: 'truck', color: '#f39c12', lastMessage: 'Pesanan Anda sedang dikirim', time: 'Kemarin', unread: 0, members: 5 },
    { id: 4, name: 'Ramen Lovers', icon: 'users', color: '#e74c3c', lastMessage: 'Ada yang udah coba menu baru?', time: '2 hari lalu', unread: 0, members: 89 }
];

const appState = {
    getCart() {
        return createStorage(APP_STORAGE_KEYS.cart, []);
    },
    saveCart(cart) {
        saveStorage(APP_STORAGE_KEYS.cart, cart);
    },
    addToCart(product, quantity = 1) {
        const cart = this.getCart();
        const existing = cart.find(item => Number(item.id) === Number(product.id));

        if (existing) {
            existing.quantity += quantity;
        } else {
            cart.push({ ...product, quantity });
        }

        this.saveCart(cart);
        return cart;
    },
    clearCart() {
        this.saveCart([]);
    },
    getFavorites() {
        return createStorage(APP_STORAGE_KEYS.favorites, [1, 2, 5]);
    },
    saveFavorites(favorites) {
        saveStorage(APP_STORAGE_KEYS.favorites, favorites);
    },
    toggleFavorite(productId) {
        const favorites = this.getFavorites();
        const normalizedId = Number(productId);
        const exists = favorites.includes(normalizedId);
        const updated = exists
            ? favorites.filter(id => id !== normalizedId)
            : [...favorites, normalizedId];

        this.saveFavorites(updated);
        return { favorites: updated, isFavorite: !exists };
    },
    getOrders() {
        return createStorage(APP_STORAGE_KEYS.orders, []);
    },
    saveOrders(orders) {
        saveStorage(APP_STORAGE_KEYS.orders, orders);
    },
    createOrder(cartItems, shippingCost = 10000) {
        const orders = this.getOrders();
        const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
        const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const orderNumber = `ORD${String(Date.now()).slice(-6)}`;
        const createdAt = new Date();

        const order = {
            id: orderNumber,
            date: createdAt.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }),
            createdAt: createdAt.toISOString(),
            items: cartItems.map(item => ({ ...item })),
            itemsText: cartItems.map(item => `${item.name} x${item.quantity}`).join(', '),
            totalItems,
            subtotal,
            shippingCost,
            total: subtotal + shippingCost,
            status: 'Diproses',
            statusColor: '#f39c12'
        };

        orders.unshift(order);
        this.saveOrders(orders);
        this.clearCart();
        return order;
    },
    getProfile() {
        return createStorage(APP_STORAGE_KEYS.profile, {});
    },
    saveProfile(profile) {
        const merged = { ...this.getProfile(), ...profile };
        saveStorage(APP_STORAGE_KEYS.profile, merged);
        return merged;
    },
    getSettings() {
        return createStorage(APP_STORAGE_KEYS.settings, {
            push: true,
            email: true,
            dark: false,
            language: 'Indonesia'
        });
    },
    saveSettings(settings) {
        const merged = { ...this.getSettings(), ...settings };
        saveStorage(APP_STORAGE_KEYS.settings, merged);
        return merged;
    },
    getChatRooms() {
        return createStorage(APP_STORAGE_KEYS.chatRooms, DEFAULT_CHAT_ROOMS);
    },
    saveChatRooms(rooms) {
        saveStorage(APP_STORAGE_KEYS.chatRooms, rooms);
    },
    createChatRoom(roomName) {
        const rooms = this.getChatRooms();
        const newRoom = {
            id: Date.now(),
            name: roomName,
            icon: 'comments',
            color: '#3498db',
            lastMessage: 'Room baru berhasil dibuat.',
            time: 'Baru saja',
            unread: 0,
            members: 1
        };
        rooms.unshift(newRoom);
        this.saveChatRooms(rooms);
        this.saveChatMessages(newRoom.id, [
            { user: 'Admin', message: `Selamat datang di ${roomName}!`, time: '10:00', isMe: false }
        ]);
        return newRoom;
    },
    getChatMessages(roomId, username = 'User', roomName = 'Chat Room') {
        const allMessages = createStorage(APP_STORAGE_KEYS.chatMessages, {});
        if (!allMessages[roomId]) {
            allMessages[roomId] = [
                { user: 'Admin', message: `Selamat datang di ${roomName}!`, time: '10:00', isMe: false },
                { user: username, message: 'Halo, terima kasih!', time: '10:01', isMe: true },
                { user: 'Admin', message: 'Ada yang bisa kami bantu?', time: '10:02', isMe: false }
            ];
            saveStorage(APP_STORAGE_KEYS.chatMessages, allMessages);
        }
        return allMessages[roomId];
    },
    saveChatMessages(roomId, messages) {
        const allMessages = createStorage(APP_STORAGE_KEYS.chatMessages, {});
        allMessages[roomId] = messages;
        saveStorage(APP_STORAGE_KEYS.chatMessages, allMessages);
    },
    appendChatMessage(roomId, message, username = 'User', roomName = 'Chat Room') {
        const messages = this.getChatMessages(roomId, username, roomName);
        messages.push(message);
        this.saveChatMessages(roomId, messages);
        return messages;
    }
};

window.RamenkuApp = {
    keys: APP_STORAGE_KEYS,
    products: PRODUCT_CATALOG,
    state: appState,
    formatCurrency,
    showToast
};
