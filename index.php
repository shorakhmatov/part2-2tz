<?php
/**
 * Главный файл приложения
 * Отображает интерфейс с меню и данными из базы
 */

// Подключаем файл с функцией соединения с базой данных
require_once 'db_connect.php';

// Получаем текущий выбранный раздел (по умолчанию "Контакты")
$section = isset($_GET['section']) ? $_GET['section'] : 'contacts';

// Получаем ID выбранного элемента (если есть)
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Получаем соединение с базой данных
$conn = getDbConnection();

// Функция для получения списка контактов
function getContacts($conn) {
    $stmt = $conn->query("SELECT id, CONCAT(first_name, ' ', last_name) AS full_name FROM contacts ORDER BY last_name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Функция для получения списка сделок
function getDeals($conn) {
    $stmt = $conn->query("SELECT id, name FROM deals ORDER BY id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Функция для получения данных о контакте по ID
function getContactById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Функция для получения сделок контакта
function getContactDeals($conn, $contactId) {
    $stmt = $conn->prepare("SELECT id, name, status, amount FROM deals WHERE contact_id = ?");
    $stmt->execute([$contactId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Функция для получения данных о сделке по ID
function getDealById($conn, $id) {
    $stmt = $conn->prepare("SELECT d.*, CONCAT(c.first_name, ' ', c.last_name) AS contact_name, c.id AS contact_id 
                           FROM deals d 
                           LEFT JOIN contacts c ON d.contact_id = c.id 
                           WHERE d.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Получаем списки для меню
$contactsList = getContacts($conn);
$dealsList = getDeals($conn);

// Получаем данные выбранного элемента
$selectedData = [];
$contentData = [];

if ($section === 'contacts' && $selectedId) {
    // Если выбран контакт, получаем его данные
    $selectedData = getContactById($conn, $selectedId);
    $contentData = [
        'id контакта' => $selectedId,
        'Имя' => $selectedData['first_name'],
        'Фамилия' => $selectedData['last_name']
    ];
    
    // Получаем сделки этого контакта
    $contactDeals = getContactDeals($conn, $selectedId);
    foreach ($contactDeals as $deal) {
        $contentData['id сделки: ' . $deal['id']] = $deal['name'];
    }
} elseif ($section === 'deals' && $selectedId) {
    // Если выбрана сделка, получаем её данные
    $selectedData = getDealById($conn, $selectedId);
    $contentData = [
        'id сделки' => $selectedId,
        'Наименование' => $selectedData['name'],
        'Сумма' => number_format($selectedData['amount'], 0, '.', ' '),
        'Статус' => $selectedData['status'],
        'Контакт' => $selectedData['contact_name'] . ' (ID: ' . $selectedData['contact_id'] . ')'
    ];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Система</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        
        .container {
            display: flex;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .menu {
            width: 150px;
            background-color: #f8f9fa;
            padding: 15px;
            border-right: 1px solid #e9ecef;
        }
        
        .menu h3 {
            margin-top: 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .menu li {
            padding: 8px 0;
        }
        
        .menu a {
            text-decoration: none;
            color: #495057;
            display: block;
        }
        
        .menu a:hover {
            color: #007bff;
        }
        
        .menu a.active {
            font-weight: bold;
            color: #007bff;
            background-color: #e9f5ff;
            padding: 5px;
            border-radius: 3px;
        }
        
        .content {
            flex: 1;
            padding: 20px;
            display: flex;
        }
        
        .list {
            width: 200px;
            border-right: 1px solid #e9ecef;
            padding-right: 15px;
            margin-right: 15px;
        }
        
        .list ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .list li {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .list a {
            text-decoration: none;
            color: #495057;
            display: block;
        }
        
        .list a:hover {
            color: #007bff;
        }
        
        .list a.active {
            font-weight: bold;
            color: #007bff;
            background-color: #e9f5ff;
            padding: 5px;
            border-radius: 3px;
        }
        
        .details {
            flex: 1;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #e9ecef;
        }
        
        table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Меню слева -->
        <div class="menu">
            <h3>Меню</h3>
            <ul>
                <li>
                    <a href="?section=deals" <?php echo $section === 'deals' ? 'class="active"' : ''; ?>>
                        Сделки
                    </a>
                </li>
                <li>
                    <a href="?section=contacts" <?php echo $section === 'contacts' ? 'class="active"' : ''; ?>>
                        Контакты
                    </a>
                </li>
            </ul>
        </div>
        
        <!-- Основной контент -->
        <div class="content">
            <!-- Список элементов -->
            <div class="list">
                <h3><?php echo $section === 'contacts' ? 'Контакты' : 'Сделки'; ?></h3>
                <ul>
                    <?php if ($section === 'contacts'): ?>
                        <?php foreach ($contactsList as $contact): ?>
                            <li>
                                <a href="?section=contacts&id=<?php echo $contact['id']; ?>" 
                                   <?php echo $selectedId == $contact['id'] ? 'class="active"' : ''; ?>>
                                    <?php echo htmlspecialchars($contact['full_name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($dealsList as $deal): ?>
                            <li>
                                <a href="?section=deals&id=<?php echo $deal['id']; ?>"
                                   <?php echo $selectedId == $deal['id'] ? 'class="active"' : ''; ?>>
                                    <?php echo htmlspecialchars($deal['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Детали выбранного элемента -->
            <div class="details">
                <?php if (!empty($contentData)): ?>
                    <h3>Содержимое</h3>
                    <table>
                        <tr>
                            <th>Поле</th>
                            <th>Значение</th>
                        </tr>
                        <?php foreach ($contentData as $key => $value): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($key); ?></td>
                                <td><?php echo htmlspecialchars($value); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>Выберите элемент из списка для просмотра деталей.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // JavaScript для интерактивности (если потребуется)
        document.addEventListener('DOMContentLoaded', function() {
            // Здесь можно добавить дополнительную логику на JavaScript
            console.log('Страница загружена');
        });
    </script>
</body>
</html>