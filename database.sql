-- =============================================
-- FLORA BLOOM - Flower Shop Database
-- =============================================

CREATE DATABASE IF NOT EXISTS flora_bloom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE flora_bloom;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    failed_attempts INT DEFAULT 0,
    locked_until DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2) DEFAULT NULL,
    description TEXT,
    image_url VARCHAR(255),
    stock INT DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Messages table (contact form)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Sample Data
-- =============================================

-- Admin user (password: Admin@12345)
INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@floralbloom.com', '$2y$12$placeholder_will_be_set_by_php', 'admin');

-- Products
INSERT INTO products (name, category, price, original_price, description, image_url, stock, is_featured) VALUES
('باقة الورود الحمراء', 'باقات', 89.99, 110.00, 'باقة فاخرة من أجمل الورود الحمراء الطازجة', 'https://images.unsplash.com/photo-1518895949257-7621c3c786d7?w=400', 20, 1),
('زنبق أبيض ناعم', 'زهور مفردة', 45.00, NULL, 'زهور زنبق أبيض ناصع تملأ المكان بالعبير', 'https://images.unsplash.com/photo-1490750967868-88df5691cc9c?w=400', 30, 1),
('باقة الربيع الملونة', 'باقات', 120.00, 150.00, 'مزيج رائع من زهور الربيع بألوان زاهية', 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=400', 15, 1),
('وردة صفراء ذهبية', 'زهور مفردة', 35.00, NULL, 'وردة صفراء ذهبية رمز الفرح والسعادة', 'https://images.unsplash.com/photo-1455582916367-25f75bfc6710?w=400', 40, 0),
('تنسيق طاولة فاخر', 'تنسيقات', 199.99, 250.00, 'تنسيق زهور فاخر يليق بأجمل المناسبات', 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=400', 10, 1),
('باقة الأوركيد', 'باقات', 150.00, NULL, 'أوركيد فاخر بألوان هادئة ومميزة', 'https://images.unsplash.com/photo-1519378058457-4c29a0a2efac?w=400', 12, 0),
('زهور البنفسج', 'زهور مفردة', 28.00, NULL, 'بنفسج عطري طازج يملأ الأجواء بالرومانسية', 'https://images.unsplash.com/photo-1499540633125-484965b60031?w=400', 35, 0),
('تنسيق عروس', 'تنسيقات', 299.99, 350.00, 'تنسيق زفاف فاخر من أجمل الزهور البيضاء', 'https://images.unsplash.com/photo-1522748906645-95d8adfd52c7?w=400', 8, 1);
