<?php
session_start();
// Zbieranie podstawowych danych PHP
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$method = $_SERVER['REQUEST_METHOD'];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Informacje o kliencie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <h2 class="mb-4">Informacje Geolokalizacyjne i Przeglądarki</h2>
        
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Dane po stronie serwera (PHP)</div>
            <div class="card-body">
                <p><strong>Adres IP:</strong> <?= htmlspecialchars($ip_address) ?></p>
                <p><strong>User-Agent:</strong> <?= htmlspecialchars($user_agent) ?></p>
                <p><strong>Metoda żądania:</strong> <?= htmlspecialchars($method) ?></p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Dane po stronie klienta (JavaScript / HTML5)</div>
            <div class="card-body">
                <ul class="list-group list-group-flush" id="client-info">
                    <li class="list-group-item">Rozdzielczość ekranu: <span id="res"></span></li>
                    <li class="list-group-item">Głębia kolorów: <span id="color"></span></li>
                    <li class="list-group-item">Ciasteczka włączone: <span id="cookies"></span></li>
                    <li class="list-group-item">Język przeglądarki: <span id="lang"></span></li>
                    <li class="list-group-item text-danger"><strong>Geolokalizacja (GPS):</strong> <span id="geo">Pobieranie...</span></li>
                </ul>
            </div>
        </div>
        
        <a href="scada.php" class="btn btn-secondary mt-4">Wróć do SCADA</a>
    </div>

    <script>
        // Dane przeglądarki
        document.getElementById('res').innerText = window.screen.width + "x" + window.screen.height;
        document.getElementById('color').innerText = window.screen.colorDepth + "-bit";
        document.getElementById('cookies').innerText = navigator.cookieEnabled ? "Tak" : "Nie";
        document.getElementById('lang').innerText = navigator.language;

        // HTML5 Geolocation API
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    document.getElementById('geo').innerHTML = 
                        `Szerokość: ${position.coords.latitude}, Długość: ${position.coords.longitude} 
                        (Dokładność: ${position.coords.accuracy} m)`;
                    document.getElementById('geo').className = "text-success fw-bold";
                },
                function(error) {
                    document.getElementById('geo').innerText = "Błąd pobierania / Brak zgody użytkownika.";
                }
            );
        } else {
            document.getElementById('geo').innerText = "Geolokalizacja nie jest wspierana przez Twoją przeglądarkę.";
        }
    </script>
</body>
</html>