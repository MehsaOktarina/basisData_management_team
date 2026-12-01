<?php
session_start();
include "../config/koneksi.php";
$pesan = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_prepare($koneksi, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($query, "s", $email);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        $pesan = "Email tidak ditemukan!";
    } elseif (!password_verify($password, $data['password'])) {
        $pesan = "Password tidak cocok!";
    } else {
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];
        header("Location: ../dashboard.php");
        exit;
    }
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login TeamWork PPLG</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../frontend/css/login.css">
</head>
<body>
<div class="background"><div class="shape shape-one"></div><div class="shape shape-two"></div></div>
<main class="auth-container">
    <div class="welcome"><h1>Welcome back!</h1><p>Masukkan e-mail dan password untuk masuk ke akunmu.</p></div>
    <div class="tabs">
        <a class="tab active" href="login.php">Login</a>
        <a class="tab" href="register.php">Register</a>
    </div>
    <?php if ($pesan !== "") { ?>
        <div class="notice" role="status" aria-live="polite"><?= htmlspecialchars($pesan) ?></div>
    <?php } ?>
    <form method="POST" class="auth-form">
        <div class="input-group">
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" placeholder="name@example.com" autocomplete="email" required>
        </div>
        <div class="input-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
        </div>
        <button type="submit" name="login" class="submit-btn">Login</button>
        <p class="switch-text">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </form>
    <footer class="footer"><span>© 2026 glitchlesspplg.</span> <span>Class Management System</span></footer>
</main>
</body>
</html>