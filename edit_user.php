//edit user
<?php
    include "config/koneksi.php";

    $id = (int) $_GET['id'];

    $pesan = "";
    $tipe_pesan = "";

    if (isset($_POST['ubah'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];

        $query = mysqli_prepare($koneksi, "UPDATE users SET nama = ?, email = ? WHERE id_user = ?");
        mysqli_stmt_bind_param($query, "ssi", $nama, $email, $id);

        if (mysqli_stmt_execute($query)) {
            $pesan = "Data pengguna berhasil diubah!";
            $tipe_pesan = "success";
        } else {
            $pesan = "Gagal mengubah data: " . mysqli_error($koneksi);
            $tipe_pesan = "error";
        }
    }

    $query = mysqli_prepare($koneksi, "SELECT nama, email FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Data pengguna tidak ditemukan.");
    }
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Pengguna</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="frontend/css/edit_user.css">
    </head>
    <body>

    <div class="auth-wrap">

        <aside class="auth-aside">
            <div>
                <span class="logo-icon"><i class="fa-solid fa-user-pen"></i></span>
                <h2 style="margin-top:22px">Perbarui data pengguna</h2>
                <p>Ubah nama atau e-mail akun ini. Perubahan langsung tersimpan setelah kamu menekan tombol simpan.</p>
            </div>
            <div class="auth-points">
                <div><i class="fa-solid fa-pen"></i> Hanya nama dan e-mail yang berubah</div>
                <div><i class="fa-solid fa-lock"></i> Password tidak terpengaruh</div>
                <div><i class="fa-solid fa-arrow-left"></i> Kembali kapan saja tanpa menyimpan</div>
            </div>
        </aside>

        <main class="auth-main">
            <h3>Form Edit Pengguna</h3>
            <p class="sub">Periksa data di bawah, lalu simpan perubahan.</p>

            <div class="user-chip">
                <span class="av"><?= htmlspecialchars(strtoupper(mb_substr($data['nama'], 0, 1))) ?></span>
                <span>
                    <strong><?= htmlspecialchars($data['nama']) ?></strong>
                    <small><?= htmlspecialchars($data['email']) ?></small>
                </span>
            </div>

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
                        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
                    </div>
                </div>

                <div class="field">
                    <label for="email">E-mail</label>
                    <div class="input-icon">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="text" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
                    </div>
                </div>

                <div class="btn-row">
                    <button type="submit" name="ubah" class="crud-btn primary-btn">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                    <a href="index.php" class="crud-btn btn-ghost">Kembali</a>
                </div>
            </form>
        </main>

    </div>

    </body>
</html>