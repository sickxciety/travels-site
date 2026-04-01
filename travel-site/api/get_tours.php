<?php
header('Content-Type: application/json');
$file = __DIR__ . '/../data/tours.json';
if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}
$tours = json_decode(file_get_contents($file), true);
foreach ($tours as &$t) {
    $t['title'] = htmlspecialchars($t['title'], ENT_QUOTES);
    $t['location'] = htmlspecialchars($t['location'], ENT_QUOTES);
    $t['description'] = htmlspecialchars($t['description'], ENT_QUOTES);
}
echo json_encode($tours);