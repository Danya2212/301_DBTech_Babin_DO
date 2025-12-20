<?php
require_once 'config.php';

$pdo = getDB();
$filterGroup = $_GET['group'] ?? '';

// Получение списка групп для фильтра
$groupsStmt = $pdo->query("SELECT id, number FROM groups ORDER BY number");
$groups = $groupsStmt->fetchAll(PDO::FETCH_ASSOC);

// Формирование запроса для получения студентов
$sql = "SELECT s.id, s.surname, s.name, s.patronymic, s.gender, g.number as group_number
        FROM students s
        JOIN groups g ON s.group_id = g.id";

$params = [];
if ($filterGroup) {
    $sql .= " WHERE s.group_id = ?";
    $params[] = $filterGroup;
}

$sql .= " ORDER BY g.number, s.surname";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список студентов</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .filter {
            margin-bottom: 20px;
        }
        .filter select {
            padding: 8px;
            font-size: 14px;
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
        .btn-exams {
            background-color: #FF9800;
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
    </style>
</head>
<body>
    <h1>Список студентов</h1>
    
    <div class="filter">
        <form method="GET" action="">
            <label for="group">Фильтр по группе:</label>
            <select name="group" id="group" onchange="this.form.submit()">
                <option value="">Все группы</option>
                <?php foreach ($groups as $group): ?>
                    <option value="<?= htmlspecialchars($group['id']) ?>" 
                            <?= $filterGroup == $group['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($group['number']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Группа</th>
                <th>Фамилия</th>
                <th>Имя</th>
                <th>Отчество</th>
                <th>Пол</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($students)): ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Студенты не найдены</td>
                </tr>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= htmlspecialchars($student['group_number']) ?></td>
                        <td><?= htmlspecialchars($student['surname']) ?></td>
                        <td><?= htmlspecialchars($student['name']) ?></td>
                        <td><?= htmlspecialchars($student['patronymic'] ?? '') ?></td>
                        <td><?= htmlspecialchars($student['gender']) ?></td>
                        <td class="actions">
                            <a href="edit_student.php?id=<?= $student['id'] ?>" class="btn-edit">Редактировать</a>
                            <a href="delete_student.php?id=<?= $student['id'] ?>" class="btn-delete">Удалить</a>
                            <a href="exams.php?student_id=<?= $student['id'] ?>" class="btn-exams">Результаты экзаменов</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="add_student.php" class="btn-add">Добавить студента</a>
</body>
</html>

