<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = mysqli_connect($host, $user, $pass, $db);
    function get_laporan(){
        global $conn;
        $result = mysqli_query($conn, "SELECT * FROM laporan WHERE status_tindakan !='Selesai' ");
        while ($row = mysqli_fetch_assoc ($result)) {
            $data[] = $row;
            
    }
    return $data;
    }
    $buktiQuery = $conn->prepare("SELECT * FROM bukti WHERE Kode_Laporan = ?");
    $buktiQuery->bind_param("i", $kode_laporan);
    $buktiQuery->execute();
    $buktiResult = $buktiQuery->get_result();
    
    
?>