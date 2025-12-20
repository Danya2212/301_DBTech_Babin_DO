<?php
require_once 'config.php';

$pdo = getDB();
$id = $_GET['id'] ?? 0;

// Получение данных студента
$stmt = $pdo->prepare("SELECT s.*, g.number as group_number FROM students s JOIN groups g ON s.group_id = g.id WHERE s.id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header('Location: index.php');
    exit;
}

// Обработка подтверждения удаления
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Удалить студента</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #f44336;
        }
        .warning {
            background-color: #ffebee;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #f44336;
            margin-bottom: 20px;
        }
        .student-info {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        form {
            display: inline-block;
        }
        button {
            background-color: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #d32f2f;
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
    <h1>Удалить студента</h1>
    
    <div class="warning">
        <strong>Внимание!</strong> Вы уверены, что хотите удалить этого студента? Это действие нельзя отменить.
    </div>
    
    <div class="student-info">
        <p><strong>Группа:</strong> <?= htmlspecialchars($student['group_number']) ?></p>
        <p><strong>ФИО:</strong> <?= htmlspecialchars($student['surname'] . ' ' . $student['name'] . ' ' . ($student['patronymic'] ?? '')) ?></p>
        <p><strong>Пол:</strong> <?= htmlspecialchars($student['gender']) ?></p>
    </div>
    
    <form method="POST">
        <input type="hidden" name="confirm" value="1">
        <button type="submit">Да, удалить</button>
    </form>
    <a href="index.php" class="cancel">Отмена</a>
</body>
</html>

