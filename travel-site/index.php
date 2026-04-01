<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Туристический каталог | Путешествуйте с нами</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/main.js" defer></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Главная</a></li>
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <li><a href="admin/">Админка</a></li>
                    <li><a href="admin/logout.php">Выход</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Выберите своё приключение</h1>
        <div class="search-container">
            <input type="text" id="search-input" placeholder="Поиск по названию или стране...">
        </div>
        <div id="tours-container" class="tours-grid"></div>
    </main>
    <div class="modal-overlay"></div>
    <div id="tour-modal" class="modal">
        <div id="modal-content"></div>
    </div>
    <footer>
        <p>&copy; 2026 Туристический каталог | Ваши идеальные путешествия начинаются здесь</p>
    </footer>
</body>
</html>