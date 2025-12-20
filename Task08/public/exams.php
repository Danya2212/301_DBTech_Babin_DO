<?php
require_once 'config.php';

$pdo = getDB();
$student_id = $_GET['student_id'] ?? 0;

// Получение данных студента
$stmt = $pdo->prepare("SELECT s.*, g.number as group_number FROM students s JOIN groups g ON s.group_id = g.id WHERE s.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header('Location: index.php');
    exit;
}

// Получение экзаменов студента
$stmt = $pdo->prepare("
    SELECT e.id, e.exam_date, e.grade, s.name as subject_name, s.course
    FROM exams e
    JOIN subjects s ON e.subject_id = s.id
    WHERE e.student_id = ?
    ORDER BY e.exam_date DESC
");
$stmt->execute([$student_id]);
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результаты экзаменов</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .student-info {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .actions {
            white-space: nowrap;
        }
        .actions a {
            display: inline-block;
            margin-right: 5px;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
        }
        .btn-edit {
            background-color: #2196F3;
            color: white;
        }
        .btn-delete {
            background-color: #f44336;
            color: white;
        }
        .btn-add {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }
        .back {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 16px;
            background-color: #ccc;
            color: black;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <a href="index.php" class="back">← Назад к списку студентов</a>
    
    <h1>Результаты экзаменов</h1>
    
    <div class="student-info">
        <p><strong>Студент:</strong> <?= htmlspecialchars($student['surname'] . ' ' . $student['name'] . ' ' . ($student['patronymic'] ?? '')) ?></p>
        <p><strong>Группа:</strong> <?= htmlspecialchars($student['group_number']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Дата экзамена</th>
                <th>Дисциплина</th>
                <th>Курс</th>
                <th>Оценка</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($exams)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Экзамены не найдены</td>
                </tr>
            <?php else: ?>
                <?php foreach ($exams as $exam): ?>
                    <tr>
                        <td><?= htmlspecialchars($exam['exam_date']) ?></td>
                        <td><?= htmlspecialchars($exam['subject_name']) ?></td>
                        <td><?= htmlspecialchars($exam['course']) ?></td>
                        <td><?= htmlspecialchars($exam['grade']) ?></td>
                        <td class="actions">
                            <a href="edit_exam.php?id=<?= $exam['id'] ?>&student_id=<?= $student_id ?>" class="btn-edit">Редактировать</a>
                            <a href="delete_exam.php?id=<?= $exam['id'] ?>&student_id=<?= $student_id ?>" class="btn-delete">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="add_exam.php?student_id=<?= $student_id ?>" class="btn-add">Добавить экзамен</a>
</body>
</html>

