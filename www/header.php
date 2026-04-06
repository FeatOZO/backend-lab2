<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Лабораторная работа №2';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1>Lab2</h1>
            <p class="subtitle">Основы синтаксиса PHP</p>
        </div>
    </header>

    <nav class="main-nav">
        <div class="container nav-wrap">
            <a href="index.php">Главная</a>
            <a href="basics.php">Лаб.1: Переменные</a>
            <a href="control.php">Лаб.1: Switch</a>
            <a href="arrays.php">Лаб.1: Массивы</a>
            <a href="functions.php">Лаб.1: Функции</a>
            <a href="task1.php">Задание 1</a>
            <a href="task2.php">Задание 2</a>
            <a href="task3.php">Задание 3</a>
            <a href="feedback.php">Задание 4</a>
        </div>
    </nav>

    <main class="container">
