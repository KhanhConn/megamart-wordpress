
CREATE DATABASE IF NOT EXISTS shopp_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shop_db;



CREATE TABLE IF NOT EXISTS products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(255) NOT NULL,
price DECIMAL(10,2) NOT NULL,
image VARCHAR(255) NOT NULL,
description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



INSERT INTO products (name, price, image, description) VALUES
('iPhone 15', 20000.00, 'images/banner1.jpg', 'Điện thoại cao cấp.'),
('Samsung S24', 15000.00, 'images/banner2.jpg', 'Màn hình đẹp.'),
('iPad Pro', 18000.00, 'images/banner3.jpg', 'Màn hình lớn.');