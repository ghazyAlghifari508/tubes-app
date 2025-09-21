<?php 
$host = "localhost"; 
$user = "root";      
$pass = "";          
$db = "annpundung";       

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_POST['submit-k'])) {
    $nama = $_POST['nama-k'];
    $email = trim($_POST['email-k']);
    $pesan = $_POST['pesan-k'];

    if (empty($email)) {
        echo "Email harus di isi";
        exit;
    }

    $sql = "INSERT INTO kontak (nama, email, pesan) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql); 
    if ($stmt) {
        $stmt->bind_param("sss", $nama, $email, $pesan);

        if ($stmt->execute()) {
            header("Location: halaman.php");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}
$conn->close();
?>
