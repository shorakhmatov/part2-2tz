<?php
// Получаем текущий раздел (по умолчанию "Контакты")
$section = isset($_GET['section']) ? $_GET['section'] : 'contacts';

// Получаем ID выбранного элемента
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Получаем текущее действие (просмотр, редактирование, добавление, удаление)
$action = isset($_GET['action']) ? $_GET['action'] : 'view';

// Демо-данные для контактов
$contacts = [
    ['id' => 1, 'full_name' => 'Василий Иванов'],
    ['id' => 2, 'full_name' => 'Иван Петров'],
    ['id' => 3, 'full_name' => 'Наталья Сидорова'],
    ['id' => 4, 'full_name' => 'Ольга Смирнова'],
    ['id' => 5, 'full_name' => 'Алексей Кузнецов']
];

// Демо-данные для сделок
$deals = [
    ['id' => 1, 'name' => 'Пока думают'],
    ['id' => 2, 'name' => 'Хотят люстру'],
    ['id' => 3, 'name' => 'Хотят светильник'],
    ['id' => 4, 'name' => 'Заказ мебели'],
    ['id' => 5, 'name' => 'Ремонт офиса']
];

// Данные для отображения в правой части таблицы
$contentData = [];

// Если выбран контакт
if ($section === 'contacts' && $selectedId && $action === 'view') {
    // Находим контакт по ID
    foreach ($contacts as $contact) {
        if ($contact['id'] == $selectedId) {
            // Имитируем данные контакта
            $contentData['ID контакта'] = $contact['id'];
            $contentData['Имя'] = explode(' ', $contact['full_name'])[0];
            $contentData['Фамилия'] = explode(' ', $contact['full_name'])[1];
            
            // Имитируем связанные сделки
            if ($selectedId == 1) {
                $contentData['ID сделки: 2'] = 'Хотят люстру';
            } elseif ($selectedId == 2) {
                $contentData['ID сделки: 1'] = 'Пока думают';
                $contentData['ID сделки: 4'] = 'Заказ мебели';
            } elseif ($selectedId == 3) {
                $contentData['ID сделки: 3'] = 'Хотят светильник';
            }
            
            break;
        }
    }
}

