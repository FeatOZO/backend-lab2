<?php
$pageTitle = 'Лаб.1: Функции';
include 'header.php';

function getStatusBadge(string $status): string
{
    switch ($status) {
        case 'active':
            return '<span class="status active">Активен</span>';
        case 'banned':
            return '<span class="status banned">Забанен</span>';
        default:
            return '<span class="status unknown">Неизвестно</span>';
    }
}

$users = [
    ['login' => 'admin', 'status' => 'active'],
    ['login' => 'spammer123', 'status' => 'banned'],
    ['login' => 'guest', 'status' => 'pending'],
];
?>

<h2>Пользователи системы</h2>
<table class="info-table">
    <tr>
        <th>Логин</th>
        <th>Статус</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['login']) ?></td>
            <td><?= getStatusBadge($user['status']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'footer.php'; ?>
