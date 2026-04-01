<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $usersFile = __DIR__ . '/../data/users.json';
    $users = json_decode(file_get_contents($usersFile), true);
    $valid = false;
    foreach ($users as $user) {
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
            $valid = true;
            break;
        }
    }
    if ($valid) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в админку</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div style="max-width: 400px; margin: 100px auto; background: white; padding: 2rem; border-radius: 28px;">
        <h1>Вход</h1>
        <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <form method="post">
            <label>Логин: <input type="text" name="username" required style="width:100%; padding:0.5rem; margin-top:0.25rem;"></label><br>
            <label>Пароль: <input type="password" name="password" required style="width:100%; padding:0.5rem; margin-top:0.25rem;"></label><br>
            <button type="submit" style="margin-top:1rem;">Войти</button>
        </form>
    </div>
</body>
</html>