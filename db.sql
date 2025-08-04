CREATE DATABASE IF NOT EXISTS php_project;
USE php_project;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    gender ENUM('ذكر', 'أنثى'),
    birthdate DATE,
    status ENUM('نشط', 'غير نشط') DEFAULT 'نشط',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);