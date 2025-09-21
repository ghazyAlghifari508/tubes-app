<?php
$koneksi = new mysqli("localhost", "root", "", "annpundung");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["bukti_file"]["name"]);
$uploadOk = 1;
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));


if (isset($_POST["kode_laporan"]) && isset($_FILES["bukti_file"])) {
    $kode_laporan = $_POST["kode_laporan"];
    $jenis = $_FILES["bukti_file"]["type"]; // Jenis MIME
    $deskripsi = basename($_FILES["bukti_file"]["name"]);

    if (move_uploaded_file($_FILES["bukti_file"]["tmp_name"], $target_file)) {

        $sql = "INSERT INTO bukti (Jenis, Deskripsi, Kode_Laporan) VALUES ('$jenis', '$deskripsi', '$kode_laporan')";
        if ($koneksi->query($sql) === TRUE) {
            echo "File berhasil diupload dan disimpan.";
        } else {
            echo "Gagal simpan ke database: " . $koneksi->error;
        }
    } else {
        echo "Gagal upload file.";
    }
} else {
    echo "Data tidak lengkap.";
}
$koneksi->close();
?>
