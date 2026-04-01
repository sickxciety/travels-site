<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}
$id = (int)($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['success' => false, 'error' => 'Нет ID']);
    exit;
}
$file = __DIR__ . '/../../data/tours.json';
$tours = json_decode(file_get_contents($file), true);
$newTours = array_filter($tours, function($t) use ($id) { return $t['id'] != $id; });
if (count($newTours) == count($tours)) {
    echo json_encode(['success' => false, 'error' => 'Тур не найден']);
    exit;
}
file_put_contents($file, json_encode(array_values($newTours), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(['success' => true]);