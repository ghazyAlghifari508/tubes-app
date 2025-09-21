<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_laporan = $_POST['kode_laporan'];

    $sql = "DELETE FROM laporan WHERE Kode_Laporan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $kode_laporan);

    if ($stmt->execute()) {
        header("Location: riwayat_pelapor.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
