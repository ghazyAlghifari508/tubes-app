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

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pelapor') {
    header("Location: Login.html");
    exit;
}

$kode_pelapor = $_SESSION['kode_pelapor'];

$query = "SELECT * FROM laporan WHERE Kode_Pelapor = ? ORDER BY waktu DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $kode_pelapor);
$stmt->execute();
$result = $stmt->get_result();

require_once('./components/inc_header.php');    
?>

<h1 class="text-3xl font-bold m-6 pt-10">Riwayat Laporan Anda</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 px-4">

    <?php while ($row = $result->fetch_assoc()) { ?>
        <?php $kode_laporan = $row['Kode_Laporan']; ?> 
        <div class="bg-white/10 border border-white/30 p-4 rounded-lg shadow">
            <h2 class="text-xl font-semibold"><?= htmlspecialchars($row['Judul']) ?></h2>
            <p class="text-sm"><?= htmlspecialchars($row['Tanggal']) ?> | <?= htmlspecialchars($row['Alamat']) ?></p>
            <p class="mt-2"><?= htmlspecialchars($row['Deskripsi']) ?></p>
            <p class="mt-2"><span class="font-semibold">Status:</span> <?= htmlspecialchars($row['status_tindakan']) ?></p>

            <?php
              $buktiQuery = $conn->prepare("SELECT * FROM bukti WHERE Kode_Laporan = ?");
              $buktiQuery->bind_param("i", $kode_laporan);
              $buktiQuery->execute();
              $buktiResult = $buktiQuery->get_result();

              $hasBukti = $buktiResult->num_rows > 0;
            ?>
            <div class="flex flex-wrap items-center justify-center gap-2 mt-4 mb-2">
                <?php if ($hasBukti) { ?>
                    <button onclick="toggleBukti('bukti_<?= $kode_laporan ?>')" class="px-3 py-1 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition">
                        Lihat Bukti
                    </button>
                <?php } ?>

                <?php 
                  if ($row['status_tindakan'] == 'Proses' || $row['status_tindakan'] == 'Ditolak' || $row['status_tindakan'] == 'Pending') {
                ?>
                
                <button onclick="openEditForm(<?= $kode_laporan ?>, '<?= htmlspecialchars($row['Judul'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['Deskripsi'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['Alamat'], ENT_QUOTES) ?>', '<?= $row['Tanggal'] ?>')" 
                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                    Edit
                </button>

                <form action="delete_laporan.php" method="post" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                    <input type="hidden" name="kode_laporan" value="<?= $kode_laporan ?>">
                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">
                        Hapus
                    </button>
                </form>
                <?php
                  }
                  ?>
            </div>

            <?php if ($hasBukti) {
                echo "<div id='bukti_$kode_laporan' style='display:none;' class='mb-3 flex flex-wrap gap-3'>";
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
            } ?>
          </div>
    <?php } ?>
</div>

<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm">
  <div class="bg-white/10 border border-white/30 text-white p-8 rounded-2xl shadow-2xl shadow-black/20 w-full max-w-xl backdrop-blur-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Edit Laporan</h2>
    <form action="submit.php" method="post" enctype="multipart/form-data" class="space-y-5">
      <input type="hidden" name="kode_laporan" id="editKodeLaporan" />

      <div>
        <label for="editJudul" class="block text-sm font-medium mb-2">Judul</label>
        <input type="text" name="judul" id="editJudul" class="w-full px-3 py-2 border border-gray-300 text-gray-800 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500" />
      </div>

      <div>
        <label for="editDeskripsi" class="block text-sm font-medium mb-2">Deskripsi</label>
        <textarea name="laporan" id="editDeskripsi" rows="4" class="w-full px-3 py-2 border border-gray-300 text-gray-800 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"></textarea>
      </div>

      <div>
        <label for="editAlamat" class="block text-sm font-medium mb-2">Alamat</label>
        <input type="text" name="alamat" id="editAlamat" class="w-full px-3 py-2 border border-gray-300 text-gray-800 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500" />
      </div>

      <div>
        <label for="editTanggal" class="block text-sm font-medium mb-2">Tanggal</label>
        <input type="date" name="tanggal" id="editTanggal" class="w-full px-3 py-2 border border-gray-300 text-gray-800 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500" />
      </div>

      <div>
        <label for="editFile" class="block text-sm font-medium mb-2">Upload Bukti (Gambar/Video)</label>
        <input type="file" name="bukti[]" id="editFile" multiple accept="image/*,video/*" class="w-full text-white file:bg-white/20 file:text-white file:border-0 file:px-4 file:py-2 file:rounded-lg file:mr-4" />
      </div>

      <div class="flex justify-end gap-3 pt-4">
        <button type="button" onclick="closeEditForm()" class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg transition-all">
          Batal
        </button>
        <button type="submit" class="px-6 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg transition-all">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openEditForm(id, judul, deskripsi, alamat, tanggal) {
    document.getElementById("editKodeLaporan").value = id;
    document.getElementById("editJudul").value = judul;
    document.getElementById("editDeskripsi").value = deskripsi;
    document.getElementById("editAlamat").value = alamat;
    document.getElementById("editTanggal").value = tanggal;
    document.getElementById("editModal").classList.remove("hidden");
    document.getElementById("editModal").classList.add("flex");
}

function closeEditForm() {
    document.getElementById("editModal").classList.add("hidden");
    document.getElementById("editModal").classList.remove("flex");
}

function toggleBukti(id) {
    const el = document.getElementById(id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
</script>
</body>
</html>
