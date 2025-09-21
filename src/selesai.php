<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$id = $_GET['Kode_Laporan'];
$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_query($conn, "UPDATE laporan SET status_tindakan = 'Selesai' WHERE Kode_Laporan = '$id'");

header('Location: laporan.php');
?>