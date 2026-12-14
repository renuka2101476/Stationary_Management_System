// Client-side store engine for GitHub Pages static deployment (backed by localStorage)
const STORE_KEYS = {
    USERS: 'stationery_users_v1',
    CURRENT_USER: 'stationery_current_user_v1',
    PRODUCTS: 'stationery_products_v1',
    CART: 'stationery_cart_v1',
    ORDERS: 'stationery_orders_v1',
    CONTACTS: 'stationery_contacts_v1'
};

const DEFAULT_PRODUCTS = [
    { id: 1, name: 'Notebook', price: 50, stock: 145, image: 'notebook.jpg' },
    { id: 2, name: 'Pen', price: 10, stock: 191, image: 'pen.jpg' },
    { id: 3, name: 'Pencil', price: 5, stock: 298, image: 'pencil.jpg' },
    { id: 4, name: 'Sticks', price: 10, stock: 150, image: 'Sticks.jpg' },
    { id: 5, name: 'Color Box', price: 15, stock: 80, image: 'colors.jpg' },
    { id: 6, name: 'Designer Paper', price: 25, stock: 58, image: 'paper.jpg' },
    { id: 7, name: 'Sharpener', price: 10, stock: 8, image: 'sharpener.jpeg' }
];

const DEFAULT_USERS = [
    { id: 1, username: 'demo', email: 'demo@example.com', password: 'demo123', phone: '9876543210' }
];

function initStore() {
    if (!localStorage.getItem(STORE_KEYS.PRODUCTS)) {
        localStorage.setItem(STORE_KEYS.PRODUCTS, JSON.stringify(DEFAULT_PRODUCTS));
    }
    if (!localStorage.getItem(STORE_KEYS.USERS)) {
        localStorage.setItem(STORE_KEYS.USERS, JSON.stringify(DEFAULT_USERS));
    }
    if (!localStorage.getItem(STORE_KEYS.CART)) {
        localStorage.setItem(STORE_KEYS.CART, JSON.stringify({}));
    }
    if (!localStorage.getItem(STORE_KEYS.ORDERS)) {
        localStorage.setItem(STORE_KEYS.ORDERS, JSON.stringify([]));
    }
    if (!localStorage.getItem(STORE_KEYS.CONTACTS)) {
        localStorage.setItem(STORE_KEYS.CONTACTS, JSON.stringify([]));
    }
}

initStore();

