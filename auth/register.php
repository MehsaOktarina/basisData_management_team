<?php
include "../config/koneksi.php";

$pesan = "";

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == "" || $email == "" || $password == "") {
        $pesan = "Semua kolom harus diisi!";
    } elseif ($password != $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
    } else {
        $query = mysqli_prepare($koneksi, "
            SELECT id_user FROM users
            WHERE email = ?
        ");

        mysqli_stmt_bind_param($query, "s", $email);
        mysqli_stmt_execute($query);

        $result = mysqli_stmt_get_result($query);

        if (mysqli_num_rows($result) > 0) {
            $pesan = "email sudah digunakan!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $query = mysqli_prepare($koneksi, "
                INSERT INTO users (nama, email, password, role)
                VALUES (?, ?, ?, 'anggota')
            ");

            mysqli_stmt_bind_param(
                $query,
                "sss",
                $nama,
                $email,
                $password_hash
            );

            if (mysqli_stmt_execute($query)) {
                header("Location: login.php");
                exit;
            } else {
                $pesan = "Pendaftaran gagal!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Anggota</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/css/register.css">
</head>
<body>
<div class="background"><div class="shape shape-one"></div><div class="shape shape-two"></div></div>
<main class="auth-container">
    <div class="welcome"><h1>Daftar akun anggota</h1><p>Buat akun baru untuk bergabung dengan kelas.</p></div>
    <div class="tabs">
        <a class="tab" href="login.php">Login</a>
        <a class="tab active" href="register.php">Register</a>
    </div>
    <?php if ($pesan !== "") { ?>
        <div class="notice" role="status" aria-live="polite"><?= htmlspecialchars($pesan) ?></div>
    <?php } ?>
    <form method="POST" class="auth-form">
        <div class="input-group">
            <label for="nama">Nama Lengkap</label>
            <input id="nama" type="text" name="nama" placeholder="Masukkan nama lengkap" autocomplete="name" required>
        </div>
        <div class="input-group">
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" placeholder="name@example.com" autocomplete="email" required>
        </div>
        <div class="input-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Buat password" autocomplete="new-password" required>
        </div>
        <div class="input-group">
            <label for="konfirmasi">Konfirmasi Password</label>
            <input id="konfirmasi" type="password" name="konfirmasi" placeholder="Ulangi password" autocomplete="new-password" required>
        </div>
        <button type="submit" name="register" class="submit-btn">Daftar</button>
        <p class="switch-text">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </form>
    <footer class="footer"><span>© 2026 glitchlesspplg.</span> <span>Class Management System</span></footer>
</main>
</body>
</html>