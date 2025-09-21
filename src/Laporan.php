 <?php
    require_once('./components/inc_headerdb.php');
    ?>
        <div class="flex-1 ml-64 p-8">
            <div class="flex justify-between items-center mb-8"> 
                <h2 class="text-2xl font-bold">LAPORAN HARI INI</h2>
                <div class="flex items-center gap-2">
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name=Sigma+Team" alt="Team" class="w-8 h-8 rounded-full">
                        <span class="ml-2">Sigma Team</span>
                    </div>
                </div>
            </div>
            <?php
            require_once('get_laporan.php');
            $data = get_laporan();
            foreach ($data as $row) {
              
            
            ?>
            <div class="grid grid-cols-6 gap-3 mb-6 text-white">
              <div class="col-start-1 col-end-7 bg-gradient-to-r from-cyan-700 to-sky-400 rounded-lg p-5">
                <div class="mb-2">
                  <div class="flex justify-between">
                    <div class="font-semibold"><?= $row['Judul'] ?></div>
                    <div class="text-sm"><?= $row['Tanggal'] ?></div>
                  </div>
                  <div class="flex justify-between">
                    <div><?= $row['Deskripsi'] ?></div>
                  </div>
                </div>
                <p class="text-sm">
                  <?= $row['Alamat'] ?>
                </p>
                <div class="flex flex-row-reverse gap-4">
                  <?php $id_laporan = $row['Kode_Laporan'];
                  if ($row['status_tindakan'] == 'Proses') {
                  
                  
                  ?>
                    <button onclick="document.location.href='http://localhost/tubes2/src/selesai.php?Kode_Laporan=<?= $id_laporan ?>'" class="text-gray-100 bg-cyan-500 rounded-lg p-2 hover:bg-sky-700 ">
                      
                      <p>Selesai</p>
                  </button>
                    <?php
                  }elseif ($row['status_tindakan'] == 'Pending' || $row['status_tindakan'] == 'Ditolak') {
                  ?>
                  <button onclick="document.location.href='http://localhost/tubes2/src/terima.php?Kode_Laporan=<?= $id_laporan ?>'" class="text-gray-100 bg-cyan-500 rounded-lg p-2 hover:bg-sky-700">
                    
                    <p>Proses</p>
                  </button>
                    <?php
                  }
                  ?>
                  <?php if ($row['status_tindakan'] == 'Pending') {
                    ?>
                  
                  <button onclick="document.location.href='http://localhost/tubes2/src/tolak.php?Kode_Laporan=<?= $id_laporan ?>'" class="text-gray-100 bg-cyan-500 rounded-lg p-2 hover:bg-sky-700">
                    
                    <p>Tolak</p>
                    <?php
                  }
                  ?>
                </div>
                
              </div>
              
              </div>
              <?php
          }
?>
    </div>
</body>
</html>