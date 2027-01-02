<?php
require_once "auth.php";
require_once "koneksi.php";

$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "";
$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($role === "pembeli") {
    $sql = "SELECT t.id, t.tanggal, t.total, u.nama_lengkap, u.role FROM transaksi t
    JOIN users u ON t.user_id = u.id WHERE t.user_id = ?
    ORDER BY t.id DESC";

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT t.id, t.tanggal, t.total, u.nama_lengkap, u.role FROM transaksi t
    JOIN users u ON t.user_id = u.id ORDER BY t.id DESC";

    $hasil = mysqli_query($koneksi, $sql);
}

$jumlah = $hasil ? mysqli_num_rows($hasil) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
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
    <h1>Riwayat Transaksi</h1>
    <p><a href="transaksi_form.php" class="btn btn-primary">+ Buat Transaksi Baru</a></p>

    <?php if ($jumlah === 0) { ?>
    <p>Belum ada riwayat transaksi.</p>
    <?php } else { ?>
            
    <div class="table-wrap">
    <table>
        <thead>
            <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>User / Petugas</th>
            <th>Role</th>
            <th>Total</th>
            <th>Aksi</th>
            </tr>
        </thead>
                    
        <tbody>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
            <td><?php echo $no++; ?></td>
            <td>#<?php echo (int) $baris["id"]; ?></td>
            <td><?php echo htmlspecialchars($baris["tanggal"]); ?></td>
            <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
            <td><?php echo htmlspecialchars($baris["role"]); ?></td>
            <td>Rp <?php echo number_format((int) $baris["total"], 0, ",", "."); ?></td>
            <td>
                <a href="detail_transaksi.php?id=<?php echo (int) $baris["id"]; ?>" class="btn btn-secondary btn-sm">Detail</a>
            </td>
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