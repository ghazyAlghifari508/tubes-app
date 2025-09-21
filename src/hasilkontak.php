<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM kontak ORDER BY waktu DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo '<div class="bg-gradient-to-r from-cyan-700 to-sky-400 rounded-xl p-6">';
    echo '<div class="flex justify-between mb-2">';
    echo '<h3 class="text-lg font-semibold text-white">' . htmlspecialchars($row['nama']) . '</h3>';
    echo '<span class="text-sm text-white">' . htmlspecialchars($row['waktu']) . '</span>';
    echo '</div>';
    echo '<p class="text-white">' . htmlspecialchars($row['pesan']) . '</p>';
    echo '</div>';
}
?>
