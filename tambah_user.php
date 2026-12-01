//tambah user
<?php
include "config/koneksi.php";

$pesan = "";
$tipe_pesan = "";

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'anggota')");

    mysqli_stmt_bind_param($query, "sss", $nama, $username, $password);

    if (mysqli_stmt_execute($query)) {
        $pesan = "Data pengguna berhasil ditambahkan!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal menambahkan data: " . mysqli_error($koneksi);
        $tipe_pesan = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Pengguna</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
       <link rel="stylesheet" href="frontend/css/tambah_user.css">
    </head>
    <body>

    <div class="auth-wrap">

        <aside class="auth-aside">
            <div>
                <span class="logo-icon"><i class="fa-solid fa-user-plus"></i></span>
                <h2 style="margin-top:22px">Tambah anggota baru ke kelas</h2>
                <p>Buat akun dengan nama dan username. Anggota baru otomatis mendapat role anggota.</p>
            </div>
            <div class="auth-points">
                <div><i class="fa-solid fa-id-badge"></i> Username dipakai untuk masuk</div>
                <div><i class="fa-solid fa-lock"></i> Password disimpan terenkripsi</div>
                <div><i class="fa-solid fa-user-shield"></i> Role awal: anggota</div>
            </div>
        </aside>

        <main class="auth-main">
            <h3>Form Tambah Pengguna</h3>
            <p class="sub">Isi data di bawah, lalu simpan.</p>

            <?php if ($pesan !== "") { ?>
                <div class="alert <?= $tipe_pesan ?>">
                    <i class="fa-solid <?= $tipe_pesan === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
                    <span><?= htmlspecialchars($pesan) ?></span>
                </div>
            <?php } ?>

            <form method="POST">
                <div class="field">
                    <label for="nama">Nama</label>
                    <div class="input-icon">
                        <i class="fa-regular fa-user"></i>
                        <input type="text" id="nama" name="nama" placeholder="Nama lengkap" required>
                    </div>
                </div>

                <div class="field">
                    <label for="username">Username</label>
                    <div class="input-icon">
                        <i class="fa-solid fa-at"></i>
                        <input type="text" id="username" name="username" placeholder="Contoh: budi.santoso" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-icon">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                        <button type="button" class="show-pass" id="togglePass" aria-label="Tampilkan password"><i class="fa-regular fa-eye"></i></button>
                    </div>
                    <div class="strength" id="strength"><span></span><span></span><span></span><span></span></div>
                </div>

                <div class="btn-row">
                    <button type="submit" name="tambah" class="crud-btn primary-btn">
                        <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
                    </button>
                </div>
            </form>
        </main>

    </div>

    <script src="frontend/js/tambah_user.js"></script>
    </body>
</html>