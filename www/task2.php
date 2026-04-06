<?php
$pageTitle = 'Задание 2';
$images = [
    'https://picsum.photos/seed/php-task-1/360/220',
    'https://picsum.photos/seed/php-task-2/360/220',
    'https://picsum.photos/seed/php-task-3/360/220',
    'https://picsum.photos/seed/php-task-4/360/220',
    'https://picsum.photos/seed/php-task-5/360/220',
    'https://picsum.photos/seed/php-task-6/360/220'
];

include 'header.php';
?>

<h2>Галерея изображений из массива</h2>
<p>Массив ссылок выводится на страницу при помощи цикла <code>foreach</code>.</p>

<div class="gallery-grid">
    <?php foreach ($images as $index => $image): ?>
        <figure class="gallery-card">
            <img src="<?= htmlspecialchars($image) ?>" alt="Изображение №<?= $index + 1 ?>">
            <figcaption>Изображение №<?= $index + 1 ?></figcaption>
        </figure>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
