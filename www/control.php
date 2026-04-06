<?php
$pageTitle = 'Лаб.1: Switch';
$score = isset($_GET['score']) ? (int)$_GET['score'] : null;
$message = '';
$color = 'gray';

if ($score !== null) {
    switch ($score) {
        case 5:
            $message = 'Отлично! Вы получаете повышенную стипендию.';
            $color = '#2ecc71';
            break;
        case 4:
            $message = 'Хорошо. Но можно постараться лучше.';
            $color = '#3498db';
            break;
        case 3:
            $message = 'Удовлетворительно. Риск отчисления!';
            $color = '#f39c12';
            break;
        case 2:
            $message = 'Неудовлетворительно. Готовьтесь к пересдаче.';
            $color = '#e74c3c';
            break;
        default:
            $message = 'Некорректные данные.';
            $color = '#333333';
    }
}

include 'header.php';
?>

<h2>Управляющие конструкции (Switch)</h2>
<p>Введите оценку студента, чтобы узнать результат:</p>

<form method="GET" action="control.php" class="form-card inline-form">
    <label for="score">Оценка:</label>
    <input type="number" id="score" name="score" min="2" max="5" value="<?= $score !== null ? $score : '' ?>" placeholder="2-5">
    <button type="submit">Проверить</button>
</form>

<?php if ($score !== null): ?>
    <div class="result-card" style="background-color: <?= htmlspecialchars($color) ?>;">
        <h2>Оценка: <?= htmlspecialchars((string)$score) ?></h2>
        <p><?= htmlspecialchars($message) ?></p>
    </div>
    <p><a href="control.php">Очистить</a></p>
<?php else: ?>
    <p class="hint"><i>Введите число и нажмите кнопку...</i></p>
<?php endif; ?>

<?php include 'footer.php'; ?>
