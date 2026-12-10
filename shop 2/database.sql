CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(12,0) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    category VARCHAR(20) NULL,      -- cột phụ: lọc theo danh mục
    image VARCHAR(255) NULL         -- cột phụ: tên file ảnh trong assets/img
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    total_amount DECIMAL(14,0) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price, quantity, category, image) VALUES
('Áo sơ mi xanh navy', 590000, 20, 'men',   'shirt.svg'),
('Áo khoác dạ camel', 1890000, 10, 'women', 'coat.svg'),
('Giày sneaker trắng', 1250000, 15, 'shoes', 'sneaker.svg'),
('Túi xách da bò',    2190000,  8, 'bags',  'bag.svg'),
('Kính mát và đồng hồ', 1490000, 12, 'acc', 'glasses.svg'),
('Dép quai ngang',     450000, 30, 'shoes', 'sandal.svg');
