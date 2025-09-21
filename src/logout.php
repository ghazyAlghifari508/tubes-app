<?php
session_start();
unset($_SESSION['role']);
unset($_SESSION['email']);
unset($_SESSION['kode_pelapor']);
unset($_SESSION['kode_petugas']);
session_destroy();
header ('Location: halaman.php');

