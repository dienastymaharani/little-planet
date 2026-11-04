<?php
// Buka session yang sedang berjalan supaya bisa dihapus.
session_start();

// Kosongkan semua isi session ($_SESSION['admin'] ikut hilang), lalu hancurkan session-nya.
session_unset();
session_destroy();

// Kembali ke halaman login.
header("Location: UAS_landing_admin_login.php");
exit;
