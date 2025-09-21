<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['Kode_Laporan'];
    $judul = $_POST['Judul_Laporan'];
    $deskripsi = $_POST['Deskripsi_Laporan'];
    $alamat = $_POST['Alamat'];
    $tanggal = $_POST['Tanggal_Kejadian'];

    $bukti = '';
    if (isset($_FILES['Bukti']) && $_FILES['Bukti']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $fileName = basename($_FILES['Bukti']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['Bukti']['tmp_name'], $targetPath)) {
            $bukti = $fileName;
        }
    }

    if ($bukti) {
        $query = "UPDATE laporan SET Judul = ?, Deskripsi = ?, Alamat = ?, Tanggal = ?, Bukti = ? WHERE Kode_Laporan = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssi", $judul, $deskripsi, $alamat, $tanggal, $bukti, $id);
    } else {
        $query = "UPDATE laporan SET Judul = ?, Deskripsi = ?, Alamat = ?, Tanggal = ? WHERE Kode_Laporan = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssi", $judul, $deskripsi, $alamat, $tanggal, $id);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: riwayat_pelapor.php");
    exit;
}
?>
