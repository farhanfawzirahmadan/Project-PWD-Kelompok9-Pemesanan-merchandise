<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";
$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($id === "" || !is_numeric($id) || (int) $id <= 0) {
    header("Location: riwayat.php");
    exit;
}

$transaksi_id = (int) $id;

$sql_header = "SELECT t.id, t.tanggal, t.total, t.user_id, u.nama_lengkap, u.role FROM transaksi t
JOIN users u ON t.user_id = u.id WHERE t.id = ?";

$stmt_h = mysqli_prepare($koneksi, $sql_header);
mysqli_stmt_bind_param($stmt_h, "i", $transaksi_id);
mysqli_stmt_execute($stmt_h);
$res_h = mysqli_stmt_get_result($stmt_h);
$transaksi = mysqli_fetch_assoc($res_h);
mysqli_stmt_close($stmt_h);

if (!$transaksi) {
    mysqli_close($koneksi);
    die("Transaksi tidak ditemukan. <a href='riwayat.php'>Kembali</a>");
}

if ($role === "pembeli" && (int) $transaksi["user_id"] !== $user_id) {
    mysqli_close($koneksi);
    die("Anda tidak memiliki akses ke transaksi ini. <a href='riwayat.php'>Kembali</a>");
}

$sql_detail = "SELECT m.kode_item, m.nama_item, m.harga, d.jumlah, d.subtotal FROM detail_transaksi d
JOIN merchandise m ON d.merchandise_id = m.id WHERE d.transaksi_id = ?";

$stmt_d = mysqli_prepare($koneksi, $sql_detail);
mysqli_stmt_bind_param($stmt_d, "i", $transaksi_id);
mysqli_stmt_execute($stmt_d);
$hasil_detail = mysqli_stmt_get_result($stmt_d);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #<?php echo (int) $transaksi["id"]; ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="navbar">
    <div class="nav-brand">Merchandise Store</div>
        <nav class="nav-links">
        <a href="data_merchandise.php">Data Merchandise</a>
        <a href="transaksi_form.php">Transaksi Baru</a>
        <a href="riwayat.php" class="active">Riwayat Transaksi</a>
        </nav>
    <div class="nav-user">
        <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?></strong> (<?php echo htmlspecialchars($role); ?>)</span>
        <form class="inline" action="logout.php" method="post">
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
    </header>

    <main class="container">
    <h1>Detail Transaksi #<?php echo (int) $transaksi["id"]; ?></h1>

        <?php if ($status === "sukses") { ?>
        <p class="alert sukses">Transaksi berhasil disimpan ke database!</p>
        <?php } ?>

        <div class="info-box">
        <p><strong>Tanggal:</strong> <?php echo htmlspecialchars($transaksi["tanggal"]); ?></p>
        <p><strong>Dicatat / Dipesan oleh:</strong> <?php echo htmlspecialchars($transaksi["nama_lengkap"]); ?> (<?php echo htmlspecialchars($transaksi["role"]); ?>)</p>
        <p><strong>Total:</strong> Rp <?php echo number_format((int) $transaksi["total"], 0, ",", "."); ?></p>
        </div>

        <div class="table-wrap">
        <table>
            <thead>
            <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Merchandise</th>
            <th>Harga Satuan</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            </tr>
            </thead>

            <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil_detail)) { ?>
            <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row["kode_item"]); ?></td>
            <td><?php echo htmlspecialchars($row["nama_item"]); ?></td>
            <td>Rp <?php echo number_format((int) $row["harga"], 0, ",", "."); ?></td>
            <td><?php echo (int) $row["jumlah"]; ?></td>
            <td>Rp <?php echo number_format((int) $row["subtotal"], 0, ",", "."); ?></td>
            </tr>

            <?php } ?>
            </tbody>
        </table>
        </div>

        <div class="form-actions">
            <a href="riwayat.php" class="btn btn-secondary">Kembali ke Riwayat</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
        </div>
    </main>
</body>
</html>
<?php
mysqli_stmt_close($stmt_d);
mysqli_close($koneksi);
?>