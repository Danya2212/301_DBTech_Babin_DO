<?php
require_once 'config.php';

$pdo = getDB();

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $surname = $_POST['surname'] ?? '';
    $name = $_POST['name'] ?? '';
    $patronymic = $_POST['patronymic'] ?? '';
    $group_id = $_POST['group_id'] ?? '';
    $gender = $_POST['gender'] ?? '';

    if ($surname && $name && $group_id && $gender) {
        $stmt = $pdo->prepare("INSERT INTO students (surname, name, patronymic, group_id, gender) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$surname, $name, $patronymic ?: null, $group_id, $gender]);
        header('Location: index.php');
        exit;
    }
}

// Получение списка групп
$groupsStmt = $pdo->query("SELECT id, number FROM groups ORDER BY number");
$groups = $groupsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить студента</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .radio-group {
            display: flex;
            gap: 20px;
        }
        .radio-group label {
            font-weight: normal;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .cancel {
            display: inline-block;
            margin-left: 10px;
            padding: 10px 20px;
            background-color: #ccc;
            color: black;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Добавить студента</h1>
    
    <form method="POST">
        <div class="form-group">
            <label for="surname">Фамилия *</label>
            <input type="text" id="surname" name="surname" required>
        </div>
        
        <div class="form-group">
            <label for="name">Имя *</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="patronymic">Отчество</label>
            <input type="text" id="patronymic" name="patronymic">
        </div>
        
        <div class="form-group">
            <label for="group_id">Группа *</label>
            <select id="group_id" name="group_id" required>
                <option value="">Выберите группу</option>
                <?php foreach ($groups as $group): ?>
                    <option value="<?= htmlspecialchars($group['id']) ?>">
                        <?= htmlspecialchars($group['number']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Пол *</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="gender" value="М" required> Мужской
                </label>
                <label>
                    <input type="radio" name="gender" value="Ж" required> Женский
                </label>
            </div>
        </div>
        
        <button type="submit">Сохранить</button>
        <a href="index.php" class="cancel">Отмена</a>
    </form>
</body>
</html>

