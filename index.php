<?php
session_start();

$isLoggedIn = !empty($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
$userName = $_SESSION['user_name'] ?? 'Гість';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Головна сторінка</title>
</head>
<body>
    <header>
        <?php if ($isLoggedIn): ?>
            <span>Привіт, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>!</span>
            <a href="logout.php">[Вийти]</a>
            <a href="create.php">Створити завдання</a>
        <?php else: ?>
            <span>Ви увійшли як Гість.</span>
            <a href="login.php">[Увійти]</a>
        <?php endif; ?>
    </header>

    <main>
        <h1>Список завдань</h1>
    </main>
</body>
</html>