CREATE DATABASE IF NOT EXISTS detailpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE detailpro;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    badge VARCHAR(50) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    address TEXT,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('new','processing','done') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(150) NOT NULL,
    avatar VARCHAR(255),
    rating TINYINT NOT NULL,
    text TEXT NOT NULL,
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug) VALUES
('Шампуни','shampoo'),('Защита кузова','wax'),('Уход за салоном','interior'),('Инструменты','tools');

INSERT INTO products (category_id, name, description, price, image, badge) VALUES
(1,'Koch Chemie Nano Magic Shampoo','Профессиональный шампунь для бесконтактной мойки',1890,'img/Koch.webp','Хит'),
(2,'Gyeon Q2 Wax','Жидкий воск с керамическим покрытием',3500,'img/Gyeon.webp','Новинка'),
(3,'Sonax Interior Cleaner','Очиститель для салона и обивки',890,'img/Sonax.jpg',NULL),
(4,'Microfiber Madness Set','Набор профессиональной микрофибры',2450,'img/Microfiber.jpg','Топ'),
(2,'CarPro CQuartz Ceramic','Керамическое покрытие 9H',5200,'img/CarPro.jpg','Премиум'),
(3,'Leather Master Kit','Комплект для ухода за кожей салона',3200,'img/Leather.jpg',NULL);

INSERT INTO reviews (user_name, avatar, rating, text, is_approved) VALUES
('Александр Петров','https://randomuser.me/api/portraits/men/1.jpg',5,'"Отличный магазин! Заказывал шампунь и воск. Пришло всё быстро, качество отличное. Буду заказывать ещё!"',1),
('Елена Смирнова','https://randomuser.me/api/portraits/women/1.jpg',5,'"Очень довольна консультацией! Помогли подобрать средства для ухода за салоном. Результат превзошёл ожидания!"',1),
('Дмитрий Иванов','https://randomuser.me/api/portraits/men/2.jpg',5,'"Профессиональный подход к делу. Все средства оригинальные, цены адекватные. Рекомендую!"',1);