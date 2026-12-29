
CREATE DATABASE IF NOT EXISTS shopdemo
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopdemo;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    role ENUM('admin','staff','customer') NOT NULL,
    status ENUM('active','locked') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    code VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    UNIQUE(order_id, product_id),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

INSERT INTO users (email, password_hash, full_name, role, status) VALUES
('admin@minishop.vn', 'hash_admin', 'Nguyễn Quản Trị', 'admin', 'active'),
('khach1@gmail.com', 'hash_123', 'Trần Minh An', 'customer', 'active'),
('khach2@gmail.com', 'hash_456', 'Lê Thị Bình', 'customer', 'active');

INSERT INTO categories (code, name) VALUES
('DM01', 'Áo thun'),
('DM02', 'Quần jean'),
('DM03', 'Phụ kiện');

INSERT INTO products (category_id, code, name, price, stock, status) VALUES
(1, 'SP01', 'Áo thun Cotton Basic', 150000.00, 50, 'active'),
(1, 'SP02', 'Áo thun Polo Thể thao', 220000.00, 30, 'active'),
(2, 'SP03', 'Quần Jean Slimfit', 450000.00, 20, 'active'),
(3, 'SP04', 'Mũ lưỡi trai đen', 90000.00, 100, 'active'),
(3, 'SP05', 'Kính râm cũ (ngừng bán)', 120000.00, 5, 'inactive');

INSERT INTO orders (customer_id, status) VALUES
(2, 'paid'),
(2, 'pending'),
(3, 'paid');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 2, 150000.00),
(1, 3, 1, 450000.00),
(2, 2, 1, 220000.00),
(3, 1, 3, 150000.00);

SELECT p.id, p.code AS product_code,
       p.name AS product_name,
       c.name AS category_name,
       p.price, p.stock,
       COALESCE(SUM(oi.quantity), 0) AS sold_qty,
       p.stock - COALESCE(SUM(oi.quantity), 0) AS available_after_sales
FROM products p
JOIN categories c ON c.id = p.category_id
LEFT JOIN order_items oi ON oi.product_id = p.id
WHERE p.status = 'active'
GROUP BY p.id, p.code, p.name, c.name, p.price, p.stock
ORDER BY c.name, p.code
LIMIT 10 OFFSET 0;

SELECT o.id, o.order_date, o.status,
       p.code AS product_code, p.name AS product_name,
       oi.quantity, oi.unit_price,
       oi.quantity * oi.unit_price AS line_total
FROM orders o
JOIN order_items oi ON oi.order_id = o.id
JOIN products p ON p.id = oi.product_id
WHERE o.customer_id = 2
ORDER BY o.order_date DESC, o.id DESC;

SELECT id, code, name, stock, status FROM products WHERE id = 4;

UPDATE products
SET stock = 80, status = 'inactive'
WHERE id = 4;

SELECT id, code, name, stock, status FROM products WHERE id = 4;