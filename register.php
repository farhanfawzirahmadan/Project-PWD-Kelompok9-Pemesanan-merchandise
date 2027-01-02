<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$error = "";
$nama = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once "koneksi.php";

    $nama = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $ulangi = isset($_POST["ulangi"]) ? $_POST["ulangi"] : "";

    if ($nama === "" || $username === "" || $password === "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!preg_match('/^[A-Za-z0-9_]{4,50}$/', $username)) {
        $error = "Username 4-50 karakter: huruf, angka, atau garis bawah.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $ulangi) {
        $error = "Ulangi password tidak sama.";
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);

        if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
            $error = "Username sudah dipakai.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            $simpan = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'pembeli')");
            mysqli_stmt_bind_param($simpan, "sss", $username, $hash, $nama);

            if (mysqli_stmt_execute($simpan)) {
                header("Location: login.php?status=terdaftar");
                exit;
            }
            $error = "Pendaftaran gagal, coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pemesanan Merchandise</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <h1>Daftar Akun</h1>

        <?php if ($error !== "") { ?>
            <p class="alert gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <form action="register.php" method="post">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" required value="<?php echo htmlspecialchars($nama); ?>">
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" minlength="4" maxlength="50" required value="<?php echo htmlspecialchars($username); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" minlength="6" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="ulangi">Ulangi Password</label>
                <input type="password" id="ulangi" name="ulangi" minlength="6" maxlength="100" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
        </form>
        <p class="hint">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
