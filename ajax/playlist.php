<?php
    header('Content-Type: application/json');
    require_once "../polaczDB.php";
    
    $idp_id = $_POST['nr'];
    
    $sql  = "SELECT * FROM playlistdatabase p LEFT JOIN song s ON s.id=p.ids LEFT JOIN users u ON u.id=s.idu WHERE p.idpl=$idp_id";
    $result = $polaczenie->query($sql);
    $playlist = [];
    while($row = $result->fetch_assoc()) 
    {
        $file_path = "songs/" . $row['username'] . "/" . $row['filename'];
        $playlist[] = ["file" => $file_path, "title" => $row["title"]];
    }

echo json_encode($playlist);
