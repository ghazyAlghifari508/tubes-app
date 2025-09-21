<?php 
session_start();

?>
 <?php
    require_once('./components/inc_headerdb.php');
    ?>

    <div class="flex-1 ml-0 lg:ml-64 p-4 lg:p-8 transition-all duration-300">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold">HISTORY PELAPORAN</h2>
        </div>

        <div class="mb-8 mx-7 flex justify-end">
            <div class="relative">
                <input type="text" placeholder="DD/MM/YY" class="w-full px-4 py-2 border border-cyan-500 rounded-lg focus:outline-none focus:border-cyan-700" id="dateSearch">
                <button class="absolute p-2 right-0 top-0">
                    <i class="ti ti-search"></i>
                </button>
            </div>
        </div>

        <div id="reportsList" class="grid grid-cols-1 gap-4">
            <?php include 'load_reports.php'; ?>
        </div>
    </div> 

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.flex-1');
            const menuButton = document.getElementById('menuButton');

            sidebar.classList.toggle('left-[-300px]');
            mainContent.classList.toggle('ml-0');
            mainContent.classList.toggle('ml-64');

            menuButton.classList.toggle('hidden');
        }
    </script>
</body>
</html>
