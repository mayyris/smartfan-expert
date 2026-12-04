<?php
session_start();

// Menghapus semua data session admin
session_unset();
session_destroy();

// Kembali ke halaman beranda
header("Location: index.php");
exit;
?>