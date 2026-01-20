CREATE DATABASE online_shop_api;
USE online_shop_api;

-- API Clients (Partners)
CREATE TABLE api_clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100),
    api_key VARCHAR(64),
    is_active TINYINT(1) DEFAULT 1
);

INSERT INTO api_clients (client_name, api_key)
VALUES ('ShopRequestor', 'APIKEY123456');

-- Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    api_token VARCHAR(64)
);

-- Products (Cached from external API)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    external_id INT,
    name VARCHAR(100),
    price DECIMAL(10,2),
    source VARCHAR(50)
);

-- Cart
CREATE TABLE carts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT
);

-- Orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total DECIMAL(10,2),
    status VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);