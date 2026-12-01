
<?php
include "../includes/cek_login.php";
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Akses tidak diizinkan!");
}

if (!isset($_POST['id_task']) || !isset($_POST['isi'])) {
    die("Data komentar tidak lengkap!");
}

$id_task = (int) $_POST['id_task'];
$isi = trim($_POST['isi']);
$id_user = $_SESSION['id_user'];

if ($id_task <= 0 || $isi == "") {
    die("Komentar tidak boleh kosong!");
}

$query = mysqli_prepare($koneksi, "
    SELECT tasks.id_task
    FROM tasks
    INNER JOIN projects ON tasks.id_project = projects.id_project
    LEFT JOIN project_members
        ON projects.id_project = project_members.id_project
        AND project_members.id_user = ?
    WHERE tasks.id_task = ?
    AND (
        tasks.id_user = ?
        OR projects.id_ketua = ?
        OR project_members.id_user = ?
    )
");

mysqli_stmt_bind_param(
    $query,
    "iiiii",
    $id_user,
    $id_task,
    $id_user,
    $id_user,
    $id_user
);

mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

if (mysqli_num_rows($result) == 0) {
    die("Kamu tidak memiliki akses ke tugas ini!");
}

$query = mysqli_prepare($koneksi, "
    INSERT INTO comments (id_task, id_user, isi)
    VALUES (?, ?, ?)
");

mysqli_stmt_bind_param($query, "iis", $id_task, $id_user, $isi);

if (mysqli_stmt_execute($query)) {
    if ($_SESSION['role'] == 'ketua') {
        header("Location: ../ketua/pemeriksaan.php?id=" . $id_task);
    } else {
        header("Location: ../anggota/detail_tugas.php?id=" . $id_task);
    }
    exit;
} else {
    echo "Gagal mengirim komentar!";
}
?>
