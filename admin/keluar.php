<?php 
session_start(); 
session_destroy(); // Hapus semua session admin
header('Location: index.php'); // Kembali ke login admin
exit;
?>