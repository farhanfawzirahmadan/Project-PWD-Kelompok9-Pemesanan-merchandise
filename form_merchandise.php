<?php
require_once "auth.php";

if($_SESSION["role"] !== "admin") {
    header("Location: data_merchandise.php?status=akses_ditolak");
    exit;
}

require_once "koneksi.php";

$mode = "tambah";
$id = 0;
$kode_item = "";
$nama_item = "";
$harga = "";
$stok = "";
$deskripsi = "";

if (isset($_GET["id"]) && $_GET["id"] !== "") {
    if (!is_numeric($_GET["id"]) || (int) $_GET["id"] <= 0) {
        header("Location: data_merchandise.php?status=id_tidak_valid");
        exit;
    }

    $id = (int) $_GET["id"];
    $sql = "SELECT kode_item, nama_item, harga, stok, deskripsi FROM merchandise WHERE id=?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$data) {
        header("Location: data_merchandise.php?status=tidak_ditemukan");
        exit;
    }

    $mode = "edit";
    $kode_item = $data["kode_item"];
    $nama_item = $data["nama_item"];
    $harga = $data["harga"];
    $stok = $data["stok"];
    $deskripsi = $data["deskripsi"];
}
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $mode === "edit" ? "Edit Merchandise" : "Tambah Merchandise"; ?></title>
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
            <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></span>
            <form class="inline" action="logout.php" method="post">
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h1><?php echo $mode === "edit" ? "Edit Merchandise" : "Tambah Merchandise"; ?></h1>

        <form action="proses_merchandise.php" method="post" onsubmit="return validasiMerchandise();">
            <input type="hidden" name="mode" value="<?php echo $mode; ?>">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <div class="form-group">
                <label for="kode_item">Kode Merchandise</label>
                <input type="text" id="kode_item" name="kode_item" value="<?php echo htmlspecialchars($kode_item); ?>">
            </div>

            <div class="form-group">
                <label for="nama_item">Nama Merchandise</label>
                <input type="text" id="nama_item" name="nama_item" value="<?php echo htmlspecialchars($nama_item); ?>">
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga" min="1" value="<?php echo htmlspecialchars((string) $harga); ?>">
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" min="0" value="<?php echo htmlspecialchars((string) $stok); ?>">
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"><?php echo htmlspecialchars($deskripsi); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary"><?php echo $mode === "edit" ? "Update" : "Simpan"; ?></button>
            <a href="data_merchandise.php" class="btn btn-secondary">Kembali</a>
        </form>
    </main>

    <script src="assets/script.js"></script>
</body>
</html>