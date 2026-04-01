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
    <title>Управление турами</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/admin.js" defer></script>
</head>
<body>
    <div class="admin-panel">
        <h1>Туры</h1>
        <button id="addTourBtn" class="btn">➕ Добавить тур</button>
        <div id="toursList"></div>
        <p><a href="index.php" class="btn">← Назад</a></p>
    </div>

    <div id="tourModal" class="modal">
        <form id="tourForm" enctype="multipart/form-data">
            <input type="hidden" id="tourId">
            <label>Название: <input type="text" id="tourTitle" required></label><br>
            <label>Локация: <input type="text" id="tourLocation" required></label><br>
            <label>Длительность (дней): <input type="number" id="tourDuration" required></label><br>
            <label>Цена (руб): <input type="number" id="tourPrice" required></label><br>
            <label>Описание: <textarea id="tourDescription" rows="4" required></textarea></label><br>
            <label>Изображение: <input type="file" id="tourImage" accept="image/*"></label><br>
            <button type="submit" class="btn">Сохранить</button>
            <button type="button" id="cancelModal" class="btn">Отмена</button>
        </form>
    </div>
</body>
</html>