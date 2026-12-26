CREATE DATABASE IF NOT EXISTS  smartwallet_db CHARACTER SET utf8mb4;

USE smartwallet_db;


CREATE TABLE IF NOT EXISTS users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS categories(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description VARCHAR(100),
    users_id INT NOT NULL,
    Foreign Key (users_id) REFERENCES users(id)
);


CREATE TABLE IF NOT EXISTS transactions(
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10,2) NOT NULL CHECK(amount > 0),
    description VARCHAR(100) NOT NULL,
    type ENUM('income','expense') NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    categorie_id INT NOT NULL,
    users_id INT NOT NULL,
    Foreign Key (categorie_id) REFERENCES categories(id),
    Foreign Key (users_id) REFERENCES users(id)
);


INSERT INTO users(name,email,password) VALUES('mohamed','mohamed@gmai.com','12345');

