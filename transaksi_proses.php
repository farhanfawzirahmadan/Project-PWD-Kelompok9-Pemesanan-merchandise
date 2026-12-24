<?php
// transaksi_proses.php - Menyimpan header transaksi dan rincian multi-item ke MySQL (ACID)
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: transaksi_form.php");
    exit;
}

$merchandise_ids = isset($_POST["merchandise_id"]) ? $_POST["merchandise_id"] : array();
$jumlahs = isset($_POST["jumlah"]) ? $_POST["jumlah"] : array();

$akumulasi_jumlah = array();
$errors = array();

if (!is_array($merchandise_ids) || !is_array($jumlahs) || count($merchandise_ids) === 0) {
    $errors[] = "Minimal satu item merchandise harus dipilih.";
} else {
    for ($i = 0; $i < count($merchandise_ids); $i++) {
        $id_str = isset($merchandise_ids[$i]) ? trim((string) $merchandise_ids[$i]) : "";
        $jml_str = isset($jumlahs[$i]) ? trim((string) $jumlahs[$i]) : "";

        if ($id_str === "" || !is_numeric($id_str) || (int) $id_str <= 0) {
            $errors[] = "Baris " . ($i + 1) . ": Merchandise wajib dipilih.";
            continue;
        }
        if ($jml_str === "" || !is_numeric($jml_str) || (int) $jml_str <= 0) {
            $errors[] = "Baris " . ($i + 1) . ": Jumlah harus berupa angka lebih dari 0.";
            continue;
        }

        $m_id = (int) $id_str;
        $jml = (int) $jml_str;

        if (!isset($akumulasi_jumlah[$m_id])) {
            $akumulasi_jumlah[$m_id] = 0;
        }
        $akumulasi_jumlah[$m_id] += $jml;
    }
}

$user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;
if ($user_id <= 0) {
    $errors[] = "Sesi pengguna tidak valid. Silakan login ulang.";
}

if (empty($errors)) {
    require_once "koneksi.php";

    mysqli_begin_transaction($koneksi);
    try {
        $sql_cek = "SELECT id, nama_item, harga, stok FROM merchandise WHERE id = ? FOR UPDATE";
        $stmt_cek = mysqli_prepare($koneksi, $sql_cek);
        if (!$stmt_cek) {
            throw new RuntimeException("Gagal menyiapkan pengecekan barang: " . mysqli_error($koneksi));
        }

        $items_valid = array();
        $total_transaksi = 0;

        foreach ($akumulasi_jumlah as $m_id => $total_jml_item) {
            $id_param = (int) $m_id;
            mysqli_stmt_bind_param($stmt_cek, "i", $id_param);
            if (!mysqli_stmt_execute($stmt_cek)) {
                throw new RuntimeException("Gagal mengecek stok barang: " . mysqli_stmt_error($stmt_cek));
            }
            $res = mysqli_stmt_get_result($stmt_cek);
            $produk = $res ? mysqli_fetch_assoc($res) : null;
            if ($res) {
                mysqli_free_result($res);
            }

            if (!$produk) {
                throw new RuntimeException("Merchandise dengan ID " . $id_param . " tidak ditemukan.");
            }
            if ($total_jml_item > (int) $produk["stok"]) {
                throw new RuntimeException(
                    "Total jumlah " . $produk["nama_item"] . " (" . $total_jml_item . ") melebihi stok (tersisa " . (int) $produk["stok"] . ")."
                );
            }

            $subtotal = (int) $produk["harga"] * $total_jml_item;
            $total_transaksi += $subtotal;
            $items_valid[] = array(
                "merchandise_id" => $id_param,
                "jumlah" => $total_jml_item,
                "subtotal" => $subtotal
            );
        }
        mysqli_stmt_close($stmt_cek);
        $stmt_cek = null;

        if (count($items_valid) === 0) {
            throw new RuntimeException("Tidak ada item valid untuk diproses.");
        }

        $sql_tr = "INSERT INTO transaksi (user_id, total) VALUES (?, ?)";
        $stmt_tr = mysqli_prepare($koneksi, $sql_tr);
        if (!$stmt_tr) {
            throw new RuntimeException("Gagal menyiapkan query transaksi: " . mysqli_error($koneksi));
        }
        mysqli_stmt_bind_param($stmt_tr, "ii", $user_id, $total_transaksi);
        if (!mysqli_stmt_execute($stmt_tr)) {
            mysqli_stmt_close($stmt_tr);
            throw new RuntimeException("Gagal menyimpan transaksi: " . mysqli_stmt_error($stmt_tr));
        }
        mysqli_stmt_close($stmt_tr);

        $transaksi_id = (int) mysqli_insert_id($koneksi);
        if ($transaksi_id <= 0) {
            throw new RuntimeException("ID transaksi baru tidak valid.");
        }

        $sql_det = "INSERT INTO detail_transaksi (transaksi_id, merchandise_id, jumlah, subtotal) VALUES (?, ?, ?, ?)";
        $stmt_det = mysqli_prepare($koneksi, $sql_det);

        $sql_stok = "UPDATE merchandise SET stok = stok - ? WHERE id = ? AND stok >= ?";
        $stmt_stok = mysqli_prepare($koneksi, $sql_stok);

        if (!$stmt_det || !$stmt_stok) {
            if ($stmt_det) mysqli_stmt_close($stmt_det);
            if ($stmt_stok) mysqli_stmt_close($stmt_stok);
            throw new RuntimeException("Gagal menyiapkan query detail/stok: " . mysqli_error($koneksi));
        }

        foreach ($items_valid as $it) {
            $m_id = (int) $it["merchandise_id"];
            $jml = (int) $it["jumlah"];
            $sub = (int) $it["subtotal"];

            mysqli_stmt_bind_param($stmt_det, "iiii", $transaksi_id, $m_id, $jml, $sub);
            if (!mysqli_stmt_execute($stmt_det)) {
                mysqli_stmt_close($stmt_det);
                mysqli_stmt_close($stmt_stok);
                throw new RuntimeException("Gagal menyimpan detail transaksi: " . mysqli_stmt_error($stmt_det));
            }

            mysqli_stmt_bind_param($stmt_stok, "iii", $jml, $m_id, $jml);
            if (!mysqli_stmt_execute($stmt_stok) || mysqli_stmt_affected_rows($stmt_stok) !== 1) {
                mysqli_stmt_close($stmt_det);
                mysqli_stmt_close($stmt_stok);
                throw new RuntimeException("Stok tidak mencukupi saat memperbarui barang ID " . $m_id . ".");
            }
        }

        mysqli_stmt_close($stmt_det);
        mysqli_stmt_close($stmt_stok);

        mysqli_commit($koneksi);
        mysqli_close($koneksi);

        header("Location: detail_transaksi.php?id=" . $transaksi_id . "&status=sukses");
        exit;
    } catch (Throwable $e) {
        if (!empty($stmt_cek)) {
            mysqli_stmt_close($stmt_cek);
        }
        mysqli_rollback($koneksi);
        $errors[] = $e->getMessage();
    }

    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Transaksi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container">
        <h1>Transaksi Gagal Disimpan</h1>
        <p class="alert gagal">Perbaiki kesalahan berikut:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
        <p><a href="javascript:history.back()" class="btn btn-secondary">Kembali ke Form Transaksi</a></p>
    </main>
</body>
</html>