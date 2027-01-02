<?php
require_once "auth.php";
require_once "koneksi.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
if ($role !== "admin") {
    header("Location: data_merchandise.php?status=akses_ditolak");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_merchandise.php");
    exit;
}

if (!isset($_POST["id"]) || !is_numeric($_POST["id"]) || (int) $_POST["id"] <= 0) {
    header("Location: data_merchandise.php?status=id_tidak_valid");
    exit;
}


$id = (int) $_POST["id"];
$sql = "DELETE FROM merchandise WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        header("Location: data_merchandise.php?status=terhapus");
        exit;
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

header("Location: data_merchandise.php?status=tidak_ditemukan");
exit;
?>