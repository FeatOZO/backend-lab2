<?php
$pageTitle = 'Задание 1';
$rubles = isset($_GET['rub']) ? (float)$_GET['rub'] : null;
$usdRate = 90;
$eurRate = 100;

include 'header.php';
?>

<h2>Перевод валюты и таблица умножения</h2>
<p>Введите сумму в рублях. После отправки форма покажет эквивалент в долларах и евро, а также таблицу умножения для введённого числа.</p>

<form method="GET" action="task1.php" class="form-card">
    <label for="rub">Сумма в рублях:</label>
    <input type="number" step="0.01" min="0" id="rub" name="rub" value="<?= $rubles !== null ? htmlspecialchars((string)$rubles) : '' ?>" placeholder="Например, 5000">
    <button type="submit">Перевести</button>
</form>

<?php if ($rubles !== null): ?>
    <?php
    $usd = $rubles / $usdRate;
    $eur = $rubles / $eurRate;
    ?>
    <div class="result-box">
        <p><strong><?= htmlspecialchars((string)$rubles) ?> руб.</strong> = <strong><?= number_format($usd, 2, '.', ' ') ?> долларов</strong> и <strong><?= number_format($eur, 2, '.', ' ') ?> евро</strong>.</p>
    </div>

    <div class="result-box">
        <h3>Таблица умножения</h3>
        <ul class="math-list">
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <li><?= htmlspecialchars((string)$rubles) ?> x <?= $i ?> = <?= $rubles * $i ?></li>
            <?php endfor; ?>
        </ul>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
