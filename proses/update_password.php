
<?php
include "../includes/cek_login.php";
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Akses tidak diizinkan!");
}

$id_user = $_SESSION['id_user'];

$password_lama = $_POST['password_lama'];
$password_baru = $_POST['password_baru'];
$konfirmasi = $_POST['konfirmasi_password'];

if ($password_baru == '' || $password_lama == '') {
    die("Password tidak boleh kosong!");
}

if ($password_baru != $konfirmasi) {
    die("Konfirmasi password tidak cocok!");
}

if (strlen($password_baru) < 8) {
    die("<script>alert('Password Baru Minimal 8 Karakter');</script>");


}

$query = mysqli_prepare($koneksi, "
    SELECT password
    FROM users
    WHERE id_user = ?
");

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Pengguna tidak ditemukan!");
}

if (!password_verify($password_lama, $data['password'])) {
    die("Password lama salah!");
}

$hash_password = password_hash($password_baru, PASSWORD_DEFAULT);

$query = mysqli_prepare($koneksi, "
    UPDATE users
    SET password = ?
    WHERE id_user = ?
");

mysqli_stmt_bind_param($query, "si", $hash_password, $id_user);

if (mysqli_stmt_execute($query)) {
    echo "Password berhasil diubah!";
    echo "<br><a href='../profil.php'>Kembali ke Profil</a>";
} else {
    die("Gagal mengubah password!");
}
?>
