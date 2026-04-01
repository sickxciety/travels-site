<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}
$file = __DIR__ . '/../../data/tours.json';
if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}
echo file_get_contents($file);