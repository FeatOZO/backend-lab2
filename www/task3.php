<?php
$pageTitle = 'Задание 3';
$text = $_GET['text'] ?? '';
$processed = null;

if ($text !== '') {
    $trimmed = trim($text);
    $processed = [
        'original' => $text,
        'trimmed' => $trimmed,
        'strlen' => strlen($trimmed),
        'mb_strlen' => mb_strlen($trimmed),
        'lower' => mb_strtolower($trimmed),
        'upper' => mb_strtoupper($trimmed),
        'censored' => str_replace('Chat GPT', '***', $trimmed),
    ];
}

include 'header.php';
?>

<h2>Обработка текста</h2>
<p>Введите короткий текст, чтобы увидеть работу строковых функций PHP.</p>

<form method="GET" action="task3.php" class="form-card">
    <label for="text">Введите текст:</label>
    <input type="text" id="text" name="text" value="<?= htmlspecialchars($text) ?>" placeholder="Например:   Привет, как дела   ">
    <button type="submit">Обработать</button>
</form>

<?php if ($processed !== null): ?>
    <div class="result-box">
        <h3>Результат обработки</h3>
        <table class="info-table">
            <tr>
                <th>Операция</th>
                <th>Результат</th>
            </tr>
            <tr>
                <td>Исходная строка</td>
                <td><?= htmlspecialchars($processed['original']) ?></td>
            </tr>
            <tr>
                <td>После trim()</td>
                <td><?= htmlspecialchars($processed['trimmed']) ?></td>
            </tr>
            <tr>
                <td>strlen()</td>
                <td><?= $processed['strlen'] ?></td>
            </tr>
            <tr>
                <td>mb_strlen()</td>
                <td><?= $processed['mb_strlen'] ?></td>
            </tr>
            <tr>
                <td>Нижний регистр</td>
                <td><?= htmlspecialchars($processed['lower']) ?></td>
            </tr>
            <tr>
                <td>Верхний регистр</td>
                <td><?= htmlspecialchars($processed['upper']) ?></td>
            </tr>
            <tr>
                <td>После цензуры</td>
                <td><?= htmlspecialchars($processed['censored']) ?></td>
            </tr>
        </table>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
