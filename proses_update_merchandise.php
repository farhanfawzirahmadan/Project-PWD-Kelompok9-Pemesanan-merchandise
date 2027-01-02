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

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";
$kode_item = isset($_POST["kode_item"]) ? trim($_POST["kode_item"]) : "";
$nama_item = isset($_POST["nama_item"]) ? trim($_POST["nama_item"]) : "";
$harga = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";
$stok = isset($_POST["stok"]) ? trim($_POST["stok"]) : "";
$deskripsi = isset($_POST["deskripsi"]) ? trim($_POST["deskripsi"]) : "";

$errors = array();

if ($id === "" || !is_numeric($id) || (int) $id <= 0) {
    $errors[] = "ID merchandise tidak valid.";
}

if ($kode_item === "") {
    $errors[] = "Kode merchandise wajib diisi.";
} elseif (strlen($kode_item) > 20) {
    $errors[] = "Kode merchandise maksimal 20 karakter.";
}

if ($nama_item === "") {
    $errors[] = "Nama merchandise wajib diisi.";
} elseif (strlen($nama_item) > 100) {
    $errors[] = "Nama merchandise maksimal 100 karakter.";
}

if ($harga === "" || !is_numeric($harga) || (int) $harga <= 0) {
    $errors[] = "Harga wajib berupa angka lebih dari 0.";
}

if ($stok === "" || !is_numeric($stok) || (int) $stok < 0) {
    $errors[] = "Stok wajib berupa angka 0 atau lebih.";
}

if ($deskripsi === "") {
    $errors[] = "Deskripsi wajib diisi.";
}

$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    $id_angka = (int) $id;
    $harga_angka = (int) $harga;
    $stok_angka = (int) $stok;

    $sql = "UPDATE merchandise SET kode_item = ?, nama_item = ?, harga = ?, stok = ?, deskripsi = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssiisi", $kode_item, $nama_item, $harga_angka, $stok_angka, $deskripsi, $id_angka);
        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: data_merchandise.php?status=sukses_ubah");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gagal Update Merchandise</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container">
        <?php if (!empty($errors)) { ?>
            <h1>Data Tidak Valid</h1>
            <p class="alert gagal">Data belum dapat diperbarui. Perbaiki kesalahan berikut:</p>
            <ul>
                <?php foreach ($errors as $pesan) { ?>
                    <li><?php echo htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>
        <?php } else { ?>
            <h1>Data Gagal Diperbarui</h1>
            <p class="alert gagal">Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>
        <?php } ?>
        <p><a href="javascript:history.back()" class="btn btn-secondary">Kembali dan perbaiki</a></p>
    </main>
</body>
</html>