<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_submission = (int) $_GET['id'];
$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT task_submissions.file_hasil
    FROM task_submissions
    INNER JOIN tasks
        ON task_submissions.id_task = tasks.id_task
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    WHERE task_submissions.id_submission = ?
    AND projects.id_ketua = ?
");

mysqli_stmt_bind_param($query, "ii", $id_submission, $id_ketua);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("File tidak ditemukan atau bukan milik proyek Anda!");
}

$folder = realpath(__DIR__ . "/../uploads/hasil_tugas/");
$lokasi_file = realpath($folder . DIRECTORY_SEPARATOR . $data['file_hasil']);

if (!$folder || !$lokasi_file || strpos($lokasi_file, $folder . DIRECTORY_SEPARATOR) !== 0 || !is_file($lokasi_file)) {
    die("File tidak tersedia!");
}

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($lokasi_file) . "\"");
header("Content-Length: " . filesize($lokasi_file));

readfile($lokasi_file);
exit;
?>
