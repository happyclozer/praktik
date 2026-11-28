let products = [];
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let currentCategory = 'all';
let currentSort = 'default';

document.addEventListener('DOMContentLoaded', initApp);

async function initApp() {
    await loadProducts();
    updateCartCount();
    updateCartDisplay();
    initPreloader();
    initHeader();
    initFilters();
    initCategories();
    initFooterCategories();
    initSmoothScroll();
    initContactForm();
    initCheckout();
    loadReviews();
}

async function loadProducts() {
    try {
        const res = await fetch(`api/products.php?category=${currentCategory}&sort=${currentSort}`);
        products = await res.json();
        displayProducts();
    } catch (e) {
        console.error('Ошибка загрузки товаров', e);
    }
}

async function loadReviews() {
    try {
        const res = await fetch('api/reviews.php');
        const data = await res.json();
        const grid = document.getElementById('reviewsGrid');
        if (!grid || !data.length) return;
        grid.innerHTML = data.map(r => `
            <div class="review-card">
                <div class="review-card__rating">
                    ${'<i class="fas fa-star"></i>'.repeat(r.rating)}
                </div>
                <p class="review-card__text">${r.text}</p>
                <div class="review-card__author">
                    <img src="${r.avatar}" alt="${r.user_name}">
                    <div><h4>${r.user_name}</h4><span>Клиент DetailPro</span></div>
                </div>
            </div>
        `).join('');
    } catch (e) {
        console.error('Ошибка загрузки отзывов', e);
    }
}

