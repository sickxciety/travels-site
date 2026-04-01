<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админка туров</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-panel">
        <h1>Управление турами</h1>
        <p><a href="manage_tours.php" class="btn">Редактировать туры</a></p>
        <p><a href="logout.php" class="btn">Выход</a></p>
    </div>
</body>
</html>