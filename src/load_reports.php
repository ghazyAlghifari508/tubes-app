<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "annpundung";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT l.*, p.Nama AS nama_pelapor FROM laporan l 
LEFT JOIN pelapor p ON l.Kode_Pelapor = p.Kode_Pelapor
ORDER BY l.waktu DESC";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $kode_laporan = $row['Kode_Laporan'];
    echo '<div class="bg-gradient-to-r from-cyan-700 to-sky-400 rounded-xl p-6">';
    echo '<div class="flex justify-between mb-2">';
    echo '<h3 class="text-lg font-semibold text-white">' . htmlspecialchars($row['Judul']) . '</h3>';
    echo '<span class="text-sm text-white">' . htmlspecialchars($row['waktu']) . '</span>';
    echo '</div>';
    echo '<p class="text-white"> ' . htmlspecialchars($row['Deskripsi']) . '</p>';
    echo '<p class="text-white">' . htmlspecialchars($row['Alamat']) . '</p>';
    echo '<span class="text-sm text-white">' . htmlspecialchars($row['Tanggal']) . '</span>';

    $buktiQuery = $conn->prepare("SELECT * FROM bukti WHERE Kode_Laporan = ?");
    $buktiQuery->bind_param("i", $kode_laporan);
    $buktiQuery->execute();
    $buktiResult = $buktiQuery->get_result();
    
    if ($buktiResult->num_rows > 0) {
        echo "
        <div class='flex items-center gap-2 mt-4 mb-2'>
            <button onclick=\"toggleBukti('bukti_$kode_laporan')\" class='px-3 py-1 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition'>
                Lihat Bukti
            </button>
        </div>";

        echo "<div id='bukti_$kode_laporan' style='display:none;' class='mb-3'>";

        while ($bukti = $buktiResult->fetch_assoc()) {
            $jenis = $bukti['Jenis'];
            $file = 'uploads/' . $bukti['Path_File'];

            if (file_exists($file)) {
                if ($jenis === 'Video') {
                    echo "<video controls class='w-64 rounded shadow mb-2'>
                            <source src='$file' type='video/mp4'>
                            Browser tidak mendukung video.
                        </video>";
                } else {
                    echo "<img src='$file' class='w-64 rounded shadow mb-2' alt='Bukti Gambar'>";
                }
            } else {
                echo "<p class='text-sm text-red-200 italic'>File bukti tidak ditemukan: $file</p>";
            }
        }

        echo "</div>";
    }
    echo '</div>';
}
    echo "
        <script>
        function toggleBukti(id) {
            const el = document.getElementById(id);
            el.style.display = el.style.display === 'none' ? 'block' : 'none';
        }
        </script>
        ";
?>

