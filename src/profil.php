<?php
session_start();
require_once('./components/inc_header.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pelapor') {
  header("Location: Login.html");
  exit;
}else

$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$kode_pelapor = $_SESSION['kode_pelapor'];

$stmt = $conn->prepare("SELECT * FROM pelapor WHERE Kode_Pelapor = ?");
$stmt->bind_param("i", $kode_pelapor);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (isset($_POST['logout'])) {
  session_unset();
  session_destroy();
  header("Location: Login.html");
  exit;
}
?>

<body class="min-h-screen bg-gradient-to-b from-cyan-700 to-sky-300 text-white font-sans">
  <div class="max-w-xl mx-auto mt-48 p-8 bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl border border-white/30">
    <h1 class="text-3xl font-bold mb-6 text-center">Profil Saya</h1>
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-semibold">Nama</label>
        <p class="text-lg"><?= htmlspecialchars($data['Nama']) ?></p>
      </div>
      <div>
        <label class="block text-sm font-semibold">Alamat</label>
        <p class="text-lg"><?= htmlspecialchars($data['Alamat']) ?></p>
      </div>
      <div>
        <label class="block text-sm font-semibold">Pekerjaan</label>
        <p class="text-lg"><?= htmlspecialchars($data['Pekerjaan']) ?></p>
      </div>
      <div class="text-center mt-6">
        <a href="halaman.php" class="px-6 py-2 bg-white text-cyan-500 rounded-lg hover:bg-cyan-100 transition">Kembali</a>
      </div>
        <div class="mt-6 flex justify-center space-x-4">
    <form method="POST">
        <button type="submit" name="logout" class="bg-red-500 text-white font-semibold px-6 py-2 rounded-lg hover:bg-red-600 transition">
        Logout
        </button>
    </form>
    </div>
    </div>
  </div>
</body>
</html>
