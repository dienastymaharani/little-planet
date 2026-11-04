<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: UAS_landing_admin_login.php");
    exit;
}
include "config.php";

$nama           = $_POST['nama'];
$email          = $_POST['email'];
$no_hp          = $_POST['no_hp'];
$gender         = $_POST['gender'];
$id_program     = (int) $_POST['id_program'];
$kota           = $_POST['kota'];
$tanggal_adopsi = $_POST['tanggal_adopsi'];
$alasan         = $_POST['alasan'];

// 1. Simpan orangnya
$stmt = mysqli_prepare($conn, "INSERT INTO adopter (nama, no_hp, email, gender) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $no_hp, $email, $gender);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan adopter: " . mysqli_stmt_error($stmt));
}
$id_adopter = mysqli_insert_id($conn);

// 2. Simpan adopsinya
$stmt = mysqli_prepare($conn, "INSERT INTO adopsi (id_program, id_adopter, kota, alasan, tanggal_adopsi) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iisss", $id_program, $id_adopter, $kota, $alasan, $tanggal_adopsi);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan adopsi: " . mysqli_stmt_error($stmt));
}

header("Location: UAS_admin_dashboard.php?added=1");
exit;
?>