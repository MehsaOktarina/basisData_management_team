
<?php
include "../includes/cek_login.php";
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Akses tidak diizinkan!");
}

$id_user = $_SESSION['id_user'];
$nama = trim($_POST['nama']);
$email = trim($_POST['email']);

if ($nama == '' || $email == '') {
    die("Nama dan email wajib diisi!");
}

$query = mysqli_prepare($koneksi, "
    SELECT id_user
    FROM users
    WHERE email = ? AND id_user != ?
");

mysqli_stmt_bind_param($query, "si", $email, $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);

if (mysqli_num_rows($result) > 0) {
    die("email sudah digunakan!");
}

$query = mysqli_prepare($koneksi, "
    SELECT foto FROM users WHERE id_user = ?
");

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data_lama = mysqli_fetch_assoc($result);

if (!$data_lama) {
    die("Pengguna tidak ditemukan!");
}

$foto_lama = $data_lama['foto'];
$foto_baru = $foto_lama;
$lokasi_baru = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] != 4) {

    $file = $_FILES['foto'];

    if ($file['error'] != 0) {
        die("Terjadi kesalahan saat mengunggah foto!");
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB!");
    }

    $info = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($info, $file['tmp_name']);
    finfo_close($info);

    $format = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($format[$mime])) {
        die("Format foto tidak diizinkan!");
    }

    $folder = __DIR__ . "/../uploads/foto_profil/";

    if (!is_dir($folder)) {
        mkdir($folder, 0775, true);
    }

    $foto_baru = bin2hex(random_bytes(16)) . "." . $format[$mime];
    $lokasi_baru = $folder . $foto_baru;

    if (!move_uploaded_file($file['tmp_name'], $lokasi_baru)) {
        die("Gagal menyimpan foto!");
    }
}

if ($lokasi_baru != null) {

    $query = mysqli_prepare($koneksi, "
        UPDATE users
        SET nama = ?, email = ?, foto = ?
        WHERE id_user = ?
    ");

    mysqli_stmt_bind_param($query, "sssi", $nama, $email, $foto_baru, $id_user);

} else {

    $query = mysqli_prepare($koneksi, "
        UPDATE users
        SET nama = ?, email = ?
        WHERE id_user = ?
    ");

    mysqli_stmt_bind_param($query, "ssi", $nama, $email, $id_user);
}

if (mysqli_stmt_execute($query)) {

    if ($lokasi_baru != null && !empty($foto_lama)) {
        $file_lama = __DIR__ . "/../uploads/foto_profil/" . basename($foto_lama);

        if (is_file($file_lama)) {
            unlink($file_lama);
        }
    }

    header("Location: ../profil.php");
    exit;

} else {

    if ($lokasi_baru != null && is_file($lokasi_baru)) {
        unlink($lokasi_baru);
    }

    die("Gagal memperbarui profil!");
}
?>
