<?php

session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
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
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <h1>MerchStore</h1>
        <p class="subtitle">Sistem Pemesanan Merchandise</p>

        <?php if ($error !== "") { ?>
            <div class="alert gagal"><?php echo htmlspecialchars($error); ?></div>
        <?php } elseif ($status === "logout") { ?>
            <div class="alert sukses">Anda berhasil logout dari sistem.</div>
        <?php } elseif ($status === "harus_login") { ?>
            <div class="alert gagal">Silakan login terlebih dahulu untuk mengakses halaman.</div>
        <?php } ?>

        <form action="proses_login.php" method="post" id="formLogin">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" autofocus><br><br>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100"><br><br>

            <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>
    <script src="assets/js/validasi.js"></script>
</body>
</html>
