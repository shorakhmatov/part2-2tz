<?php
/**
 * Скрипт для инициализации базы данных
 * Создает базу данных и таблицы, если они не существуют
 */

// Настройки подключения к базе данных
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Подключаемся к серверу MySQL без указания базы данных
    $conn = new PDO("mysql:host=$host", $username, $password);
    
    // Устанавливаем режим обработки ошибок
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Создаем базу данных, если она не существует
    $conn->exec("CREATE DATABASE IF NOT EXISTS crm_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "База данных успешно создана или уже существует<br>";
    
    // Выбираем созданную базу данных
    $conn->exec("USE crm_db");
    
    // Создаем таблицу контактов
    $sql = "CREATE TABLE IF NOT EXISTS contacts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $conn->exec($sql);
    echo "Таблица контактов успешно создана<br>";
    
    // Создаем таблицу сделок
    $sql = "CREATE TABLE IF NOT EXISTS deals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        contact_id INT,
        status VARCHAR(50) DEFAULT 'Новая',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $conn->exec($sql);
    echo "Таблица сделок успешно создана<br>";
    
    // Проверяем, есть ли данные в таблице контактов
    $stmt = $conn->query("SELECT COUNT(*) FROM contacts");
    $contactCount = $stmt->fetchColumn();
    
    // Если данных нет, добавляем тестовые данные
    if ($contactCount == 0) {
        // Вставляем тестовые данные для контактов
        $sql = "INSERT INTO contacts (first_name, last_name) VALUES 
            ('Василий', 'Иванов'),
            ('Иван', 'Петров'),
            ('Наталья', 'Сидорова')";
        
        $conn->exec($sql);
        echo "Тестовые данные для контактов добавлены<br>";
        
        // Вставляем тестовые данные для сделок
        $sql = "INSERT INTO deals (name, amount, contact_id, status) VALUES 
            ('Пока думают', 4000, 2, 'В процессе'),
            ('Хотят люстру', 7500, 1, 'Новая'),
            ('Хотят светильник', 3200, 3, 'В процессе')";
        
        $conn->exec($sql);
        echo "Тестовые данные для сделок добавлены<br>";
    } else {
        echo "Тестовые данные уже существуют<br>";
    }
    
    echo "Инициализация базы данных успешно завершена!";
    
} catch(PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>