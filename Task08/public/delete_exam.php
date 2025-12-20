<?php
require_once 'config.php';

$pdo = getDB();
$id = $_GET['id'] ?? 0;
$student_id = $_GET['student_id'] ?? 0;

// Получение данных экзамена
$stmt = $pdo->prepare("
    SELECT e.*, s.name as subject_name, s.course
    FROM exams e
    JOIN subjects s ON e.subject_id = s.id
    WHERE e.id = ?
");
$stmt->execute([$id]);
$exam = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exam) {
    header("Location: exams.php?student_id=$student_id");
    exit;
}

// Обработка подтверждения удаления
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare("DELETE FROM exams WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: exams.php?student_id=$student_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Удалить экзамен</title>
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
        .exam-info {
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
    <h1>Удалить экзамен</h1>
    
    <div class="warning">
        <strong>Внимание!</strong> Вы уверены, что хотите удалить этот экзамен? Это действие нельзя отменить.
    </div>
    
    <div class="exam-info">
        <p><strong>Дисциплина:</strong> <?= htmlspecialchars($exam['subject_name']) ?></p>
        <p><strong>Курс:</strong> <?= htmlspecialchars($exam['course']) ?></p>
        <p><strong>Дата:</strong> <?= htmlspecialchars($exam['exam_date']) ?></p>
        <p><strong>Оценка:</strong> <?= htmlspecialchars($exam['grade']) ?></p>
    </div>
    
    <form method="POST">
        <input type="hidden" name="confirm" value="1">
        <button type="submit">Да, удалить</button>
    </form>
    <a href="exams.php?student_id=<?= $student_id ?>" class="cancel">Отмена</a>
</body>
</html>

