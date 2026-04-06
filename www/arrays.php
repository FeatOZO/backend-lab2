<?php
$pageTitle = 'Лаб.1: Массивы';
include 'header.php';

$students = [
    ['name' => 'Алексей', 'age' => 20, 'course' => 2],
    ['name' => 'Марина', 'age' => 19, 'course' => 1],
    ['name' => 'Виктор', 'age' => 21, 'course' => 3],
];
?>

<h2>Список студентов</h2>
<ul class="student-list">
    <?php foreach ($students as $student): ?>
        <li>
            Студент <b><?= htmlspecialchars($student['name']) ?></b>,
            возраст: <?= $student['age'] ?> лет
            (<?= $student['course'] ?> курс).
        </li>
    <?php endforeach; ?>
</ul>

<?php include 'footer.php'; ?>
