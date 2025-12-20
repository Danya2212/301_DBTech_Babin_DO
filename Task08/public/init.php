<?php
// Скрипт для инициализации базы данных через веб-интерфейс
$dbPath = __DIR__ . '/../data/students.db';

// Удаляем старую БД если существует
if (file_exists($dbPath)) {
    unlink($dbPath);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Создание таблицы групп
$pdo->exec("CREATE TABLE groups (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    number TEXT NOT NULL UNIQUE
)");

// Создание таблицы студентов
$pdo->exec("CREATE TABLE students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    surname TEXT NOT NULL,
    name TEXT NOT NULL,
    patronymic TEXT,
    group_id INTEGER NOT NULL,
    gender TEXT NOT NULL CHECK(gender IN ('М', 'Ж')),
    FOREIGN KEY (group_id) REFERENCES groups(id)
)");

// Создание таблицы направлений обучения
$pdo->exec("CREATE TABLE directions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
)");

// Создание таблицы дисциплин
$pdo->exec("CREATE TABLE subjects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    direction_id INTEGER NOT NULL,
    course INTEGER NOT NULL CHECK(course >= 1 AND course <= 4),
    FOREIGN KEY (direction_id) REFERENCES directions(id)
)");

// Создание таблицы экзаменов
$pdo->exec("CREATE TABLE exams (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id INTEGER NOT NULL,
    subject_id INTEGER NOT NULL,
    exam_date DATE NOT NULL,
    grade INTEGER NOT NULL CHECK(grade >= 2 AND grade <= 5),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id)
)");

// Создание таблицы связи групп и направлений
$pdo->exec("CREATE TABLE group_directions (
    group_id INTEGER NOT NULL,
    direction_id INTEGER NOT NULL,
    PRIMARY KEY (group_id, direction_id),
    FOREIGN KEY (group_id) REFERENCES groups(id),
    FOREIGN KEY (direction_id) REFERENCES directions(id)
)");

// Заполнение справочников данными
// Группы
$groups = ['ИС-21', 'ИС-22', 'ПО-21', 'ПО-22', 'ВТ-21', 'ВТ-22'];
$stmt = $pdo->prepare("INSERT INTO groups (number) VALUES (?)");
foreach ($groups as $group) {
    $stmt->execute([$group]);
}

// Направления
$directions = ['Информационные системы', 'Программная инженерия', 'Вычислительная техника'];
$stmt = $pdo->prepare("INSERT INTO directions (name) VALUES (?)");
foreach ($directions as $direction) {
    $stmt->execute([$direction]);
}

// Связь групп и направлений
$groupDirections = [
    'ИС-21' => 'Информационные системы',
    'ИС-22' => 'Информационные системы',
    'ПО-21' => 'Программная инженерия',
    'ПО-22' => 'Программная инженерия',
    'ВТ-21' => 'Вычислительная техника',
    'ВТ-22' => 'Вычислительная техника'
];

$stmt = $pdo->prepare("
    INSERT INTO group_directions (group_id, direction_id)
    SELECT g.id, d.id
    FROM groups g, directions d
    WHERE g.number = ? AND d.name = ?
");

foreach ($groupDirections as $groupNum => $dirName) {
    $stmt->execute([$groupNum, $dirName]);
}

// Дисциплины
$subjects = [
    ['Базы данных', 'Информационные системы', 2],
    ['Базы данных', 'Информационные системы', 3],
    ['Веб-программирование', 'Информационные системы', 3],
    ['Веб-программирование', 'Информационные системы', 4],
    ['Программирование на Java', 'Программная инженерия', 2],
    ['Программирование на Java', 'Программная инженерия', 3],
    ['Архитектура ЭВМ', 'Вычислительная техника', 1],
    ['Архитектура ЭВМ', 'Вычислительная техника', 2],
    ['Операционные системы', 'Вычислительная техника', 2],
    ['Операционные системы', 'Вычислительная техника', 3],
];

$stmt = $pdo->prepare("
    INSERT INTO subjects (name, direction_id, course)
    SELECT ?, d.id, ?
    FROM directions d
    WHERE d.name = ?
");

foreach ($subjects as $subject) {
    $stmt->execute([$subject[0], $subject[2], $subject[1]]);
}

echo "База данных успешно создана и заполнена! <a href='index.php'>Перейти к приложению</a>";

