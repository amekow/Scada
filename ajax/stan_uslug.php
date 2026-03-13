<?php
declare(strict_types=1);
session_start();
if (!isset($_SESSION['loggedin']) or !isset($_SESSION['user']))
{
    header('Location: ../log-in/index.html');
    exit();
} 
$user = $_SESSION['user'];
$user_id = $_SESSION['user_id'];
//    $dbhost="localhost"; $dbuser="srv92940_z1"; $dbpassword="100Krotka!"; $dbname="srv92940_z1";
//    $polaczenie = mysqli_connect($dbhost, $dbuser, $dbpassword, $dbname);
//    if (!$polaczenie) {
//        $result = "Błąd połączenia z MySQL." . PHP_EOL;
//        $result = $result + "Errno: " . mysqli_connect_errno() . PHP_EOL;
//        $result = $result + "Error: " . mysqli_connect_error() . PHP_EOL;
//        exit;
//    }
include '../polaczDB.php';
    $sql =  "SELECT * FROM domeny ";
    if ($user == 'admin') {
        $sql .= "LEFT JOIN users ON users.id=domeny.user_id";
    } else {
        $sql .= "WHERE user_id={$_SESSION['user_id']}";
    }
    $rezultat = mysqli_query($polaczenie,$sql) or die ("Błąd zapytania do bazy: $dbname");
    $result = '<TABLE class="table  table-striped table-bordered">';
    $result .= '<thead class="thead-dark"><TR><th>id</th><th>Host</th><th>Port</th><th>Stan</th>';
    if ($user == 'admin') {
        $result .= '<th>Użytkownik</th>';
    }
    $result .= '</TR></thead><tbody>';
    while ($wiersz = mysqli_fetch_array ($rezultat)) {
        $id = $wiersz[0];
        $host = $wiersz[1];
        $port = $wiersz[2];
        $fp = @fsockopen($host, (int)$port, $errno, $errstr, 30);
        if ($fp) { $stan = 'Ok'; } else { $stan = "$errno $errstr"; }
        $result .= "<TR><TD>$id</TD><TD>$host</TD><TD>$port</TD><TD>$stan</TD>";
        if ($user == 'admin') {
            $result .= "<TD>{$wiersz['username']}</TD>";
        }
        $result .= "</TR>";
    }
    $result .= "</tbody></TABLE>";
    mysqli_close($polaczenie);
    echo $result;
