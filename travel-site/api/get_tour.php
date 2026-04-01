<?php
header('Content-Type: application/json');
$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    echo json_encode(['error' => 'No id']);
    exit;
}
$file = __DIR__ . '/../data/tours.json';
if (!file_exists($file)) {
    echo json_encode(['error' => 'File not found']);
    exit;
}
$tours = json_decode(file_get_contents($file), true);
$found = null;
foreach ($tours as $t) {
    if ($t['id'] == $id) {
        $found = $t;
        break;
    }
}
if (!$found) {
    echo json_encode(['error' => 'Not found']);
    exit;
}
$found['title'] = htmlspecialchars($found['title'], ENT_QUOTES);
$found['location'] = htmlspecialchars($found['location'], ENT_QUOTES);
$found['description'] = htmlspecialchars($found['description'], ENT_QUOTES);
echo json_encode($found);