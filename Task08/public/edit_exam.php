<?php
require_once 'config.php';

$pdo = getDB();
$id = $_GET['id'] ?? 0;
$student_id = $_GET['student_id'] ?? 0;

// Получение данных экзамена
$stmt = $pdo->prepare("
    SELECT e.*, s.direction_id, s.course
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

// Получение данных студента
$stmt = $pdo->prepare("SELECT s.*, g.number as group_number FROM students s JOIN groups g ON s.group_id = g.id WHERE s.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Получение направления группы
$stmt = $pdo->prepare("
    SELECT d.id, d.name 
    FROM group_directions gd
    JOIN directions d ON gd.direction_id = d.id
    WHERE gd.group_id = ?
");
$stmt->execute([$student['group_id']]);
$direction = $stmt->fetch(PDO::FETCH_ASSOC);

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = $_POST['subject_id'] ?? '';
    $exam_date = $_POST['exam_date'] ?? '';
    $grade = $_POST['grade'] ?? '';

    if ($subject_id && $exam_date && $grade) {
        $stmt = $pdo->prepare("UPDATE exams SET subject_id = ?, exam_date = ?, grade = ? WHERE id = ?");
        $stmt->execute([$subject_id, $exam_date, $grade, $id]);
        header("Location: exams.php?student_id=$student_id");
        exit;
    }
}

// Получение списка дисциплин для направления
$subjectsStmt = $pdo->prepare("
    SELECT id, name, course 
    FROM subjects 
    WHERE direction_id = ?
    ORDER BY course, name
");
$subjectsStmt->execute([$direction['id']]);
$subjects = $subjectsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать экзамен</title>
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
        .student-info {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        input[type="date"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 3px;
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
    <h1>Редактировать экзамен</h1>
    
    <div class="student-info">
        <p><strong>Студент:</strong> <?= htmlspecialchars($student['surname'] . ' ' . $student['name'] . ' ' . ($student['patronymic'] ?? '')) ?></p>
        <p><strong>Группа:</strong> <?= htmlspecialchars($student['group_number']) ?></p>
        <p><strong>Направление:</strong> <?= htmlspecialchars($direction['name']) ?></p>
    </div>
    
    <form method="POST">
        <div class="form-group">
            <label for="subject_id">Дисциплина *</label>
            <select id="subject_id" name="subject_id" required>
                <option value="">Выберите дисциплину</option>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= htmlspecialchars($subject['id']) ?>" 
                            <?= $exam['subject_id'] == $subject['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($subject['name']) ?> (<?= htmlspecialchars($subject['course']) ?> курс)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="exam_date">Дата экзамена *</label>
            <input type="date" id="exam_date" name="exam_date" value="<?= htmlspecialchars($exam['exam_date']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="grade">Оценка *</label>
            <input type="number" id="grade" name="grade" min="2" max="5" value="<?= htmlspecialchars($exam['grade']) ?>" required>
        </div>
        
        <button type="submit">Сохранить</button>
        <a href="exams.php?student_id=<?= $student_id ?>" class="cancel">Отмена</a>
    </form>
</body>
</html>

