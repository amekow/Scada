<?php
session_start();
require_once "db.php";
header('Content-Type: application/json');

// Zabezpieczenie przed nieautoryzowanym wstawianiem danych
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'error' => 'Brak autoryzacji']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['x1'])) {
        $x1 = floatval($data['x1']);
        $x2 = floatval($data['x2']);
        $x3 = floatval($data['x3']);
        $x4 = floatval($data['x4']);
        $x5 = floatval($data['x5']);
        $pozar = intval($data['pozar']);
        $wentylacja = intval($data['wentylacja']);
        $zalanie = intval($data['zalanie']);
        $wlamanie = intval($data['wlamanie']);
        $co = intval($data['co']);

        $stmt = $polaczenie->prepare("INSERT INTO pomiary (x1, x2, x3, x4, x5, pozar, wentylacja, zalanie, wlamanie, co) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("dddddiiiii", $x1, $x2, $x3, $x4, $x5, $pozar, $wentylacja, $zalanie, $wlamanie, $co);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $polaczenie->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Brak danych']);
    }
}
?>