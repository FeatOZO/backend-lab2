<?php
$servername = 'db';
$username = 'root';
$password = 'example';
$dbname = 'counter_db';

$maxRetries = 10;
$retryCount = 0;
$conn = null;

while ($retryCount < $maxRetries) {
    $conn = @new mysqli($servername, $username, $password, $dbname);

    if (!$conn->connect_error) {
        break;
    }

    $retryCount++;
    sleep(2);
}

if ($conn === null || $conn->connect_error) {
    die('<div class="alert error">Ошибка подключения к базе данных. Проверьте запуск Docker Compose и сервис MySQL.</div>');
}

$conn->set_charset('utf8mb4');
