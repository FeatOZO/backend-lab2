<?php
$pageTitle = 'Лаб.1: Переменные';
include 'header.php';

$product = 'iPhone 15';
$price = 100000;
$discountPercent = 10;
$discountAmount = ($price * $discountPercent) / 100;
$finalPrice = $price - $discountAmount;
$isExpensive = $finalPrice > 50000;
?>

<h2>Карточка товара</h2>
<div class="product-card">
    <h3><?= htmlspecialchars($product) ?></h3>
    <p>Цена: <s><?= $price ?> руб.</s></p>
    <p>Скидка: <span class="danger"><?= $discountPercent ?>%</span></p>
    <hr>
    <h4>Итого: <?= $finalPrice ?> руб.</h4>
    <?php if ($isExpensive): ?>
        <p class="note">* Товар относится к категории люкс</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
