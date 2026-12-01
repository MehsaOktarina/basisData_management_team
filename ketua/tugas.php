<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_project = $_GET['id'];
$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT * FROM projects
    WHERE id_project = ? AND id_ketua = ?
");

mysqli_stmt_bind_param($query, "ii", $id_project, $id_ketua);
mysqli_stmt_execute($query);

$result_project = mysqli_stmt_get_result($query);
$project = mysqli_fetch_assoc($result_project);

if (!$project) {
    die("Proyek tidak ditemukan!");
}

$query = mysqli_prepare($koneksi, "
    SELECT tasks.*, users.nama AS nama_anggota
    FROM tasks
    INNER JOIN users ON tasks.id_user = users.id_user
    WHERE tasks.id_project = ?
    ORDER BY tasks.id_task DESC
");

mysqli_stmt_bind_param($query, "i", $id_project);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Tugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/tugas.css">

</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="logo-text"><h2>Team<span>Work</span></h2><p>PPLG Ketua</p></div>
        <button class="close-sidebar" id="closeSidebar" type="button" aria-label="Tutup menu"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="sidebar-label">MENU KETUA</div>
    <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="cari_tugas.php" class="nav-link"><i class="fa-solid fa-magnifying-glass"></i> Cari &amp; Filter Tugas</a>
            <a href="progres_proyek.php" class="nav-link"><i class="fa-solid fa-chart-line"></i> Progres Proyek</a>
            <a href="project.php" class="nav-link active"><i class="fa-solid fa-folder-open"></i> Kelola Proyek</a>
            <a href="pemeriksaan.php" class="nav-link"><i class="fa-solid fa-clipboard-check"></i> Pemeriksaan Tugas</a>
            <a href="../profil.php" class="nav-link"><i class="fa-solid fa-user"></i> Profil Saya</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="../auth/logout.php" class="nav-link logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</aside>
<div class="sidebar-overlay" id="overlay"></div>

<div class="main-content">
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>
            <div><h1>Daftar Tugas</h1><p>Tugas dalam proyek</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <a href="project.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Proyek</a>
        <div class="toolbar">
            <div class="project-chip" style="margin:0"><i class="fa-solid fa-folder-open"></i><div><small>Proyek</small><strong><?= htmlspecialchars($project['nama_project']) ?></strong></div></div>
            <a href="tambah_tugas.php?id=<?= $id_project ?>" class="crud-btn primary-btn"><i class="fa-solid fa-plus"></i> Tambah Tugas</a>
        </div>
        <section class="panel">
            <div class="panel-header"><div><h3>Daftar Tugas</h3><p><?= mysqli_num_rows($result) ?> tugas di proyek ini</p></div></div>
            <?php if (mysqli_num_rows($result) > 0) { ?>
            <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>No</th><th>Judul Tugas</th><th>Anggota</th><th>Prioritas</th><th>Status</th><th>Status Review</th><th>Deadline</th></tr></thead>
                <tbody>
                <?php $no = 1; ?>

                <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td class="row-num"><?= $no++ ?></td>
                        <td class="task-title"><?= htmlspecialchars($data['judul']) ?></td>
                        <td><?= htmlspecialchars($data['nama_anggota']) ?></td>
                        <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['prioritas'])) ?>"><?= htmlspecialchars($data['prioritas']) ?></span></td>
                        <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status'])) ?>"><?= htmlspecialchars($data['status']) ?></span></td>
                        <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status_review'])) ?>"><?= htmlspecialchars($data['status_review']) ?></span></td>
                        <td><?= htmlspecialchars($data['deadline']) ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            </div>
            <?php } else { ?>
                <div class="empty"><i class="fa-regular fa-clipboard"></i><strong>Belum ada tugas</strong><span>Klik "Tambah Tugas" untuk membuat tugas pertama.</span></div>
            <?php } ?>
        </section>
    </div>
</div>
<script src="../frontend/js/tugas.js">
</script>
</body>
</html>