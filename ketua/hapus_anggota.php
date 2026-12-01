<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_project = $_GET['id_project'];
$id_user = $_GET['id_user'];
$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT id_project FROM projects
    WHERE id_project = ? AND id_ketua = ?
");

mysqli_stmt_bind_param($query, "ii", $id_project, $id_ketua);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$project = mysqli_fetch_assoc($result);

if (!$project) {
    die("Proyek tidak ditemukan!");
}

$query = mysqli_prepare($koneksi, "
    DELETE FROM project_members
    WHERE id_project = ? AND id_user = ?
");

mysqli_stmt_bind_param($query, "ii", $id_project, $id_user);

if (mysqli_stmt_execute($query)) {
    header("Location: anggota.php?id=" . $id_project);
    exit;
} else {
    echo "Gagal mengeluarkan anggota!";
}
?>