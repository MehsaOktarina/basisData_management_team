<?php

include "../includes/cek_anggota.php";
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Akses tidak diizinkan!");
}

$id_task = (int) $_POST['id_task'];
$id_user = $_SESSION['id_user'];
$keterangan = trim($_POST['keterangan']);

if (!isset($_FILES['file_hasil'])) {
    die("File belum dipilih!");
}

$file = $_FILES['file_hasil'];

if ($file['error'] != 0) {
    die("Terjadi kesalahan saat mengunggah file!");
}

if ($file['size'] > 10 * 1024 * 1024) {
    die("Ukuran file maksimal 10 MB!");
}

$ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

$ekstensi_diizinkan = [
    'pdf', 'doc', 'docx',
    'xls', 'xlsx',
    'ppt', 'pptx',
    'zip', 'rar',
    'png', 'jpg', 'jpeg',
    'php', 'py', 'js',
    'html', 'css', 'sql',
    'java', 'xml', 'txt'
];

if (!in_array($ekstensi, $ekstensi_diizinkan)) {
    die("Jenis file tidak diizinkan,silahkan ubah ke zip!");
}
$query = mysqli_prepare($koneksi, "
    SELECT id_task, status_review, status
    FROM tasks
    WHERE id_task = ? AND id_user = ?
");

mysqli_stmt_bind_param($query, "ii", $id_task, $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Tugas tidak ditemukan!");
}

if ($data['status_review'] == 'diterima') {
    die("<script>alert('Tugas sudah diterima oleh Ketua. Pengumpulan ulang tidak diizinkan!') </script>");

}

if ($data['status'] != 'selesai') {
    die("Selesaikan progres tugas terlebih dahulu sebelum mengumpulkan hasil!");
}

if (mysqli_num_rows($result) == 0) {
    die("Tugas tidak ditemukan!");
}


$folder = __DIR__ . "/../uploads/hasil_tugas/";

if (!is_dir($folder)) {
    mkdir($folder, 0775, true);
}

if (!is_writable($folder)) {
    die("Folder upload tidak dapat ditulisi!");
}

$nama_file = uniqid() . "." . $ekstensi;
$lokasi_file = $folder . $nama_file;

if (!move_uploaded_file($file['tmp_name'], $lokasi_file)) {
    die("Gagal menyimpan file!");
}

$query = mysqli_prepare($koneksi, "
    INSERT INTO task_submissions
    (id_task, id_user, file_hasil, keterangan)
    VALUES (?, ?, ?, ?)
");

mysqli_stmt_bind_param($query, "iiss", $id_task, $id_user, $nama_file, $keterangan);

if (mysqli_stmt_execute($query)) {
    $query_status = mysqli_prepare($koneksi, "
        UPDATE tasks
        SET status_review = 'menunggu'
        WHERE id_task = ? AND id_user = ?
    ");

    mysqli_stmt_bind_param($query_status, "ii", $id_task, $id_user);
    mysqli_stmt_execute($query_status);

    header("Location: ../anggota/detail_tugas.php?id=" . $id_task);
    exit;
} else {
    unlink($lokasi_file);
    die("Gagal menyimpan data pengumpulan!");
}
?>
