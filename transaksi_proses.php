<?php
require_once "auth.php";
require_once "koneksi.php";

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

$items_valid = array();
$total_transaksi = 0;

if (empty($errors)) {
    $sql_cek = "SELECT id, nama_item, harga, stok FROM merchandise WHERE id = ?";
    $stmt_cek = mysqli_prepare($koneksi, $sql_cek);

    if ($stmt_cek) {
        foreach ($akumulasi_jumlah as $m_id => $total_jml_item) {
            $id_param = (int) $m_id;
            mysqli_stmt_bind_param($stmt_cek, "i", $id_param);
            mysqli_stmt_execute($stmt_cek);
            $res = mysqli_stmt_get_result($stmt_cek);
            $produk = mysqli_fetch_assoc($res);

            if (!$produk) {
                $errors[] = "Merchandise dengan ID " . $id_param . " tidak ditemukan.";
                continue;
            }
            if ($total_jml_item > (int) $produk["stok"]) {
                $errors[] = "Total jumlah " . $produk["nama_item"] . " (" . $total_jml_item . ") melebihi stok (tersisa " . (int) $produk["stok"] . ").";
                continue;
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
    } else {
        $errors[] = "Gagal menyiapkan pengecekan barang: " . mysqli_error($koneksi);
    }

    if (empty($errors) && count($items_valid) > 0) {
        $user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

        $sql_tr = "INSERT INTO transaksi (user_id, total) VALUES (?, ?)";
        $stmt_tr = mysqli_prepare($koneksi, $sql_tr);
        $transaksi_id = 0;

        if ($stmt_tr) {
            mysqli_stmt_bind_param($stmt_tr, "ii", $user_id, $total_transaksi);
            if (mysqli_stmt_execute($stmt_tr)) {
                $transaksi_id = (int) mysqli_insert_id($koneksi);
            } else {
                $errors[] = "Gagal menyimpan transaksi: " . mysqli_stmt_error($stmt_tr);
            }
            mysqli_stmt_close($stmt_tr);
        } else {
            $errors[] = "Gagal menyiapkan query transaksi: " . mysqli_error($koneksi);
        }

        if (empty($errors) && $transaksi_id > 0) {
            $sql_det = "INSERT INTO detail_transaksi (transaksi_id, merchandise_id, jumlah, subtotal) VALUES (?, ?, ?, ?)";
            $stmt_det = mysqli_prepare($koneksi, $sql_det);

            $sql_stok = "UPDATE merchandise SET stok = stok - ? WHERE id = ? AND stok >= ?";
            $stmt_stok = mysqli_prepare($koneksi, $sql_stok);

            if ($stmt_det && $stmt_stok) {
                foreach ($items_valid as $it) {
                    $det_m_id = (int) $it["merchandise_id"];
                    $det_jml = (int) $it["jumlah"];
                    $det_sub = (int) $it["subtotal"];

                    mysqli_stmt_bind_param($stmt_det, "iiii", $transaksi_id, $det_m_id, $det_jml, $det_sub);
                    if (!mysqli_stmt_execute($stmt_det)) {
                        $errors[] = "Gagal menyimpan detail transaksi.";
                        break;
                    }

                    mysqli_stmt_bind_param($stmt_stok, "iii", $det_jml, $det_m_id, $det_jml);
                    if (!mysqli_stmt_execute($stmt_stok) || mysqli_stmt_affected_rows($stmt_stok) === 0) {
                        $errors[] = "Stok merchandise tidak mencukupi saat proses simpan.";
                        break;
                    }
                }
            } else {
                $errors[] = "Gagal menyiapkan query detail atau stok.";
            }

            if ($stmt_det) {
                mysqli_stmt_close($stmt_det);
            }
            if ($stmt_stok) {
                mysqli_stmt_close($stmt_stok);
            }

            if (empty($errors)) {
                if (isset($_SESSION["keranjang"])) {
                    unset($_SESSION["keranjang"]);
                }
                mysqli_close($koneksi);
                header("Location: detail_transaksi.php?id=" . $transaksi_id . "&status=sukses");
                exit;
            }
        }
    }

    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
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