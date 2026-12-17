<?php
session_start();

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Створення завдання</title>
</head>
<body>
    <h1>Створення завдання</h1>
    <p><a href="index.php">На головну</a> | <a href="logout.php">Вийти</a></p>
</body>
</html>