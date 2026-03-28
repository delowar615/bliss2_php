<?php
$jsonData = file_get_contents(__DIR__ . '/data.json');
$data = json_decode($jsonData, true);

// Раскидываем по переменным, чтобы не менять код в index.php
$tours = $data['tours'] ?? [];
$events = $data['events'] ?? [];
$reviews = $data['reviews'] ?? [];
?>
