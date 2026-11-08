<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: UAS_landing_admin_login.php");
    exit;
}
include "config.php";

// Query gagal -> lempar exception, ditangkap try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$nama           = trim($_POST['nama']);
$email          = trim($_POST['email']);
$no_hp          = trim($_POST['no_hp']);
$gender         = $_POST['gender'];
$id_program     = (int) $_POST['id_program'];
$kota           = $_POST['kota'];
$tanggal_adopsi = $_POST['tanggal_adopsi'];
$alasan         = trim($_POST['alasan']);

// Dua-duanya masuk, atau dua-duanya batal
mysqli_begin_transaction($conn);

try {
    // 1. Simpan orangnya
    $stmt = mysqli_prepare($conn,
        "INSERT INTO adopter (nama, no_hp, email, gender)
         VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss",
        $nama, $no_hp, $email, $gender);
    mysqli_stmt_execute($stmt);
    $id_adopter = mysqli_insert_id($conn);

    // 2. Simpan adopsinya
    $stmt = mysqli_prepare($conn,
        "INSERT INTO adopsi
         (id_program, id_adopter, kota, alasan, tanggal_adopsi)
         VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iisss",
        $id_program, $id_adopter, $kota, $alasan,
        $tanggal_adopsi);
    mysqli_stmt_execute($stmt);

    mysqli_commit($conn);

} catch (mysqli_sql_exception $e) {
    mysqli_rollback($conn);
    die("Gagal menyimpan: "
      . htmlspecialchars($e->getMessage())
      . '<br><a href="UAS_admin_dashboard.php">Kembali</a>');
}

header("Location: UAS_admin_dashboard.php?added=1");
exit;
?>