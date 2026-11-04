<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: UAS_landing_admin_login.php");
    exit;
}
include "config.php";

// 1. Ambil isi form
$id_adopsi      = (int) $_POST['id_adopsi'];
$id_adopter     = (int) $_POST['id_adopter'];
$nama           = $_POST['nama'];
$email          = $_POST['email'];
$no_hp          = $_POST['no_hp'];
$gender         = $_POST['gender'];
$id_program     = (int) $_POST['id_program'];
$kota           = $_POST['kota'];
$tanggal_adopsi = $_POST['tanggal_adopsi'];
$alasan         = $_POST['alasan'];

// 2. Update data orangnya (tabel adopter)
$stmt = mysqli_prepare($conn, "UPDATE adopter SET nama = ?, email = ?, no_hp = ?, gender = ? WHERE id_adopter = ?");
mysqli_stmt_bind_param($stmt, "ssssi", $nama, $email, $no_hp, $gender, $id_adopter);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal update adopter: " . mysqli_stmt_error($stmt));
}

// 3. Update data adopsinya (tabel adopsi)
$stmt = mysqli_prepare($conn, "UPDATE adopsi SET id_program = ?, kota = ?, tanggal_adopsi = ?, alasan = ? WHERE id_adopsi = ?");
mysqli_stmt_bind_param($stmt, "isssi", $id_program, $kota, $tanggal_adopsi, $alasan, $id_adopsi);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal update adopsi: " . mysqli_stmt_error($stmt));
}

header("Location: UAS_admin_dashboard.php?updated=1");
exit;
?>