<?php
include "config.php";

$nama = $_POST['nama'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$gender = $_POST['gender'];
$kota = $_POST['kota'];
$alasan = $_POST['alasan'];
$id_program = (int) $_POST['program'];
$tanggal_adopsi = $_POST['tanggal_adopsi'];

$stmt =mysqli_prepare($conn, "INSERT INTO adopter (nama, no_hp, email, gender) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $no_hp, $email, $gender);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan data adopter: " . mysqli_stmt_error($stmt));
}
$id_adopter = mysqli_insert_id($conn);

$stmt = mysqli_prepare($conn, "INSERT INTO adopsi (id_program, id_adopter, kota, alasan, tanggal_adopsi) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iisss", $id_program, $id_adopter, $kota, $alasan, $tanggal_adopsi);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan data adopsi: " . mysqli_stmt_error($stmt));
}

header("Location: UAS_Form.php?program=$id_program&success=$id_adopter");
exit;
?>
