<?php

session_start();

if (isset($_SESSION["user_id"])) {
    if ($_SESSION["role"] !== "kasir") {
        header("Location: data_merchandise.php");
    } else {
        header("Location: transaksi_form.php");
    }
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pemesanan Merchandise</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <h1>Pemesanan Merchandise</h1>
        <p class="subtitle">Silakan login untuk melanjutkan</p>

        <?php if ($error !== "") { ?>
            <p class="alert gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } elseif ($status === "terdaftar") { ?>
            <p class="alert sukses">Akun berhasil dibuat, silakan login.</p>
        <?php } elseif ($status === "logout") { ?>
            <p class="alert sukses">Anda berhasil logout.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="alert gagal">Silakan login terlebih dahulu.</p>
        <?php } ?>

        <form action="proses_login.php" method="post" onsubmit="return validasiLogin();">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" maxlength="50" autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" maxlength="100">
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
        </form>
        <p class="hint">Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
    </div>
    <script src="assets/script.js?v=4"></script>
</body>
</html>