CREATE DATABASE IF NOT EXISTS sportclub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sportclub;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    coach VARCHAR(150),
    schedule_info VARCHAR(200),
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    section_id INT NOT NULL,
    phone VARCHAR(30) NOT NULL,
    comment TEXT,
    status ENUM('new','approved','rejected') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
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

CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Начальные данные
INSERT INTO sections (name, description, coach, schedule_info, image) VALUES
('Футбол','Мини-футбол и большой футбол для всех уровней','Иванов А.С.','Пн, Ср, Пт — 18:00','img/football.jpg'),
('Волейбол','Волейбол для начинающих и опытных','Петрова М.И.','Вт, Чт — 17:30','img/volleyball.jpg'),
('Баскетбол','Баскетбол для студентов и сотрудников','Сидоров К.П.','Сб — 10:00','img/basketball.jpg'),
('Плавание','Плавание в бассейне колледжа','Кузнецова О.В.','Ср, Сб — 09:00','img/swimming.jpg');

INSERT INTO products (name, description, price, image, stock) VALUES
('Футбольный мяч','Профессиональный мяч для мини-футбола',2500,'img/ball.jpg',10),
('Волейбольный мяч','Мяч для волейбола, размер 5',1800,'img/vball.jpg',15),
('Спортивная форма','Комплект формы (футболка + шорты)',3200,'img/kit.jpg',20),
('Кроссовки для зала','Универсальные кроссовки для зала',4500,'img/shoes.jpg',8);

INSERT INTO news (title, content) VALUES
('Открытие нового сезона','С 1 декабря начинается новый сезон тренировок. Записывайтесь!'),
('Новый тренер по плаванию','В секцию плавания пришёл новый тренер — Кузнецова О.В.');