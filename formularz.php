<?php
session_start();
require_once "db.php";

// Sprawdzenie czy użytkownik jest zalogowany
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Zapamiętanie strony, na którą użytkownik chciał wejść
    $_SESSION['redirect_to'] = 'formularz.php';
    header('Location: login.php');
    exit();
}

// Pobranie ostatniego wpisu z bazy danych, aby wypełnić formularz domyślnymi (ostatnimi) wartościami
$latest_query = mysqli_query($polaczenie, "SELECT * FROM pomiary ORDER BY id DESC LIMIT 1");
$latest = mysqli_fetch_assoc($latest_query) ?: [
    'x1' => 50, 'x2' => 40, 'x3' => 21, 'x4' => 22, 'x5' => 19,
    'pozar' => 0, 'zalanie' => 0, 'wlamanie' => 0, 'co' => 0, 'wentylacja' => 0
];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Wirtualny Sterownik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="card shadow-sm mx-auto" style="max-width: 450px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Symulator Sterownika</h5>
        </div>
        <div class="card-body">
            <div id="alert-box" class="alert d-none"></div>

            <form id="sterownikForm">
                <div class="mb-2">
                    <label class="form-label text-secondary fw-bold mb-1">Zasilanie (X1):</label>
                    <input type="number" id="x1" class="form-control" value="<?= htmlspecialchars($latest['x1']) ?>" min="-50" max="100" required>
                </div>
                <div class="mb-2">
                    <label class="form-label text-secondary fw-bold mb-1">Powrót (X2):</label>
                    <input type="number" id="x2" class="form-control" value="<?= htmlspecialchars($latest['x2']) ?>" min="-50" max="100" required>
                </div>
                <div class="mb-2">
                    <label class="form-label text-secondary fw-bold mb-1">Pokój 1 (X3):</label>
                    <input type="number" id="x3" class="form-control" value="<?= htmlspecialchars($latest['x3']) ?>" min="-50" max="100" required>
                </div>
                <div class="mb-2">
                    <label class="form-label text-secondary fw-bold mb-1">Pokój 2 (X4):</label>
                    <input type="number" id="x4" class="form-control" value="<?= htmlspecialchars($latest['x4']) ?>" min="-50" max="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary fw-bold mb-1">Pokój 3 (X5):</label>
                    <input type="number" id="x5" class="form-control" value="<?= htmlspecialchars($latest['x5']) ?>" min="-50" max="100" required>
                </div>
                
                <hr>
                <h6 class="mb-3 text-secondary">Elementy wariantowe:</h6>
                
                <div class="mb-2">
                    <label class="form-label mb-1">Pożar:</label>
                    <select id="pozar" class="form-select">
                        <option value="0" <?= $latest['pozar'] == 0 ? 'selected' : '' ?>>Brak</option>
                        <option value="1" <?= $latest['pozar'] == 1 ? 'selected' : '' ?>>WYKRYTO POŻAR!</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label mb-1">Zalanie:</label>
                    <select id="zalanie" class="form-select">
                        <option value="0" <?= $latest['zalanie'] == 0 ? 'selected' : '' ?>>Brak</option>
                        <option value="1" <?= $latest['zalanie'] == 1 ? 'selected' : '' ?>>WYKRYTO ZALANIE!</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label mb-1">Włamanie:</label>
                    <select id="wlamanie" class="form-select">
                        <option value="0" <?= $latest['wlamanie'] == 0 ? 'selected' : '' ?>>Nie</option>
                        <option value="1" <?= $latest['wlamanie'] == 1 ? 'selected' : '' ?>>WYKRYTO WŁAMANIE!</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label mb-1">Czujnik CO:</label>
                    <select id="co" class="form-select">
                        <option value="0" <?= $latest['co'] == 0 ? 'selected' : '' ?>>Norma</option>
                        <option value="1" <?= $latest['co'] == 1 ? 'selected' : '' ?>>PRZEKROCZENIE CO!</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label mb-1">Wentylacja:</label>
                    <select id="wentylacja" class="form-select">
                        <option value="0" <?= $latest['wentylacja'] == 0 ? 'selected' : '' ?>>Wyłączona</option>
                        <option value="1" <?= $latest['wentylacja'] == 1 ? 'selected' : '' ?>>Włączona - stopień 1</option>
                        <option value="2" <?= $latest['wentylacja'] == 2 ? 'selected' : '' ?>>Włączona - stopień 2</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Wyślij dane do SCADA</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('sterownikForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const data = {
                x1: document.getElementById('x1').value,
                x2: document.getElementById('x2').value,
                x3: document.getElementById('x3').value,
                x4: document.getElementById('x4').value,
                x5: document.getElementById('x5').value,
                pozar: document.getElementById('pozar').value,
                zalanie: document.getElementById('zalanie').value,
                wlamanie: document.getElementById('wlamanie').value,
                co: document.getElementById('co').value,
                wentylacja: document.getElementById('wentylacja').value
            };

            fetch('api_add_data.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                const alert = document.getElementById('alert-box');
                alert.classList.remove('d-none', 'alert-danger');
                if(data.success) {
                    alert.classList.add('alert-success');
                    alert.innerText = "Dane wysłane pomyślnie!";
                } else {
                    alert.classList.add('alert-danger');
                    alert.innerText = "Błąd zapisu!";
                }
                setTimeout(() => alert.classList.add('d-none'), 3000);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>