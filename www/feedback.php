<?php
$pageTitle = 'Задание 4';
require 'db.php';

$conn->query(
    "CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        author VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
);

$author = trim($_POST['author'] ?? '');
$message = trim($_POST['message'] ?? '');
$statusMessage = '';
$statusClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($author === '' || $message === '') {
        $statusMessage = 'Пожалуйста, заполните имя и комментарий.';
        $statusClass = 'error';
    } else {
        $stmt = $conn->prepare('INSERT INTO comments (author, message) VALUES (?, ?)');
        $stmt->bind_param('ss', $author, $message);
        $stmt->execute();
        $stmt->close();

        header('Location: feedback.php?success=1');
        exit;
    }
}

$comments = $conn->query('SELECT * FROM comments ORDER BY id DESC');

include 'header.php';
?>

<h2>Форма обратной связи</h2>
<p>Данные формы отправляются методом <code>POST</code> и сохраняются в таблицу <code>comments</code>.</p>

<?php if (isset($_GET['success'])): ?>
    <div class="alert success">Комментарий успешно сохранён в базе данных.</div>
<?php endif; ?>

<?php if ($statusMessage !== ''): ?>
    <div class="alert <?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($statusMessage) ?></div>
<?php endif; ?>

<form method="POST" action="feedback.php" class="form-card">
    <label for="author">Ваше имя:</label>
    <input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>" placeholder="Введите имя">

    <label for="message">Комментарий:</label>
    <textarea id="message" name="message" rows="5" placeholder="Введите комментарий"><?= htmlspecialchars($message) ?></textarea>

    <button type="submit">Отправить</button>
</form>

<section class="comments-section">
    <h3>Все комментарии</h3>
    <?php while ($row = $comments->fetch_assoc()): ?>
        <div class="comment-card">
            <div class="comment-head">
                <strong><?= htmlspecialchars($row['author']) ?></strong>
                <span><?= htmlspecialchars($row['created_at']) ?></span>
            </div>
            <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
        </div>
    <?php endwhile; ?>
</section>

<?php
$conn->close();
include 'footer.php';
?>
