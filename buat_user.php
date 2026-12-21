<?php

require_once "koneksi.php";

$akun_awal = array(
    array("username" => "admin", "password" => "admin123", "nama_lengkap" => "Administrator", "role" => "admin"),
    array("username" => "kasir", "password" => "kasir123", "nama_lengkap" => "Petugas Kasir", "role" => "kasir"),
    array("username" => "pembeli", "password" => "pembeli123", "nama_lengkap" => "Andi Pembeli", "role" => "pembeli")
);

echo "<h2>Inisialisasi Akun Awal</h2><ul>";

foreach ($akun_awal as $akun) {
    $username = $akun["username"];
    $password = $akun["password"];
    $nama_lengkap = $akun["nama_lengkap"];
    $role = $akun["role"];

    $sql_cek = "SELECT id FROM users WHERE username = ?";
    $stmt_cek = mysqli_prepare($koneksi, $sql_cek);
    mysqli_stmt_bind_param($stmt_cek, "s", $username);
    mysqli_stmt_execute($stmt_cek);
    $hasil_cek = mysqli_stmt_get_result($stmt_cek);
    $sudah_ada = mysqli_num_rows($hasil_cek) > 0;
    mysqli_stmt_close($stmt_cek);

    if ($sudah_ada) {
        echo "<li>Username <strong>" . htmlspecialchars($username) . "</strong> (" . htmlspecialchars($role) . ") sudah ada.</li>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql_ins = "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)";
        $stmt_ins = mysqli_prepare($koneksi, $sql_ins);
        mysqli_stmt_bind_param($stmt_ins, "ssss", $username, $hash, $nama_lengkap, $role);
        if (mysqli_stmt_execute($stmt_ins)) {
            echo "<li>Berhasil membuat akun <strong>" . htmlspecialchars($username) . "</strong> (" . htmlspecialchars($role) . ")</li>";
        } else {
            echo "<li>Gagal membuat akun " . htmlspecialchars($username) . ": " . htmlspecialchars(mysqli_stmt_error($stmt_ins)) . "</li>";
        }
        mysqli_stmt_close($stmt_ins);
    }
}

echo "</ul><p><strong>Penting:</strong> Segera hapus file <code>buat_user.php</code> setelah selesai!</p>";
echo '<p><a href="login.php">Lanjut ke Halaman Login</a></p>';

mysqli_close($koneksi);
