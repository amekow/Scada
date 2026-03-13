<?php
session_start();
require_once "db.php";
header('Content-Type: application/json');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['error' => 'Brak autoryzacji']);
    exit();
}

// 1. Ostatni rekord dla schematu (rzutu) [cite: 311, 312]
$latest_query = mysqli_query($polaczenie, "SELECT * FROM pomiary ORDER BY id DESC LIMIT 1");
$latest = mysqli_fetch_assoc($latest_query) ?: ['x1'=>0, 'x2'=>0, 'x3'=>0, 'x4'=>0, 'x5'=>0, 'pozar'=>0, 'wentylacja'=>0, 'zalanie'=>0, 'wlamanie'=>0, 'co'=>0];

// 2. Dane do wykresu (15 ostatnich, posortowanych rosnąco)
$chart_query = mysqli_query($polaczenie, "SELECT * FROM (SELECT * FROM pomiary ORDER BY id DESC LIMIT 15) sub ORDER BY id ASC");
$chart_data = [];
while ($row = mysqli_fetch_assoc($chart_query)) {
    $time = date('H:i:s', strtotime($row['datetime']));
    $chart_data[] = [$time, (float)$row['x1'], (float)$row['x2'], (float)$row['x3'], (float)$row['x4'], (float)$row['x5']];
}

// 3. Ostatnie 10 wpisów do tabeli historycznej
$history_query = mysqli_query($polaczenie, "SELECT * FROM pomiary ORDER BY id DESC LIMIT 10");
$history_data = [];
while ($row = mysqli_fetch_assoc($history_query)) {
    $history_data[] = $row;
}

echo json_encode([
    'latest' => $latest,
    'chart' => $chart_data,
    'history' => $history_data
]);
?>