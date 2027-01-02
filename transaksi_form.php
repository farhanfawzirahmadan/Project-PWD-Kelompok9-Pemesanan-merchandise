<?php
require_once "auth.php";
require_once "koneksi.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";

$id_terpilih = 0;
if (isset($_GET["id"]) && is_numeric($_GET["id"]) && (int) $_GET["id"] > 0) {
    $id_terpilih = (int) $_GET["id"];
}

$keranjang = (isset($_SESSION["keranjang"]) && is_array($_SESSION["keranjang"])) ? $_SESSION["keranjang"] : array();

$items = array();
$item_by_id = array();
$sql = "SELECT id, kode_item, nama_item, harga, stok FROM merchandise WHERE stok > 0 ORDER BY nama_item ASC";
$hasil = mysqli_query($koneksi, $sql);
if ($hasil) {
    while ($row = mysqli_fetch_assoc($hasil)) {
        $items[] = $row;
        $item_by_id[(int) $row["id"]] = $row;
    }
    mysqli_free_result($hasil);
}
mysqli_close($koneksi);

$baris_awal = array();
if (!empty($keranjang)) {
    foreach ($keranjang as $kid => $kjml) {
        $kid_int = (int) $kid;
        $kjml_int = (int) $kjml;
        if (isset($item_by_id[$kid_int]) && $kjml_int > 0) {
            $stok_max = (int) $item_by_id[$kid_int]["stok"];
            $baris_awal[] = array(
            "merchandise_id" => $kid_int,
            "jumlah" => min($stok_max, $kjml_int)
            );
        }
    }
}

if (empty($baris_awal)) {
    $baris_awal[] = array(
        "merchandise_id" => $id_terpilih,
        "jumlah" => ($id_terpilih > 0 ? 1 : 0)
    );
}

$nama_user = isset($_SESSION["nama_lengkap"]) ? $_SESSION["nama_lengkap"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
    <div class="nav-brand">
        <img src="assets/logomerchandise.png" alt="Logo Merchandise Store" class="nav-logo">
        <span>Merchandise Store</span>
    </div>

    <nav class="nav-links">
        <a href="data_merchandise.php">Data Merchandise</a>
        <a href="transaksi_form.php" class="active">Transaksi Baru</a>
        <a href="riwayat.php">Riwayat Transaksi</a>
    </nav>

    <div class="nav-user">
        <span>Halo, <strong><?php echo htmlspecialchars($nama_user); ?></strong></span>
        <form class="inline" action="logout.php" method="post" onsubmit="return confirm('Yakin ingin logout?');">
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
    </header>

<main class="container">
    <h1>Transaksi Baru</h1>

    <?php if (empty($items)) { ?>
    <p class="alert gagal">Belum ada merchandise dengan stok tersedia untuk ditransaksikan.</p>
    <p><a href="data_merchandise.php" class="btn btn-secondary">Kembali ke Data Merchandise</a></p>
    <?php } else { ?>
    
    <form action="transaksi_proses.php" method="post" id="form-transaksi">
        <div class="table-wrap">
            <table id="tabel-item-transaksi">
            <thead>
            <tr>
            <th>Merchandise</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
            </tr>
            </thead>

            <tbody id="daftar-item">
            <?php foreach ($baris_awal as $b) { ?>
            <?php $selected_id = (int) $b["merchandise_id"]; ?>
            <?php $jml_awal = (int) $b["jumlah"]; ?>

            <tr class="baris-item">
            <td>
                <select name="merchandise_id[]" class="select-item">
                <option value="" data-harga="0" data-stok="0">-- Pilih Merchandise --</option>
                <?php foreach ($items as $it) { ?>
                <?php $terpilih = ((int) $it["id"] === $selected_id) ? " selected" : ""; ?>

                <option
                    value="<?php echo (int) $it["id"]; ?>"
                    data-harga="<?php echo (int) $it["harga"]; ?>"
                    data-stok="<?php echo (int) $it["stok"]; ?>"<?php echo $terpilih; ?>>
                <?php echo htmlspecialchars($it["kode_item"] . " - " . $it["nama_item"]); ?>
                </option>
            <?php } ?>
            </select>
            </td>

            <td class="harga-satuan">Rp 0</td>
            <td class="stok-tersedia">0</td>
            <td>
            <input type="number" name="jumlah[]" class="input-jumlah" min="0" value="<?php echo $jml_awal; ?>">
            </td>
            <td class="subtotal-item">Rp 0</td>

            <td>
            <button type="button" class="btn btn-danger btn-sm btn-hapus-baris">Hapus</button>
            </td>

            </tr>
            <?php } ?>
            </tbody>
            </table>
        </div>

        <p>
        <?php if ($role === "admin" || $role === "kasir") { ?>
        <button type="button" id="btn-tambah-baris" class="btn btn-secondary btn-sm">+ Tambah Baris Item</button>
        <?php } else { ?>
            <a href="data_merchandise.php" class="btn btn-secondary btn-sm">+ Pilih dari Tabel Data</a>
        <?php } ?>
        
        </p>

        <p>
        <strong>Total Bayar: <span id="total-bayar">Rp 0</span></strong>
         </p>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                <a href="data_merchandise.php" class="btn btn-secondary">Batal</a>
            </div>
    </form>
    
    <?php } ?>
</main>

    <script src="assets/script.js"></script>

</body>
</html>