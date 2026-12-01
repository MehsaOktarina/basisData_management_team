<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_project = $_GET['id'];
$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    DELETE FROM projects
    WHERE id_project = ? AND id_ketua = ?
");

mysqli_stmt_bind_param($query, "ii", $id_project, $id_ketua);

if (mysqli_stmt_execute($query)) {
    header("Location: project.php");
    exit;
} else {
    echo "Gagal menghapus proyek!";
}
?>