<?php
// transaksi_form.php - Input transaksi multi-item dengan subtotal & total otomatis
require_once "auth.php";
require_once "koneksi.php";

$sql = "SELECT id, kode_item, nama_item, harga, stok FROM merchandise WHERE stok > 0 ORDER BY nama_item ASC";
$hasil = mysqli_query($koneksi, $sql);
$daftar_item = array();
if ($hasil) {
    while ($row = mysqli_fetch_assoc($hasil)) {
        $daftar_item[] = $row;
    }
    mysqli_free_result($hasil);
}
mysqli_close($koneksi);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Pemesanan Merchandise</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-brand">Merchandise Store</div>
        <nav class="nav-links">
            <a href="data_merchandise.php">Data Merchandise</a>
            <a href="transaksi_form.php" class="active">Transaksi Baru</a>
            <a href="riwayat.php">Riwayat Transaksi</a>
        </nav>
        <div class="nav-user">
            <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong> (<?php echo htmlspecialchars($_SESSION["role"]); ?>)</span>
            <form class="inline" action="logout.php" method="post" onsubmit="return confirm('Yakin ingin logout?');">
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h1>Form Pemesanan Merchandise</h1>

        <?php if ($status === "sukses") { ?>
            <p class="alert sukses">Transaksi berhasil disimpan!</p>
        <?php } elseif ($status === "gagal") { ?>
            <p class="alert gagal">Transaksi gagal diproses. Pastikan item dipilih dan jumlah valid.</p>
        <?php } ?>

        <?php if (count($daftar_item) === 0) { ?>
            <p class="alert gagal">Belum ada merchandise dengan stok tersedia.</p>
        <?php } else { ?>
            <form action="transaksi_proses.php" method="post" id="formTransaksi" onsubmit="return validasiTransaksi();">
                <div class="table-wrap">
                    <table id="tabelItem">
                        <thead>
                            <tr>
                                <th>Merchandise</th>
                                <th>Harga Satuan</th>
                                <th>Stok</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="barisContainer">
                            <tr class="baris-item">
                                <td>
                                    <select name="merchandise_id[]" class="select-item" onchange="hitungTotal()">
                                        <option value="" data-harga="0" data-stok="0">-- Pilih Merchandise --</option>
                                        <?php foreach ($daftar_item as $it) { ?>
                                            <option value="<?php echo (int) $it["id"]; ?>" data-harga="<?php echo (int) $it["harga"]; ?>" data-stok="<?php echo (int) $it["stok"]; ?>">
                                                <?php echo htmlspecialchars($it["kode_item"] . " - " . $it["nama_item"]); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </td>
                                <td class="harga-teks">Rp 0</td>
                                <td class="stok-teks">0</td>
                                <td>
                                    <input type="number" name="jumlah[]" class="input-jumlah" min="1" value="1" oninput="hitungTotal()">
                                </td>
                                <td class="subtotal-teks">Rp 0</td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="transaksi-footer">
                    <button type="button" class="btn btn-secondary" onclick="tambahBaris()">+ Tambah Item</button>
                    <div class="total-box">
                        Total Bayar: <strong id="totalTeks">Rp 0</strong>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                </div>
            </form>
        <?php } ?>
    </main>
    <script src="assets/script.js"></script>
</body>
</html>
