<?php
include "includes/cek_login.php";
include "config/koneksi.php";

$id_user = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT nama, email, role, foto
    FROM users
    WHERE id_user = ?
");

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pengguna tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="frontend/css/profil.css">
  
</head>
<body>

<header class="mini-topbar">
    <div class="brand"><span class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></span> Profil Saya</div>
    <a href="<?= ($data['role'] == 'ketua') ? 'ketua/dashboard.php' : 'anggota/dashboard.php' ?>" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
</header>

<main class="page-shell">

    <section class="id-card">
        <?php if (!empty($data['foto'])) { ?>
            <img class="id-avatar" src="uploads/foto_profil/<?= htmlspecialchars($data['foto']) ?>" alt="Foto profil">
        <?php } else { ?>
            <div class="id-avatar"><?= htmlspecialchars(strtoupper(mb_substr($data['nama'], 0, 1))) ?></div>
        <?php } ?>
        <div class="id-copy">
            <h2><?= htmlspecialchars($data['nama']) ?></h2>
            <p><?= htmlspecialchars($data['email']) ?></p>
            <?php if (empty($data['foto'])) { ?>
                <p style="margin-top:6px">Foto profil belum tersedia.</p>
            <?php } ?>
            <span class="role-badge"><i class="fa-solid fa-user-shield"></i> Role: <?= htmlspecialchars($data['role']) ?></span>
        </div>
    </section>

    <div class="form-grid-2">

        <section class="panel form-panel">
            <h3>Data profil</h3>
            <p class="sub">Perbarui nama, e-mail, dan foto yang tampil di akunmu.</p>

            <form action="proses/update_profil.php" method="POST" enctype="multipart/form-data">

                <div class="field">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
                </div>

                <div class="field">
                    <label for="email">E-mail</label>
                    <input type="text" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
                </div>

                <div class="field">
                    <label for="foto">Foto Profil</label>
                    <label class="photo-drop" id="photoDrop" for="foto">
                        <span class="thumb" id="photoThumb"><i class="fa-solid fa-camera"></i></span>
                        <span>
                            <strong id="photoName">Pilih foto</strong>
                            <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </span>
                        <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp">
                    </label>
                    <span class="hint" id="photoHint"></span>
                </div>

                <div class="btn-row">
                    <button type="submit" name="simpan" class="crud-btn primary-btn">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Profil
                    </button>
                </div>

            </form>
        </section>

        <section class="panel form-panel">
            <h3>Ubah password</h3>
            <p class="sub">Gunakan password yang belum pernah kamu pakai di tempat lain.</p>

            <form action="proses/update_password.php" method="POST" id="formPassword">

                <div class="field">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" id="password_lama" name="password_lama" required>
                </div>

                <div class="field">
                    <label for="password_baru">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru" required>
                    <div class="strength" id="strength"><span></span><span></span><span></span><span></span></div>
                    <span class="hint" id="strengthHint">Gunakan minimal 8 karakter dengan angka dan simbol.</span>
                </div>

                <div class="field">
                    <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
                    <span class="hint" id="matchHint"></span>
                </div>

                <div class="btn-row">
                    <button type="submit" name="ubah_password" class="crud-btn primary-btn">
                        <i class="fa-solid fa-key"></i> Ubah Password
                    </button>
                </div>

            </form>
        </section>

    </div>
</main>

<script src="frontend/js/profil.js"></script>

</body>
</html>