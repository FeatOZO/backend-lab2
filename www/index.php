<?php
$pageTitle = 'Главная';
include 'header.php';
?>

<section class="hero-card">
    <h2>Что реализовано во 2 лабораторной работе</h2>
    <ul class="feature-list">
        <li>Форма перевода рублей в доллары и евро через <code>$_GET</code>.</li>
        <li>Вывод таблицы умножения через цикл <code>for</code>.</li>
        <li>Галерея изображений из массива ссылок через <code>foreach</code>.</li>
        <li>Обработка текста функциями <code>trim()</code>, <code>strlen()</code>, <code>mb_strlen()</code>, <code>mb_strtolower()</code>, <code>mb_strtoupper()</code>, <code>str_replace()</code>.</li>
        <li>Форма обратной связи с сохранением комментариев в таблицу <code>comments</code>.</li>
        <li>Шаблонизация сайта через <code>header.php</code> и <code>footer.php</code>.</li>
    </ul>
</section>

<section class="card-grid">
    <article class="card">
        <h3>Задание 1</h3>
        <p>Форма перевода валюты и таблица умножения.</p>
        <a class="btn" href="task1.php">Открыть</a>
    </article>
    <article class="card">
        <h3>Задание 2</h3>
        <p>Галерея картинок из массива ссылок.</p>
        <a class="btn" href="task2.php">Открыть</a>
    </article>
    <article class="card">
        <h3>Задание 3</h3>
        <p>Обработка строки и демонстрация строковых функций.</p>
        <a class="btn" href="task3.php">Открыть</a>
    </article>
    <article class="card">
        <h3>Задание 4</h3>
        <p>Форма обратной связи и работа с базой данных MySQL.</p>
        <a class="btn" href="feedback.php">Открыть</a>
    </article>
</section>

<?php include 'footer.php'; ?>
