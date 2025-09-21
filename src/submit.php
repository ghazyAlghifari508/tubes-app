<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    
    
    <?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelapor') {
    echo "Anda tidak memiliki akses untuk melakukan submit laporan.";
    header ('Location: halaman.php?message=Failed ');
    
    exit;
}
$judul = $_POST['judul'];
$isi = $_POST['laporan'];
$alamat = $_POST['alamat'];
$tanggal = $_POST['tanggal'];
$kode_pelapor = $_SESSION['kode_pelapor'];

if (!isset($_POST['kode_laporan']) || empty($_POST['kode_laporan'])) {
    $cek = $conn->prepare("SELECT COUNT(*) as jumlah FROM laporan WHERE Judul = ? AND Alamat = ? AND Tanggal = ? AND Kode_Pelapor = ?");
    $cek->bind_param("sssi", $judul, $alamat, $tanggal, $kode_pelapor);
    $cek->execute();
    $result = $cek->get_result();
    $row = $result->fetch_assoc();
    if ($row['jumlah'] > 0) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Laporan Duplikat',
                text: 'Laporan dengan judul dan alamat yang sama pada tanggal ini sudah pernah kamu kirim.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'halaman.php';
            });
        </script>";
        exit;
    }
}

if (isset($_POST['kode_laporan']) && !empty($_POST['kode_laporan'])) {
    $kode_laporan = $_POST['kode_laporan'];
    $stmt = $conn->prepare("UPDATE laporan SET Judul=?, Deskripsi=?, Alamat=?, Tanggal=? WHERE Kode_Laporan=?");
    $stmt->bind_param("ssssi", $judul, $isi, $alamat, $tanggal, $kode_laporan);
    $stmt->execute();
} else {
    $stmt = $conn->prepare("INSERT INTO laporan (Judul, Deskripsi, Alamat, Tanggal, Kode_Pelapor) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $judul, $isi, $alamat, $tanggal, $kode_pelapor);
    $stmt->execute();
    $kode_laporan = $stmt->insert_id;
}

   if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['bukti'];
    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $originalName = $file["name"];
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);

    $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $judul)); 
    $namaFile = "bukti-" . $slug . "." . $extension;
    $filePath = $uploadDir . $namaFile;

    $fileType = mime_content_type($file["tmp_name"]);
    $jenis = strpos($fileType, 'video') !== false ? 'Video' : 'Gambar';

    if (move_uploaded_file($file["tmp_name"], $filePath)) {
        $deskripsiBukti = "Bukti tambahan untuk laporan: " . $judul;

        $cek_bukti = $conn->prepare("SELECT COUNT(*) as jumlah FROM bukti WHERE Kode_Laporan = ?");
        $cek_bukti->bind_param("i", $kode_laporan);
        $cek_bukti->execute();
        $hasil = $cek_bukti->get_result()->fetch_assoc();

        if ($hasil['jumlah'] > 0) {
  
            $stmt2 = $conn->prepare("UPDATE bukti SET Jenis=?, Deskripsi=?, Path_File=? WHERE Kode_Laporan=?");
            $stmt2->bind_param("sssi", $jenis, $deskripsiBukti, $namaFile, $kode_laporan);
        } else {

            $stmt2 = $conn->prepare("INSERT INTO bukti (Jenis, Deskripsi, Path_File, Kode_Laporan) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("sssi", $jenis, $deskripsiBukti, $namaFile, $kode_laporan);
        }

        $stmt2->execute();
    }
}

header("Location: riwayat_pelapor.php");
exit;
?>

</body>
</html>