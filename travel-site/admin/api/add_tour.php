<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}
$title = trim($_POST['title'] ?? '');
$location = trim($_POST['location'] ?? '');
$duration = (int)($_POST['duration'] ?? 0);
$price = (float)($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
if (!$title || !$location || $duration <= 0 || $price <= 0 || !$description) {
    echo json_encode(['success' => false, 'error' => 'Не хватает данных']);
    exit;
}
$imagePath = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
    $imagePath = 'uploads/' . $filename;
} else {
    $imagePath = 'uploads/default.jpg';
}
$file = __DIR__ . '/../../data/tours.json';
$tours = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
$newId = 1;
foreach ($tours as $t) if ($t['id'] >= $newId) $newId = $t['id'] + 1;
$newTour = [
    'id' => $newId,
    'title' => htmlspecialchars($title, ENT_QUOTES),
    'location' => htmlspecialchars($location, ENT_QUOTES),
    'duration' => $duration,
    'price' => $price,
    'description' => htmlspecialchars($description, ENT_QUOTES),
    'image' => $imagePath
];
$tours[] = $newTour;
file_put_contents($file, json_encode($tours, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(['success' => true]);