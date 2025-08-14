<?php

// Подключение к базе данных
$host = 'localhost';
$dbname = 'crm_db';
$username = 'root';
$password = '';

try {
    // Создаем PDO соединение
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Если база не существует, создаем её
    if ($e->getCode() == 1049) {
        try {
            // Подключаемся без указания базы данных
            $pdo = new PDO("mysql:host=$host", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Создаем базу данных
            $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE $dbname");
            
            // Создаем таблицы
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS contacts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    first_name VARCHAR(100) NOT NULL,
                    last_name VARCHAR(100) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS deals (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    amount DECIMAL(10, 2) NOT NULL,
                    contact_id INT,
                    status VARCHAR(50) DEFAULT 'Новая',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            
            // Добавляем тестовые данные
            $pdo->exec("
                INSERT INTO contacts (first_name, last_name) VALUES 
                ('Василий', 'Иванов'),
                ('Иван', 'Петров'),
                ('Наталья', 'Сидорова')
            ");
            
            $pdo->exec("
                INSERT INTO deals (name, amount, contact_id, status) VALUES 
                ('Пока думают', 4000, 2, 'В процессе'),
                ('Хотят люстру', 7500, 1, 'Новая'),
                ('Хотят светильник', 3200, 3, 'В процессе')
            ");
            
        } catch (PDOException $e2) {
            die("Ошибка создания базы данных: " . $e2->getMessage());
        }
    } else {
        die("Ошибка подключения к базе данных: " . $e->getMessage());
    }
}

// Получаем текущий раздел (по умолчанию "Контакты")
$section = isset($_GET['section']) ? $_GET['section'] : 'contacts';

// Получаем ID выбранного элемента
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Получаем список контактов
$contactsQuery = $pdo->query("SELECT id, CONCAT(first_name, ' ', last_name) AS full_name FROM contacts ORDER BY last_name");
$contacts = $contactsQuery->fetchAll(PDO::FETCH_ASSOC);

// Получаем список сделок
$dealsQuery = $pdo->query("SELECT id, name FROM deals ORDER BY id");
$deals = $dealsQuery->fetchAll(PDO::FETCH_ASSOC);

// Данные для отображения в правой части таблицы
$contentData = [];

// Если выбран контакт
if ($section === 'contacts' && $selectedId) {
    // Получаем данные контакта
    $contactQuery = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
    $contactQuery->execute([$selectedId]);
    $contact = $contactQuery->fetch(PDO::FETCH_ASSOC);
    
    if ($contact) {
        $contentData['id контакта'] = $contact['id'];
        $contentData['Имя'] = $contact['first_name'];
        $contentData['Фамилия'] = $contact['last_name'];
        
        // Получаем сделки контакта
        $dealsQuery = $pdo->prepare("SELECT id, name, status FROM deals WHERE contact_id = ?");
        $dealsQuery->execute([$selectedId]);
        $contactDeals = $dealsQuery->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($contactDeals as $deal) {
            $contentData['id сделки: ' . $deal['id']] = $deal['name'];
        }
    }
}

// Если выбрана сделка
if ($section === 'deals' && $selectedId) {
    // Получаем данные сделки
    $dealQuery = $pdo->prepare("
        SELECT d.*, c.first_name, c.last_name, c.id AS contact_id
        FROM deals d
        LEFT JOIN contacts c ON d.contact_id = c.id
        WHERE d.id = ?
    ");
    $dealQuery->execute([$selectedId]);
    $deal = $dealQuery->fetch(PDO::FETCH_ASSOC);
    
    if ($deal) {
        $contentData['id сделки'] = $deal['id'];
        $contentData['Наименование'] = $deal['name'];
        $contentData['Сумма'] = number_format($deal['amount'], 0, '.', ' ');
        $contentData['Статус'] = $deal['status'];
        
        // Добавляем информацию о контакте, связанном со сделкой
        if ($deal['contact_id']) {
            $contentData['Контакт'] = $deal['first_name'] . ' ' . $deal['last_name'] . ' (ID: ' . $deal['contact_id'] . ')';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CRM Система</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        
        .highlight {
            background-color: #ffff00;
        }
        
        a {
            text-decoration: none;
            color: #000;
            display: block;
            padding: 3px;
        }
        
        a:hover {
            text-decoration: underline;
        }
        
        .menu-cell {
            width: 150px;
        }
        
        .list-cell {
            width: 200px;
        }
        
        .key-cell {
            width: 150px;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>Меню</th>
            <th>Список</th>
            <th colspan="2">Содержимое</th>
        </tr>
        <tr>
            <td class="menu-cell">
                <!-- Меню -->
                <a href="?section=deals" class="<?php echo $section === 'deals' ? 'highlight' : ''; ?>">Сделки</a>
                <a href="?section=contacts" class="<?php echo $section === 'contacts' ? 'highlight' : ''; ?>">Контакты</a>
            </td>
            <td class="list-cell">
                <!-- Список элементов -->
                <?php if ($section === 'contacts'): ?>
                    <?php foreach ($contacts as $item): ?>
                        <a href="?section=contacts&id=<?php echo $item['id']; ?>" 
                           class="<?php echo $selectedId == $item['id'] ? 'highlight' : ''; ?>">
                            <?php echo htmlspecialchars($item['full_name']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($deals as $item): ?>
                        <a href="?section=deals&id=<?php echo $item['id']; ?>"
                           class="<?php echo $selectedId == $item['id'] ? 'highlight' : ''; ?>">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </td>
            <?php if (!empty($contentData)): ?>
                <td class="key-cell">
                    <!-- Ключи -->
                    <?php foreach ($contentData as $key => $value): ?>
                        <div><?php echo htmlspecialchars($key); ?></div>
                    <?php endforeach; ?>
                </td>
                <td>
                    <!-- Значения -->
                    <?php foreach ($contentData as $value): ?>
                        <div><?php echo htmlspecialchars($value); ?></div>
                    <?php endforeach; ?>
                </td>
            <?php else: ?>
                <td colspan="2">
                    <p>Выберите элемент из списка для просмотра деталей.</p>
                </td>
            <?php endif; ?>
        </tr>
    </table>

    <script>
        // JavaScript для дополнительной интерактивности
        document.addEventListener('DOMContentLoaded', function() {
            // Можно добавить дополнительные функции, если потребуется
        });
    </script>
</body>
</html>