function displayProducts() {
    const grid = document.getElementById('productsGrid');
    if (!grid) return;

    grid.innerHTML = products.map(product => `
        <div class="product-card">
            ${product.badge ? `<div class="product-card__badge">${product.badge}</div>` : ''}
            <div class="product-card__image">
                <img src="${product.image}" alt="${product.name}">
                <div class="product-card__overlay">
                    <button class="product-card__btn" onclick="viewDetails(${product.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="product-card__btn" onclick="addToCart(${product.id})">
                        <i class="fas fa-shopping-bag"></i>
                    </button>
                </div>
            </div>
            <div class="product-card__info">
                <div class="product-card__category">${getCategoryName(product.category_slug)}</div>
                <h3 class="product-card__title">${product.name}</h3>
                <p class="product-card__desc">${product.description}</p>
                <div class="product-card__price">
                    <span class="product-card__price-value">${product.price} <span>₽</span></span>
                    <button class="product-card__add" onclick="addToCart(${product.id})">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');

    if (typeof gsap !== 'undefined') {
        gsap.from('.product-card', { duration: 0.6, opacity: 0, y: 30, stagger: 0.1, ease: 'power2.out' });
    }
}

function getCategoryName(category) {
    const categories = { shampoo: 'Шампуни', wax: 'Защита кузова', interior: 'Уход за салоном', tools: 'Инструменты' };
    return categories[category] || category;
}

function initPreloader() {
    const preloader = document.querySelector('.preloader');
    if (preloader) {
        setTimeout(() => {
            preloader.classList.add('fade-out');
            setTimeout(() => preloader.style.display = 'none', 500);
        }, 800);
    }
}

function initHeader() {
    const header = document.getElementById('header');
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');
    const cartBtn = document.getElementById('cartBtn');
    const cartClose = document.getElementById('cartClose');
    const cartOverlay = document.getElementById('cartOverlay');

    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 100);
    });

    burger?.addEventListener('click', () => {
        burger.classList.toggle('active');
        nav.classList.toggle('active');
        document.body.classList.toggle('no-scroll');
    });

    document.querySelectorAll('.nav__link').forEach(link => {
        link.addEventListener('click', () => {
            burger.classList.remove('active');
            nav.classList.remove('active');
            document.body.classList.remove('no-scroll');
        });
    });

    cartBtn?.addEventListener('click', toggleCart);
    cartClose?.addEventListener('click', toggleCart);
    cartOverlay?.addEventListener('click', toggleCart);
}

function toggleCart() {
    document.getElementById('cart').classList.toggle('active');
    document.body.classList.toggle('no-scroll');
}

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    const existingItem = cart.find(item => item.id === productId);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ ...product, quantity: 1 });
    }
    saveCart();
    updateCartCount();
    updateCartDisplay();
    showNotification('Товар добавлен в корзину', 'success');
}

function updateQuantity(productId, newQuantity) {
    if (newQuantity <= 0) { removeFromCart(productId); return; }
    const item = cart.find(item => item.id === productId);
    if (item) {
        item.quantity = newQuantity;
        saveCart();
        updateCartCount();
        updateCartDisplay();
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    saveCart();
    updateCartCount();
    updateCartDisplay();
    showNotification('Товар удален из корзины', 'info');
}

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCount = document.getElementById('cartCount');
    if (cartCount) cartCount.textContent = count;
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    if (!cartItems || !cartTotal) return;

    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div style="text-align: center; padding: 40px 20px;">
                <i class="fas fa-shopping-bag" style="font-size: 48px; color: var(--gray); margin-bottom: 20px;"></i>
                <p style="color: var(--gray);">Корзина пуста</p>
            </div>`;
        cartTotal.textContent = '0 ₽';
        return;
    }

    cartItems.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div class="cart-item__image"><img src="${item.image}" alt="${item.name}"></div>
            <div class="cart-item__info">
                <div class="cart-item__title">${item.name}</div>
                <div class="cart-item__price">${item.price} ₽</div>
                <div class="cart-item__quantity">
                    <button onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                    <span>${item.quantity}</span>
                    <button onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                </div>
            </div>
            <i class="fas fa-trash cart-item__remove" onclick="removeFromCart(${item.id})"></i>
        </div>
    `).join('');

    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    cartTotal.textContent = `${total} ₽`;
}

function initFilters() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentCategory = btn.dataset.filter;
            loadProducts();
        });
    });
    const sortSelect = document.getElementById('sortFilter');
    if (sortSelect) {
        sortSelect.addEventListener('change', e => {
            currentSort = e.target.value;
            loadProducts();
        });
    }
}

function initCategories() {
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', () => {
            currentCategory = card.dataset.category;
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.filter === currentCategory) btn.classList.add('active');
            });
            document.getElementById('catalog').scrollIntoView({ behavior: 'smooth' });
            loadProducts();
        });
    });
}

function initFooterCategories() {
    document.querySelectorAll('.footer-category').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            currentCategory = link.dataset.category;
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.filter === currentCategory) btn.classList.add('active');
            });
            document.getElementById('catalog').scrollIntoView({ behavior: 'smooth' });
            loadProducts();
        });
    });
}

function viewDetails(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    showNotification(`${product.name}\nКатегория: ${getCategoryName(product.category_slug)}\nЦена: ${product.price} ₽\n${product.description}`, 'info', 5000);
}

function initCheckout() {
    document.getElementById('checkoutBtn')?.addEventListener('click', checkout);
}

async function checkout() {
    if (cart.length === 0) { showNotification('Корзина пуста', 'error'); return; }

    const customer = {
        name: prompt('Ваше имя') || '',
        phone: prompt('Телефон') || '',
        email: prompt('Email') || '',
        address: prompt('Адрес доставки') || ''
    };

    try {
        const res = await fetch('api/order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ items: cart, customer })
        });
        const data = await res.json();
        if (data.success) {
            showNotification(`Спасибо за заказ! №${data.order_id}`, 'success', 5000);
            cart = [];
            saveCart();
            updateCartCount();
            updateCartDisplay();
            toggleCart();
        } else {
            showNotification((data.errors || ['Ошибка']).join('\n'), 'error');
        }
    } catch {
        showNotification('Ошибка сети', 'error');
    }
}

function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;
    form.addEventListener('submit', async e => {
        e.preventDefault();
        const payload = {
            name: form.querySelector('input[name="name"]').value,
            email: form.querySelector('input[name="email"]').value,
            message: form.querySelector('textarea[name="message"]').value
        };
        try {
            const res = await fetch('api/feedback.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.success) {
                showNotification('Сообщение отправлено!', 'success');
                form.reset();
            } else {
                showNotification((data.errors || ['Ошибка']).join('\n'), 'error');
            }
        } catch {
            showNotification('Ошибка сети', 'error');
        }
    });
}

function showNotification(message, type = 'info', duration = 3000) {
    const notification = document.createElement('div');
    notification.className = `notification notification--${type}`;
    const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle';
    notification.innerHTML = `<i class="fas fa-${icon}"></i><span>${message}</span>`;
    notification.style.cssText = `
        position: fixed; top: 100px; right: 20px;
        background: ${type === 'success' ? 'linear-gradient(135deg, #4cc9f0, #4361ee)' : type === 'error' ? 'linear-gradient(135deg, #f72585, #b5179e)' : 'linear-gradient(135deg, #7209b7, #4361ee)'};
        color: white; padding: 15px 25px; border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2); z-index: 3000;
        display: flex; align-items: center; gap: 10px;
        animation: slideIn 0.3s; max-width: 350px; white-space: pre-line;`;
    document.body.appendChild(notification);
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s';
        setTimeout(() => notification.remove(), 300);
    }, duration);
}

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

const styleAnim = document.createElement('style');
styleAnim.textContent = `
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }`;
document.head.appendChild(styleAnim);