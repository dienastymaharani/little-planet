<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: UAS_landing_admin_login.php");
    exit;
}

include "config.php";

$id_adopsi = (int) $_POST['id_adopsi'];


$q = mysqli_query($conn, "SELECT id_adopter FROM adopsi WHERE id_adopsi = $id_adopsi");
$baris = mysqli_fetch_assoc($q);
$id_adopter = (int) $baris['id_adopter'];


$stmt = mysqli_prepare($conn, "DELETE FROM adopsi WHERE id_adopsi = ?");
mysqli_stmt_bind_param($stmt, "i", $id_adopsi);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menghapus adopsi: " . mysqli_error($conn));
}

$q = mysqli_query($conn, "SELECT COUNT(*) AS sisa FROM adopsi WHERE id_adopter = $id_adopter");
$sisa =mysqli_fetch_assoc($q) ['sisa'];

if ($sisa == 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM adopter WHERE id_adopter = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_adopter);
    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menghapus adopter: " . mysqli_error($conn));
    }
}

header("Location: UAS_admin_dashboard.php?deleted=1");
exit;
?>