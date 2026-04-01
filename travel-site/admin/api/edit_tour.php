<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}
$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$location = trim($_POST['location'] ?? '');
$duration = (int)($_POST['duration'] ?? 0);
$price = (float)($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
if (!$id || !$title || !$location || $duration <= 0 || $price <= 0 || !$description) {
    echo json_encode(['success' => false, 'error' => 'Не хватает данных']);
    exit;
}
$file = __DIR__ . '/../../data/tours.json';
$tours = json_decode(file_get_contents($file), true);
$found = false;
foreach ($tours as &$t) {
    if ($t['id'] == $id) {
        $t['title'] = htmlspecialchars($title, ENT_QUOTES);
        $t['location'] = htmlspecialchars($location, ENT_QUOTES);
        $t['duration'] = $duration;
        $t['price'] = $price;
        $t['description'] = htmlspecialchars($description, ENT_QUOTES);
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../uploads/';
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
            $t['image'] = 'uploads/' . $filename;
        }
        $found = true;
        break;
    }
}
if (!$found) {
    echo json_encode(['success' => false, 'error' => 'Тур не найден']);
    exit;
}
file_put_contents($file, json_encode($tours, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(['success' => true]);