-- Создание базы данных
CREATE DATABASE IF NOT EXISTS crm_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Использование созданной базы данных
USE crm_db;

-- Создание таблицы контактов
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Создание таблицы сделок
CREATE TABLE IF NOT EXISTS deals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    contact_id INT,
    status VARCHAR(50) DEFAULT 'Новая',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Вставка тестовых данных для контактов
INSERT INTO contacts (first_name, last_name) VALUES 
('Василий', 'Иванов'),
('Иван', 'Петров'),
('Наталья', 'Сидорова');

-- Вставка тестовых данных для сделок
INSERT INTO deals (name, amount, contact_id, status) VALUES 
('Пока думают', 4000, 2, 'В процессе'),
('Хотят люстру', 7500, 1, 'Новая'),
('Хотят светильник', 3200, 3, 'В процессе');