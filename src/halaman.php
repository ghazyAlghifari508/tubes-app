<?php 
session_start();
$conn = new mysqli("localhost", "root", "", "annpundung");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
require_once('./components/inc_header.php');

if(isset($_GET['message'])){
  echo " 
    <script> 
    Swal.fire({
    title: 'Anda tidak memiliki akses',
    text: 'Anda tidak memiliki akses untuk melakukan submit laporan.',
    icon: 'error',
    });
    </script>
    
    ";
}
$jumlah_kasus = 0;
$jumlah_selesai = 0;
$jumlah_kolaborator = 0;

$res1 = $conn->query("SELECT COUNT(*) AS total FROM laporan");
if ($row = $res1->fetch_assoc()) {
    $jumlah_kasus = $row['total'];
}


$res2 = $conn->query("SELECT COUNT(*) AS selesai FROM laporan WHERE Status_Tindakan = 'Selesai'");
if ($row = $res2->fetch_assoc()) {
    $jumlah_selesai = $row['selesai'];
}
?>
    <main class="max-w-7xl mx-auto px-4 py-12" >
      <div data-aos="zoom-out-down" data-aos-duration="1000">

        <h1 class="text-4xl md:text-5xl font-bold text-white text-center mb-4">
          Layanan Pelaporan Pungli di Bandung
        </h1>
        <p class="text-white/85 text-center mb-8">Sampaikan laporan Anda langsung</p>
      </div>

      <div class="max-w-2xl mx-auto">
        <div class="bg-white/10 border-white/50 text-white border-2 p-8 rounded-2xl shadow-2xl shadow-black/10 backdrop-blur-sm">
          <form action="submit.php" method="post" enctype="multipart/form-data">
            <div class="mb-6 ">
              <label
                for="judullapor"
                class="block text-sm font-medium text-white mb-2"
              >
                Judul Laporan :
              </label>
              <input
                type="text"
                id="judul"
                name="judul"
                class="w-full px-3 py-2 border-2  text-gray-600 border-gray-200 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"
              />
            </div>

            <div class="mb-6">
              <label
                for="isilaporan"
                class="block text-sm font-medium mb-2"
              >
                Isi Laporan :
              </label>
              <textarea
                id="laporan"
                name="laporan"
                rows="4"
                required
                class="w-full px-3 py-2 border-2  text-gray-600 border-gray-200 rounded-lg focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"
              ></textarea>
            </div>

            <div class="mb-6">
              <label
                for="tanggalkejadian"
                class="block text-sm font-medium mb-2"
              >
                Tanggal Kejadian :
              </label>
              <input
                type="date"
                id="tanggal"
                name="tanggal"
               class="w-full px-3 py-2 border-2  text-gray-600 border-gray-200 rounded-lg placeholder:text-white/60 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"

              />
            </div>

            <div class="mb-6">
              <label
                for="alamat"
                class="block text-sm font-medium  mb-2"
              >
                Alamat :
              </label>
              <input
                type="text"
                id="alamat"
                name="alamat"
               class="w-full px-3 py-2 border-2  text-gray-600 border-gray-200 rounded-lg placeholder:text-white/60 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"

              />
            </div>
            <div>
              <label class="block text-sm font-semibold">Pilih File (Foto/Video)</label>
              <input type="file" name="bukti" accept="image/*,video/*"
                class="w-full text-white file:bg-white/20 file:text-white file:border-0 file:px-4 file:py-2 file:rounded-lg pb-4" />
            </div>
            <button
              type="submit"
              name="submit"
              class="w-full bg-cyan-500 text-white py-3 px-4 rounded-lg font-medium hover:bg-cyan-600 transition-colors duration-300"
            >
              Submit
            </button>
          </form>
        </div>
      </div>
    </main>

    <section id="halaman-bawah">
      <div class="container mx-auto px-4 py-12" data-aos="fade-down "data-aos-duration="1000">
        <div class="max-w-5xl mx-auto">
          <div
            class="flex flex-col md:flex-row justify-between items-center mb-16"
          >
            <div class="flex flex-col items-center mb-8 md:mb-0">
              <div
                class="w-20 h-20 bg-cyan-300 rounded-full flex items-center justify-center mb-4"
              >
              
                <box-icon name='edit' color='#ffffff' size="md"></box-icon>
              </div>
              <h3 class="font-semibold text-lg mb-2 text-white">Tulis Laporan</h3>
              <p class="text-sm text-center text-white/85">
                Laporkan keluhan atau aspirasi anda dengan jelas dan lengkap
              </p>
            </div>

            <div class="flex flex-col items-center mb-8 md:mb-0">
              <div
                class="w-20 h-20 bg-cyan-300 rounded-full flex items-center justify-center mb-4"
              >
              <box-icon name='clipboard' size="md" color='#ffffff'></box-icon>
              </div>
              <h3 class="font-semibold text-lg mb-2 text-white">Proses Verifikasi</h3>
              <p class="text-sm text-center text-white/85">
                Dalam 3 hari, laporan Anda akan diverifikasi dan diteruskan
              </p>
            </div>

            <div class="flex flex-col items-center mb-8 md:mb-0">
              <div
                class="w-20 h-20 bg-cyan-300 rounded-full flex items-center justify-center mb-4"
              >
              <box-icon name='chevron-right' size="md" color='#ffffff'></box-icon>

              </div>
              <h3 class="font-semibold text-lg mb-2 text-white">Proses Tindak Lanjut</h3>
              <p class="text-sm text-center text-white/85">
                Dalam 5 hari, instansi akan menindaklanjuti laporan Anda
              </p>
            </div>
            <div class="flex flex-col items-center mb-8 md:mb-0">
              <div
                class="w-20 h-20 bg-cyan-300 rounded-full flex items-center justify-center mb-4"
              >
              <box-icon name='message-dots' size="md" color='#ffffff'></box-icon>

              </div>
              <h3 class="font-semibold text-lg mb-2 text-white">Beri Tanggapan</h3>
              <p class="text-sm text-center text-white/85">
                Anda dapat menanggapi kembali dalam waktu 10 hari
              </p>
            </div>
            <div class="flex flex-col items-center">
              <div
                class="w-20 h-20 bg-cyan-300 rounded-full flex items-center justify-center mb-4"
              >
              <box-icon name='check' size="md" color='#ffffff'></box-icon>

              </div>
              <h3 class="font-semibold text-lg mb-2 text-white">Selesai</h3>
              <p class="text-sm text-center text-white/85">
                Laporan Anda akan segera ditindaklanjuti
              </p>
            </div>
          </div>

          <div class="text-center mb-16">
            <button
              class="bg-cyan-300 text-white px-8 py-3 rounded-lg shadow-2xl shadow-black/117 hover:bg-cyan-500 transition-colors"
            >
              Pelajari Lebih Lanjut
            </button>
          </div>
        </div>
      </div>

      <div
        class="scroll w-full align-center h-32 pt-9"
        style="--time: 20s"
      >
        <div>
          <span>Total Kasus : <?= $jumlah_kasus ?></span>
          <span>Total Penanganan : <?= $jumlah_selesai ?></span>
          <span>Total Kolaborator : 100</span>
        </div>
        <div>
          <span>Total Kasus : <?= $jumlah_kasus ?></span>
          <span>Total Penanganan : <?= $jumlah_selesai ?></span>
          <span>Total Kolaborator : 100</span>
        </div>
      </div> 
    </section>

    <section id="contact" class="min-h-screen">
      <div class="container mx-auto px-4 py-12" data-aos="fade-up" data-aos-duration="1000">
        <div class="flex flex-col items-center my-16">
          <h1
            class="font-orbitron text-[32px] text-white font-poppins after:content-[''] after:block after:border-b-2 after:border-white after:w-1/2 after:mx-auto"
          >
            KONTAK
          </h1>
          
        </div>

        <div class="flex flex-col items-center justify-center gap-8 px-4 lg:flex-row">
          <div class="flex w-full border-white border-r-2 lg:border-r-2 hidden lg:flex">
            <img src="../images/annpundung.png" class="xl:w-[500px] "/>
          </div>
          <form class="flex flex-col w-full gap-4" method="POST" action="submit_contact.php">
            <div class="flex flex-col gap-4 w-full md:flex-row md:justify-between">
              <label for="name" class="text-white font-semibold">
                Name
                <input
                  type="text"
                  id="nama-k"
                  name="nama-k"
                  placeholder="Name..."
                  class="bg-transparent border-2 border-white p-2 w-full mt-2 rounded-[4px] text-[14px] placeholder:text-white placeholder:opacity-60"
                />
              </label>
              <label for="email" class="text-white font-semibold">
                Email
                <input
                  type="email"
                  id="email-k"
                  name="email-k"
                  placeholder="Email..."
                  class="bg-transparent border-2 border-white p-2 w-full mt-2 rounded-[4px] text-[14px] placeholder:text-white placeholder:opacity-60"
                />
              </label>
            </div>
            <label for="message" class="text-white font-semibold" >
              Message
              <textarea
                name="pesan-k"
                id="pesan-k"
                placeholder="Type your message here..."
                class="resize-none  bg-transparent rounded-[4px] text-[14px] border-2 border-white p-2 w-full mt-2 min-h-[200px] placeholder:text-white placeholder:opacity-60"
              ></textarea>
            </label>
            <button
              type="submit"
              name="submit-k"
              id="submit-k"
              href="#"
              class="w-full bg-cyan-500 text-white py-3 px-4 rounded-lg font-medium hover:bg-cyan-600 transition-colors duration-300"
            >
              <span
                class="relative z-10 transition-all ease-in-out duration-500 group-hover:text-black"
                >SEND MESSAGE</span
              >
            </button>
          </form>
        </div>
      </div>
    </section>
   
    <?php require_once('./components/inc_footer.php');
    ?>
