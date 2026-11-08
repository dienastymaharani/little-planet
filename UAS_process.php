<?php
include "config.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!empty($_POST['website'])) {
    die("Thank You.");
}

if (!isset($_SESSION['captcha']) || !isset($_POST['captcha']) || (int) $_POST['captcha'] !== (int) $_SESSION['captcha']) {
    unset($_SESSION['captcha']);
    die('Wrong Answer.' . ' <a href="javascript:history.back()">Back</a>');
}

unset($_SESSION['captcha']);

$nama           = trim($_POST['nama']);
$email          = trim($_POST['email']);
$no_hp          = trim($_POST['no_hp']);
$gender         = $_POST['gender'];
$kota           = $_POST['kota'];
$alasan         = trim($_POST['alasan']);
$id_program     = (int) $_POST['program'];
$tanggal_adopsi = $_POST['tanggal_adopsi'];

$errors = [];

if ($nama === "") {
    $errors[] = "Name is mandatory";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Wrong email format.";
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo $error . "<br>";
    }
    echo '<a href="javascript:history.back()">Back</a>';
    exit;
}

$hp = ltrim($no_hp, "+");
if (!ctype_digit($hp)
    || strlen($hp) < 10
    || strlen($hp) > 15) {
    $errors[] = "Nomor HP harus 10-15 angka.";
}

$daftar_gender = ["Female", "Male", "Prefer Not to Tell"];
if (!in_array($gender, $daftar_gender)) {
    $errors[] = "Pilihan gender tidak valid."; }


$daftar_kota = [
    "Jakarta", "Surabaya", "Yogyakarta", "Padang",
    "Palembang", "Samarinda", "Palangka Raya", "Makassar"
];
if (!in_array($kota, $daftar_kota)) {
    $errors[] = "Kota event tidak valid.";
}

if ($tanggal_adopsi === "") {
    $errors[] = "Tanggal event wajib diisi.";
}
if ($alasan === "") {
    $errors[] = "Alasan wajib diisi.";
}

$cek = mysqli_query($conn,
    "SELECT id_program FROM program
     WHERE id_program = $id_program");
if (mysqli_num_rows($cek) == 0) {
    $errors[] = "Program tidak ditemukan."; }

if (count($errors) > 0) {
    die(implode("<br>", $errors)
      . '<br><a href="javascript:history.back()">Kembali</a>');}

mysqli_begin_transaction($conn);

try {
$stmt = mysqli_prepare($conn, "INSERT INTO adopter (nama, no_hp, email, gender) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $no_hp, $email, $gender);
mysqli_stmt_execute($stmt);
    $id_adopter = mysqli_insert_id($conn);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan data adopter: " . mysqli_stmt_error($stmt));
}
$stmt = mysqli_prepare($conn,
    "INSERT INTO adopsi (id_program, id_adopter, kota, alasan, tanggal_adopsi)
    VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iisss",
    $id_program, $id_adopter, $kota, $alasan,
    $tanggal_adopsi);
mysqli_stmt_execute($stmt);

mysqli_commit($conn);

} catch (mysqli_sql_exception $e) {
    mysqli_rollback($conn);
    die("Maaf, data gagal disimpan: "
      . htmlspecialchars($e->getMessage())
      . '<br><a href="javascript:history.back()">Kembali</a>');
}

header("Location: UAS_Form.php"
     . "?program=$id_program&success=$id_adopter");
exit;
?>