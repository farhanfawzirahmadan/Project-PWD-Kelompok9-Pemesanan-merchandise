*tambah_keranjang.php*

<?php
require_once "auth.php";
require_once "koneksi.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
if ($role !== "pembeli") {
    header("Location: transaksi_form.php");
    exit;
}

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if ($id <= 0) {
    header("Location: data_merchandise.php?status=id_tidak_valid");
    exit;
}

$sql = "SELECT stok FROM merchandise WHERE id = ?";
$stmt  = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data  = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if (!$data) {
    header("Location: data_merchandise.php?status=tidak_ditemukan");
    exit;
}

$stok_tersedia = (int) $data["stok"];
if ($stok_tersedia <= 0) {
    header("Location: data_merchandise.php");
    exit;
}

if (!isset($_SESSION["keranjang"]) || !is_array($_SESSION["keranjang"])) {
    $_SESSION["keranjang"] = array();
}

$jumlah_sekarang = isset($_SESSION["keranjang"][$id]) ? (int) $_SESSION["keranjang"][$id] : 0;
$_SESSION["keranjang"][$id] = min($stok_tersedia, $jumlah_sekarang + 1);

header("Location: transaksi_form.php");
exit;
?>