const Store = {
    getUsers() {
        return JSON.parse(localStorage.getItem(STORE_KEYS.USERS) || '[]');
    },
    saveUsers(users) {
        localStorage.setItem(STORE_KEYS.USERS, JSON.stringify(users));
    },
    getCurrentUser() {
        const username = localStorage.getItem(STORE_KEYS.CURRENT_USER);
        if (!username) return null;
        return this.getUsers().find(u => u.username === username) || null;
    },
    requireAuth() {
        const user = this.getCurrentUser();
        if (!user) {
            window.location.href = 'login.html';
            return null;
        }
        return user;
    },
    login(identifier, password) {
        const users = this.getUsers();
        const user = users.find(u => u.username === identifier || u.email === identifier);
        if (!user) return { ok: false, error: 'User not found!' };
        if (user.password !== password) return { ok: false, error: 'Invalid password!' };
        localStorage.setItem(STORE_KEYS.CURRENT_USER, user.username);
        return { ok: true, user };
    },
    signup(username, password, email, phone) {
        const users = this.getUsers();
        if (users.some(u => u.email.toLowerCase() === email.toLowerCase())) {
            return { ok: false, error: 'There is an existing account with this email!' };
        }
        if (users.some(u => u.username.toLowerCase() === username.toLowerCase())) {
            return { ok: false, error: 'Username already taken!' };
        }
        const newUser = {
            id: users.length ? Math.max(...users.map(u => u.id)) + 1 : 1,
            username,
            email,
            password,
            phone
        };
        users.push(newUser);
        this.saveUsers(users);
        return { ok: true, user: newUser };
    },
    logout() {
        localStorage.removeItem(STORE_KEYS.CURRENT_USER);
        window.location.href = 'login.html';
    },
    changePassword(currentPassword, newPassword) {
        const user = this.getCurrentUser();
        if (!user) return { ok: false, error: 'Not logged in.' };
        if (user.password !== currentPassword) {
            return { ok: false, error: 'Current password is incorrect.' };
        }
        const users = this.getUsers();
        const idx = users.findIndex(u => u.username === user.username);
        users[idx].password = newPassword;
        this.saveUsers(users);
        return { ok: true };
    },
    getProducts() {
        return JSON.parse(localStorage.getItem(STORE_KEYS.PRODUCTS) || '[]');
    },
    saveProducts(products) {
        localStorage.setItem(STORE_KEYS.PRODUCTS, JSON.stringify(products));
    },
    getUserCart() {
        const user = this.getCurrentUser();
        if (!user) return [];
        const allCarts = JSON.parse(localStorage.getItem(STORE_KEYS.CART) || '{}');
        return allCarts[user.username] || [];
    },
    saveUserCart(items) {
        const user = this.getCurrentUser();
        if (!user) return;
        const allCarts = JSON.parse(localStorage.getItem(STORE_KEYS.CART) || '{}');
        allCarts[user.username] = items;
        localStorage.setItem(STORE_KEYS.CART, JSON.stringify(allCarts));
    },
    addToCart(productId) {
        const products = this.getProducts();
        const product = products.find(p => p.id === Number(productId));
        if (!product || product.stock <= 0) return false;

        const cart = this.getUserCart();
        const existing = cart.find(item => item.productId === product.id);
        if (existing) {
            existing.quantity += 1;
            existing.total = existing.quantity * existing.rate;
        } else {
            cart.push({
                productId: product.id,
                name: product.name,
                image: product.image,
                quantity: 1,
                rate: product.price,
                total: product.price
            });
        }
        this.saveUserCart(cart);
        return true;
    },
    removeFromCart(productId) {
        const cart = this.getUserCart().filter(item => item.productId !== Number(productId));
        this.saveUserCart(cart);
    },
    placeOrder(address) {
        const user = this.getCurrentUser();
        const cart = this.getUserCart();
        if (!user || cart.length === 0) return false;

        const products = this.getProducts();
        const orders = JSON.parse(localStorage.getItem(STORE_KEYS.ORDERS) || '[]');
        let nextOrderId = orders.length ? Math.max(...orders.map(o => o.order_id)) + 1 : 1;
        const now = new Date().toISOString();

        cart.forEach(item => {
            const prod = products.find(p => p.id === item.productId);
            if (prod) {
                prod.stock = Math.max(0, prod.stock - item.quantity);
            }
            const itemTotal = item.total + 0.01 * item.total;
            orders.push({
                order_id: nextOrderId++,
                user_id: user.id,
                username: user.username,
                productName: item.name,
                Quantity: item.quantity,
                Phone_No: user.phone,
                Address: address,
                TotalPrice: Number(itemTotal.toFixed(2)),
                OrderDate: now,
                OrderStatus: 'placed',
                PaymentStatus: 'pending'
            });
        });

        this.saveProducts(products);
        localStorage.setItem(STORE_KEYS.ORDERS, JSON.stringify(orders));
        this.saveUserCart([]);
        return true;
    },
    getUserOrders() {
        const user = this.getCurrentUser();
        if (!user) return [];
        const orders = JSON.parse(localStorage.getItem(STORE_KEYS.ORDERS) || '[]');
        return orders
            .filter(o => o.user_id === user.id)
            .sort((a, b) => new Date(b.OrderDate) - new Date(a.OrderDate));
    },
    getOrderById(orderId) {
        const user = this.getCurrentUser();
        if (!user) return null;
        const orders = JSON.parse(localStorage.getItem(STORE_KEYS.ORDERS) || '[]');
        return orders.find(o => o.order_id === Number(orderId) && o.user_id === user.id) || null;
    },
    saveContact(entry) {
        const contacts = JSON.parse(localStorage.getItem(STORE_KEYS.CONTACTS) || '[]');
        contacts.push({ ...entry, createdAt: new Date().toISOString() });
        localStorage.setItem(STORE_KEYS.CONTACTS, JSON.stringify(contacts));
    },
    escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }
};
