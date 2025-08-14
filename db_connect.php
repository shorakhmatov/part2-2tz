<?php


// Настройки подключения к базе данных
$host = 'localhost';      // Хост
$dbname = 'crm_db';       // Имя базы данных
$username = 'root';       // Имя плз
$password = '';           


function getDbConnection() {
    global $host, $dbname, $username, $password;
    
    try {
        // Создаем новое PDO соединение с базой данных
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        
        // Устанавливаем режим обработки ошибок
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Устанавливаем кодировку UTF-8
        $conn->exec("SET NAMES utf8");
        
        return $conn;
    } catch(PDOException $e) {
        // В случае ошибки выводим сообщение
        die("Ошибка подключения к базе данных: " . $e->getMessage());
    }
}
?>