<?php
require_once 'config.php';

$pdo = getDB();
$id = $_GET['id'] ?? 0;

// Получение данных студента
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header('Location: index.php');
    exit;
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $surname = $_POST['surname'] ?? '';
    $name = $_POST['name'] ?? '';
    $patronymic = $_POST['patronymic'] ?? '';
    $group_id = $_POST['group_id'] ?? '';
    $gender = $_POST['gender'] ?? '';

    if ($surname && $name && $group_id && $gender) {
        $stmt = $pdo->prepare("UPDATE students SET surname = ?, name = ?, patronymic = ?, group_id = ?, gender = ? WHERE id = ?");
        $stmt->execute([$surname, $name, $patronymic ?: null, $group_id, $gender, $id]);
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
    <title>Редактировать студента</title>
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
    <h1>Редактировать студента</h1>
    
    <form method="POST">
        <div class="form-group">
            <label for="surname">Фамилия *</label>
            <input type="text" id="surname" name="surname" value="<?= htmlspecialchars($student['surname']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="name">Имя *</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="patronymic">Отчество</label>
            <input type="text" id="patronymic" name="patronymic" value="<?= htmlspecialchars($student['patronymic'] ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="group_id">Группа *</label>
            <select id="group_id" name="group_id" required>
                <option value="">Выберите группу</option>
                <?php foreach ($groups as $group): ?>
                    <option value="<?= htmlspecialchars($group['id']) ?>" 
                            <?= $student['group_id'] == $group['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($group['number']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Пол *</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="gender" value="М" <?= $student['gender'] == 'М' ? 'checked' : '' ?> required> Мужской
                </label>
                <label>
                    <input type="radio" name="gender" value="Ж" <?= $student['gender'] == 'Ж' ? 'checked' : '' ?> required> Женский
                </label>
            </div>
        </div>
        
        <button type="submit">Сохранить</button>
        <a href="index.php" class="cancel">Отмена</a>
    </form>
</body>
</html>

