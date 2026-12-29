<?php
require_once "auth.php";
require_once "koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";

$sql = "SELECT id, kode_item, nama_item, harga, stok, deskripsi FROM merchandise ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
$pesan_db = "";
$jumlah = 0;

if ($hasil) {
    $jumlah = mysqli_num_rows($hasil);
} else {
    $pesan_db = mysqli_error($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Merchandise</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-brand">
            <img src="assets/logomerchandise.png" alt="Logo Merchandise Store" class="nav-logo">
            <span>Merchandise Store</span>
        </div>
        <nav class="nav-links">
            <a href="data_merchandise.php" class="active">Data Merchandise</a>
            <a href="transaksi_form.php">Transaksi Baru</a>
            <a href="riwayat.php">Riwayat Transaksi</a>
        </nav>
        <div class="nav-user">
            <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?></strong></span>
            <form class="inline" action="logout.php" method="post" onsubmit="return confirm('Yakin ingin logout?');">
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h1>Data Master Merchandise</h1>

        <?php if ($status === "sukses_tambah") { ?>
            <p class="alert sukses">Data merchandise berhasil ditambahkan.</p>
        <?php } elseif ($status === "sukses_ubah") { ?>
            <p class="alert sukses">Data merchandise berhasil diperbarui.</p>
        <?php } elseif ($status === "terhapus") { ?>
            <p class="alert sukses">Data merchandise berhasil dihapus.</p>
        <?php } elseif ($status === "tidak_ditemukan") { ?>
            <p class="alert gagal">Data tidak ditemukan atau sudah dihapus.</p>
        <?php } elseif ($status === "id_tidak_valid") { ?>
            <p class="alert gagal">ID data tidak valid.</p>
        <?php } elseif ($status === "akses_ditolak") { ?>
            <p class="alert gagal">Hanya admin yang dapat mengubah data master merchandise.</p>
        <?php } ?>

        <?php if ($role === "admin") { ?>
            <p><a href="form_merchandise.php">+ Tambah Merchandise</a></p>
        <?php } ?>

        <?php if (!$hasil) { ?>
            <p class="alert gagal">Data gagal dibaca: <?php echo htmlspecialchars($pesan_db); ?></p>
        <?php } elseif ($jumlah === 0) { ?>
            <p>Belum ada data merchandise.</p>
        <?php } else { ?>
            <p>Jumlah item: <strong><?php echo $jumlah; ?></strong></p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Merchandise</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <?php if ($role === "admin" || $role === "kasir" || $role === "pembeli") { ?>
                                <th>Aksi</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($baris["kode_item"]); ?></td>
                                <td><?php echo htmlspecialchars($baris["nama_item"]); ?></td>
                                <td>Rp <?php echo (int) $baris["harga"]; ?></td>
                                <td><?php echo (int) $baris["stok"]; ?></td>
                                <td><?php echo htmlspecialchars($baris["deskripsi"]); ?></td>
                                <?php if ($role === "admin" || $role === "kasir") { ?>
                                    <td class="aksi">
                                        <a href="edit_merchandise.php?id=<?php echo (int) $baris["id"]; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        <form class="inline" action="hapus_merchandise.php" method="post" onsubmit="return confirm('Yakin ingin menghapus merchandise ini?');">
                                            <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                <?php } elseif ($role === "pembeli") { ?>
                                    <td class="aksi">
                                        <?php if ((int) $baris["stok"] > 0) { ?>
                                            <a href="tambah_keranjang.php?id=<?php echo (int) $baris["id"]; ?>" class="btn btn-primary btn-sm">Beli</a>
                                        <?php } else { ?>
                                            <span>Stok Habis</span>
                                        <?php } ?>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php mysqli_free_result($hasil); ?>
        <?php } ?>
    </main>
</body>
</html>
<?php mysqli_close($koneksi); ?>