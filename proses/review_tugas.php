<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Akses tidak diizinkan!");
}

$id_submission = (int) $_POST['id_submission'];
$id_ketua = $_SESSION['id_user'];
$keputusan = $_POST['keputusan'];
$catatan = trim($_POST['catatan']);

if (!in_array($keputusan, ['diterima', 'revisi'])) {
    die("Keputusan tidak valid!");
}

if ($keputusan == 'revisi' && $catatan == '') {
    die("Catatan revisi wajib diisi!");
}

$query = mysqli_prepare($koneksi, "
    SELECT task_submissions.id_task
    FROM task_submissions
    INNER JOIN tasks
        ON task_submissions.id_task = tasks.id_task
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    WHERE task_submissions.id_submission = ?
    AND projects.id_ketua = ?
    AND task_submissions.id_submission = (
        SELECT MAX(ts.id_submission)
        FROM task_submissions ts
        WHERE ts.id_task = tasks.id_task
    )
");

if (!$query) {
    die("Kesalahan query pemeriksaan: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($query, "ii", $id_submission, $id_ketua);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Pengumpulan tidak ditemukan, bukan milik Ketua ini, atau bukan pengumpulan terbaru!");
}

$id_task = $data['id_task'];
mysqli_begin_transaction($koneksi);
$query_review = mysqli_prepare($koneksi, "
    INSERT INTO task_reviews
    (id_submission, id_ketua, keputusan, catatan)
    VALUES (?, ?, ?, ?)
");

if (!$query_review) {
    mysqli_rollback($koneksi);
    die("Kesalahan query INSERT: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $query_review,
    "iiss",
    $id_submission,
    $id_ketua,
    $keputusan,
    $catatan
);
if (!mysqli_stmt_execute($query_review)) {
    $error = mysqli_stmt_error($query_review);
    mysqli_rollback($koneksi);
    die("Gagal menyimpan review: " . $error);
}

$query_update = mysqli_prepare($koneksi, "
    UPDATE tasks
    SET status_review = ?
    WHERE id_task = ?
");

if (!$query_update) {
    mysqli_rollback($koneksi);
    die("Kesalahan query UPDATE: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($query_update, "si", $keputusan, $id_task);

if (!mysqli_stmt_execute($query_update)) {
    $error = mysqli_stmt_error($query_update);
    mysqli_rollback($koneksi);
    die("Gagal memperbarui status: " . $error);
}

mysqli_commit($koneksi);

header("Location: ../ketua/pemeriksaan.php");
exit;
?>
