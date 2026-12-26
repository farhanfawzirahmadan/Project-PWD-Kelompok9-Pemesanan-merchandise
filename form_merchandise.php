<?php
require_once "auth.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
if ($role !== "admin") {
    header("Location: data_merchandise.php?status=akses_ditolak");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Merchandise</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
   <header class="navbar">
    <div class="nav-brand">
        <img src="assets/logomerchandise.png" alt="Logo" class="nav-logo">
        <span>Merchandise Store</span>
    </div>
    <nav class="nav-links">
        <a href="data_merchandise.php" class="active">Data Merchandise</a>
        <a href="transaksi_form.php">Transaksi Baru</a>
        <a href="riwayat.php">Riwayat Transaksi</a>
    </nav>
    <div class="nav-user">
        <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?></strong></span>
        <form class="inline" action="logout.php" method="post">
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
   </header> 

   <main class="container">
    <h1>Tambah Merchandise</h1>

    <form action="proses_tambah_merchandise.php" method="post" onsubmit="return validasiMerchandise(); ">
        <div class="form-group">
            <label for="kode_item">Kode Merchandise</label>
            <input type="text" id="kode_item" name="kode_item">
        </div>
        <div class="form-group">
            <label for="nama_item">Nama Merchandise</label>
            <input type="text" id="nama_item" name="nama_item">
        </div>

        <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" min="1">
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0">
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="data_merchandise.php" class="btn btn-secondary">Kembali</a>
    </form>
   </main>

   <script src="assets/script.js"></script>
</body>
</html>