// Если выбрана сделка
if ($section === 'deals' && $selectedId && $action === 'view') {
    // Находим сделку по ID
    foreach ($deals as $deal) {
        if ($deal['id'] == $selectedId) {
            // Имитируем данные сделки
            $contentData['ID сделки'] = $deal['id'];
            $contentData['Наименование'] = $deal['name'];
            $contentData['Сумма'] = number_format(rand(1000, 10000), 0, '.', ' ');
            
            // Имитируем статусы
            $statuses = ['Новая', 'В процессе', 'Завершена', 'Отменена'];
            $contentData['Статус'] = $statuses[array_rand($statuses)];
            
            // Имитируем связь с контактом
            if ($selectedId == 1) {
                $contentData['Контакт'] = 'Иван Петров (ID: 2)';
            } elseif ($selectedId == 2) {
                $contentData['Контакт'] = 'Василий Иванов (ID: 1)';
            } elseif ($selectedId == 3) {
                $contentData['Контакт'] = 'Наталья Сидорова (ID: 3)';
            } elseif ($selectedId == 4) {
                $contentData['Контакт'] = 'Иван Петров (ID: 2)';
            } elseif ($selectedId == 5) {
                $contentData['Контакт'] = 'Алексей Кузнецов (ID: 5)';
            }
            
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CRM Система (Демо)</title>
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
        
        .demo-notice {
            background-color: #ffeeee;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ffcccc;
            border-radius: 5px;
        }
        
        .button {
            display: inline-block;
            padding: 5px 10px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 5px 0;
            cursor: pointer;
            border: none;
        }
        
        .button.edit {
            background-color: #2196F3;
        }
        
        .button.delete {
            background-color: #f44336;
        }
        
        .button.add {
            background-color: #4CAF50;
        }
        
        .button.cancel {
            background-color: #9e9e9e;
        }
        
        .form-group {
            margin-bottom: 10px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        
        .action-buttons {
            margin-top: 10px;
            margin-bottom: 10px;
        }
        
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2px;
        }
    </style>
</head>
<body>
    <div class="demo-notice">
        <strong>Демо-режим:</strong> Это демонстрационная версия интерфейса без подключения к базе данных. Все данные являются тестовыми.
    </div>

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
                <!-- Кнопка добавления нового элемента -->
                <div class="action-buttons">
                    <?php if ($section === 'contacts'): ?>
                        <a href="?section=contacts&action=add" class="button add">+ Добавить контакт</a>
                    <?php else: ?>
                        <a href="?section=deals&action=add" class="button add">+ Добавить сделку</a>
                    <?php endif; ?>
                </div>
                
                <!-- Список элементов -->
                <?php if ($section === 'contacts'): ?>
                    <?php foreach ($contacts as $item): ?>
                        <div class="item-row">
                            <a href="?section=contacts&id=<?php echo $item['id']; ?>" 
                               class="<?php echo $selectedId == $item['id'] && $action === 'view' ? 'highlight' : ''; ?>" style="flex-grow: 1;">
                                <?php echo htmlspecialchars($item['full_name']); ?>
                            </a>
                            <div>
                                <a href="?section=contacts&id=<?php echo $item['id']; ?>&action=edit" class="button edit" style="font-size: 12px;">✎</a>
                                <a href="?section=contacts&id=<?php echo $item['id']; ?>&action=delete" class="button delete" style="font-size: 12px;">✕</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($deals as $item): ?>
                        <div class="item-row">
                            <a href="?section=deals&id=<?php echo $item['id']; ?>"
                               class="<?php echo $selectedId == $item['id'] && $action === 'view' ? 'highlight' : ''; ?>" style="flex-grow: 1;">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </a>
                            <div>
                                <a href="?section=deals&id=<?php echo $item['id']; ?>&action=edit" class="button edit" style="font-size: 12px;">✎</a>
                                <a href="?section=deals&id=<?php echo $item['id']; ?>&action=delete" class="button delete" style="font-size: 12px;">✕</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </td>
            
            <?php if ($action === 'add' || $action === 'edit'): ?>
                <td colspan="2">
                    <?php if ($section === 'contacts'): ?>
                        <!-- Форма для контакта -->
                        <h3><?php echo $action === 'add' ? 'Добавление нового контакта' : 'Редактирование контакта'; ?></h3>
                        <form method="GET" action="">
                            <input type="hidden" name="section" value="contacts">
                            <?php if ($action === 'edit'): ?>
                                <input type="hidden" name="id" value="<?php echo $selectedId; ?>">
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label for="first_name">Имя:</label>
                                <input type="text" id="first_name" name="first_name" required
                                       value="<?php echo $action === 'edit' && $selectedId ? explode(' ', $contacts[$selectedId-1]['full_name'])[0] : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="last_name">Фамилия:</label>
                                <input type="text" id="last_name" name="last_name" required
                                       value="<?php echo $action === 'edit' && $selectedId ? explode(' ', $contacts[$selectedId-1]['full_name'])[1] : ''; ?>">
                            </div>
                            
                            <div class="action-buttons">
                                <button type="submit" class="button add"><?php echo $action === 'add' ? 'Добавить' : 'Сохранить'; ?></button>
                                <a href="?section=contacts<?php echo $action === 'edit' && $selectedId ? '&id='.$selectedId : ''; ?>" class="button cancel">Отмена</a>
                            </div>
                        </form>
                        
                        <?php if ($action === 'add'): ?>
                            <div class="demo-notice" style="margin-top: 20px;">
                                <strong>Демо-режим:</strong> В демо-режиме данные не сохраняются. Нажатие на кнопку "Добавить" вернет вас к списку контактов.
                            </div>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <!-- Форма для сделки -->
                        <h3><?php echo $action === 'add' ? 'Добавление новой сделки' : 'Редактирование сделки'; ?></h3>
                        <form method="GET" action="">
                            <input type="hidden" name="section" value="deals">
                            <?php if ($action === 'edit'): ?>
                                <input type="hidden" name="id" value="<?php echo $selectedId; ?>">
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label for="name">Наименование:</label>
                                <input type="text" id="name" name="name" required
                                       value="<?php echo $action === 'edit' && $selectedId ? $deals[$selectedId-1]['name'] : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="amount">Сумма:</label>
                                <input type="number" id="amount" name="amount" required min="0"
                                       value="<?php echo $action === 'edit' ? rand(1000, 10000) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Статус:</label>
                                <select id="status" name="status">
                                    <option value="Новая">Новая</option>
                                    <option value="В процессе">В процессе</option>
                                    <option value="Завершена">Завершена</option>
                                    <option value="Отменена">Отменена</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_id">Контакт:</label>
                                <select id="contact_id" name="contact_id">
                                    <option value="">-- Выберите контакт --</option>
                                    <?php foreach ($contacts as $contact): ?>
                                        <option value="<?php echo $contact['id']; ?>">
                                            <?php echo htmlspecialchars($contact['full_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="action-buttons">
                                <button type="submit" class="button add"><?php echo $action === 'add' ? 'Добавить' : 'Сохранить'; ?></button>
                                <a href="?section=deals<?php echo $action === 'edit' && $selectedId ? '&id='.$selectedId : ''; ?>" class="button cancel">Отмена</a>
                            </div>
                        </form>
                        
                        <?php if ($action === 'add'): ?>
                            <div class="demo-notice" style="margin-top: 20px;">
                                <strong>Демо-режим:</strong> В демо-режиме данные не сохраняются. Нажатие на кнопку "Добавить" вернет вас к списку сделок.
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
                
            <?php elseif ($action === 'delete'): ?>
                <td colspan="2">
                    <h3>Удаление <?php echo $section === 'contacts' ? 'контакта' : 'сделки'; ?></h3>
                    <p>Вы действительно хотите удалить <?php echo $section === 'contacts' ? 'контакт' : 'сделку'; ?>?</p>
                    
                    <?php if ($section === 'contacts' && $selectedId): ?>
                        <p><strong>Контакт:</strong> <?php echo htmlspecialchars($contacts[$selectedId-1]['full_name']); ?></p>
                    <?php elseif ($section === 'deals' && $selectedId): ?>
                        <p><strong>Сделка:</strong> <?php echo htmlspecialchars($deals[$selectedId-1]['name']); ?></p>
                    <?php endif; ?>
                    
                    <div class="action-buttons">
                        <a href="?section=<?php echo $section; ?>" class="button delete">Удалить</a>
                        <a href="?section=<?php echo $section; ?>&id=<?php echo $selectedId; ?>" class="button cancel">Отмена</a>
                    </div>
                    
                    <div class="demo-notice" style="margin-top: 20px;">
                        <strong>Демо-режим:</strong> В демо-режиме данные не удаляются. Нажатие на кнопку "Удалить" вернет вас к списку.
                    </div>
                </td>
                
            <?php elseif (!empty($contentData)): ?>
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
                    
                    <!-- Кнопки действий -->
                    <div class="action-buttons" style="margin-top: 20px;">
                        <a href="?section=<?php echo $section; ?>&id=<?php echo $selectedId; ?>&action=edit" class="button edit">Редактировать</a>
                        <a href="?section=<?php echo $section; ?>&id=<?php echo $selectedId; ?>&action=delete" class="button delete">Удалить</a>
                    </div>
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