<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { 
    header('Location: login.php'); 
    exit(); 
}
$lab_number = "Laboratorium 12a - SCADA"; 
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>My SCADA - <?= $lab_number ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <style>
        .scada-container { position: relative; display: inline-block; width: 85%; max-width: 700px; margin: 0 auto; text-align: left; }
        .scada-container img { width: 100%; height: auto; border: 2px solid #ccc; border-radius: 5px; display: block; }
        
        .sensor-badge { 
            position: absolute; 
            background-color: yellow; 
            color: black; 
            border: 2px solid black; 
            padding: 4px 8px; 
            font-weight: bold; 
            font-size: 14px; 
            box-shadow: 2px 2px 5px rgba(0,0,0,0.5); 
            transform: translate(-50%, -50%); 
            z-index: 10; 
            text-align: center;
        }
        
        .room-overlay { position: absolute; z-index: 5; transition: background-color 0.5s ease; mix-blend-mode: multiply; }
        
        /* Pozycje pokojów */
        #overlay-x3 { top: 56%; left: 4%; width: 34%; height: 23%; }
        #overlay-x4 { top: 4%; left: 61.5%; width: 35%; height: 39%; }
        #overlay-x5 { top: 43%; left: 61.5%; width: 35%; height: 36%; }

        /* Pozycje czujników */
        #sensor-x3 { top: 67%; left: 21%; }
        #sensor-x4 { top: 23%; left: 79%; }
        #sensor-x5 { top: 61%; left: 79%; }
        #sensor-x1 { top: 25%; left: 108%; background-color: #f8cbad; }
        #sensor-x2 { top: 40%; left: 108%; background-color: #bdd7ee; }

        .alert-icon { position: absolute; z-index: 20; font-size: 2rem; display: none; }
        #alarm-fire { top: 15%; left: 20%; }
        #alarm-flood { top: 10%; left: 15%; color: blue; }
        #alarm-burglar { top: 70%; left: 45%; color: orange; }
        #alarm-co { top: 45%; left: 45%; font-size: 1.5rem; }
        
        @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0; } 100% { opacity: 1; } }
        .blinking { animation: blink 1s infinite; color: red; font-weight: bold; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="scada.php">Mój Projekt SCADA - <?= $lab_number ?></a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <span class="text-white">Witaj, <strong><?= htmlspecialchars($_SESSION['user'] ?? 'Gość') ?></strong></span>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Menu
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="formularz.php" target="_blank">Otwórz Sterownik (Zmień parametry)</a></li>
                            <li><a class="dropdown-item" href="info.php" target="_blank">Podgląd Geolokalizacji (Pkt. 12)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger fw-bold" href="logout.php">Wyloguj</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-dark text-white"><h5 class="mb-0">Wizualizacja procesu</h5></div>
                    <div class="card-body text-center">
                        <div class="scada-container">
                            <img src="wnetrze-Archicad.jpg" alt="Rzut budynku">
                            
                            <div id="alarm-fire" class="alert-icon blinking">🔥 POŻAR!</div>
                            <div id="alarm-flood" class="alert-icon blinking">💧 ZALANIE!</div>
                            <div id="alarm-burglar" class="alert-icon blinking">🥷 WŁAMANIE!</div>
                            <div id="alarm-co" class="alert-icon blinking">☠️ CO!</div>
                            <div id="icon-vent" class="alert-icon" style="top: 5%; left: auto; right: 5%;">💨 <span id="vent-speed" style="font-size: 1rem; background: white; padding: 2px; border-radius: 3px;"></span></div>

                            <div class="room-overlay" id="overlay-x3"></div>
                            <div class="room-overlay" id="overlay-x4"></div>
                            <div class="room-overlay" id="overlay-x5"></div>

                            <div class="sensor-badge" id="sensor-x3">X3: --</div>
                            <div class="sensor-badge" id="sensor-x4">X4: --</div>
                            <div class="sensor-badge" id="sensor-x5">X5: --</div>
                            <div class="sensor-badge" id="sensor-x1">X1:<br>--</div>
                            <div class="sensor-badge" id="sensor-x2">X2:<br>--</div>
                        </div>
                        
                        <div class="mt-4">
                            <a href="formularz.php" target="_blank" class="btn btn-primary px-4 shadow-sm">Otwórz Sterownik</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white"><h5 class="mb-0">Temperatura Zasilania (Google Gauge)</h5></div>
                    <div class="card-body d-flex justify-content-center">
                        <div id="gauge_chart" style="width: 400px; height: 120px;"></div>
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white"><h5 class="mb-0">Wykres Historii (Google LineChart)</h5></div>
                    <div class="card-body">
                        <div id="curve_chart" style="width: 100%; height: 220px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light"><h5 class="mb-0">Historia w tabeli (ostatnie 10 wpisów)</h5></div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped table-hover mb-0 text-center">
                            <thead class="table-dark">
                                <tr><th>ID</th><th>X1</th><th>X2</th><th>X3</th><th>X4</th><th>X5</th><th>Pożar</th><th>Zalanie</th><th>Włamanie</th><th>CO</th><th>Wentylacja</th><th>Czas</th></tr>
                            </thead>
                            <tbody id="history-table-body">
                                <tr><td colspan="12">Ładowanie danych...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        google.charts.load('current', {'packages':['corechart', 'gauge']});
        let googleLineObj = null, googleGaugeObj = null;
        let lineOptions = { title: 'Wykres temperatur', curveType: 'function', legend: { position: 'bottom' }, chartArea: {width: '90%', height: '60%'} };
        let gaugeOptions = { width: 400, height: 120, redFrom: 80, redTo: 100, yellowFrom:60, yellowTo: 80, minorTicks: 5, min: -50, max: 100 };

        google.charts.setOnLoadCallback(() => {
            googleLineObj = new google.visualization.LineChart(document.getElementById('curve_chart'));
            googleGaugeObj = new google.visualization.Gauge(document.getElementById('gauge_chart'));
            fetchData();
        });

        function getOverlayColor(t) {
            t = parseFloat(t);
            if (t < 10) return 'rgba(0, 0, 255, 0.4)';
            if (t >= 10 && t < 20) return 'rgba(0, 255, 0, 0.4)';
            if (t >= 20 && t < 25) return 'transparent';
            if (t >= 25 && t < 30) return 'rgba(255, 165, 0, 0.4)';
            if (t >= 30) return 'rgba(255, 0, 0, 0.4)';
            return 'transparent';
        }

        function fetchData() {
            fetch('api_get_data.php')
                .then(res => res.json())
                .then(data => {
                    if(data.error) return;

                    document.getElementById('sensor-x1').innerHTML = `X1:<br>${data.latest.x1}`;
                    document.getElementById('sensor-x2').innerHTML = `X2:<br>${data.latest.x2}`;
                    document.getElementById('sensor-x3').innerText = `X3: ${data.latest.x3}`;
                    document.getElementById('sensor-x4').innerText = `X4: ${data.latest.x4}`;
                    document.getElementById('sensor-x5').innerText = `X5: ${data.latest.x5}`;

                    document.getElementById('overlay-x3').style.backgroundColor = getOverlayColor(data.latest.x3);
                    document.getElementById('overlay-x4').style.backgroundColor = getOverlayColor(data.latest.x4);
                    document.getElementById('overlay-x5').style.backgroundColor = getOverlayColor(data.latest.x5);

                    document.getElementById('alarm-fire').style.display = (data.latest.pozar == 1) ? 'block' : 'none';
                    document.getElementById('alarm-flood').style.display = (data.latest.zalanie == 1) ? 'block' : 'none';
                    document.getElementById('alarm-burglar').style.display = (data.latest.wlamanie == 1) ? 'block' : 'none';
                    document.getElementById('alarm-co').style.display = (data.latest.co == 1) ? 'block' : 'none';
                    
                    const ventIcon = document.getElementById('icon-vent');
                    if(data.latest.wentylacja == 0) {
                        ventIcon.style.display = 'none';
                    } else {
                        ventIcon.style.display = 'block';
                        document.getElementById('vent-speed').innerText = (data.latest.wentylacja == 1) ? "Bieg 1" : "MAX";
                    }

                    let tbodyHtml = '';
                    if (data.history.length > 0) {
                        data.history.forEach(row => {
                            let wTekst = row.wentylacja == 0 ? 'Wył' : (row.wentylacja == 1 ? 'Bieg 1' : 'Bieg 2');
                            tbodyHtml += `<tr>
                                <td>${row.id}</td>
                                <td>${row.x1}</td><td>${row.x2}</td><td>${row.x3}</td><td>${row.x4}</td><td>${row.x5}</td>
                                <td>${row.pozar == 1 ? '🔥' : '-'}</td>
                                <td>${row.zalanie == 1 ? '💧' : '-'}</td>
                                <td>${row.wlamanie == 1 ? '🥷' : '-'}</td>
                                <td>${row.co == 1 ? '☠️' : '-'}</td>
                                <td>${wTekst}</td>
                                <td>${row.datetime}</td>
                            </tr>`;
                        });
                    }
                    document.getElementById('history-table-body').innerHTML = tbodyHtml;

                    if (googleLineObj && data.chart.length > 0) {
                        let chartRows = [['Czas', 'X1', 'X2', 'X3', 'X4', 'X5']];
                        data.chart.forEach(c => chartRows.push(c));
                        googleLineObj.draw(google.visualization.arrayToDataTable(chartRows), lineOptions);
                    }
                    
                    if (googleGaugeObj) {
                        let gaugeData = google.visualization.arrayToDataTable([
                            ['Label', 'Value'],
                            ['Zasilanie X1', parseFloat(data.latest.x1)],
                            ['Powrót X2', parseFloat(data.latest.x2)]
                        ]);
                        googleGaugeObj.draw(gaugeData, gaugeOptions);
                    }
                })
                .catch(err => console.error("Błąd połączenia z API: ", err));
        }

        setInterval(fetchData, 2000);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>