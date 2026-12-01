<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT
        projects.id_project,
        projects.nama_project,
        COUNT(tasks.id_task) AS jumlah_tugas,
        SUM(CASE WHEN tasks.status = 'todo' THEN 1 ELSE 0 END) AS jumlah_todo,
        SUM(CASE WHEN tasks.status = 'proses' THEN 1 ELSE 0 END) AS jumlah_proses,
        SUM(CASE WHEN tasks.status = 'selesai' THEN 1 ELSE 0 END) AS jumlah_selesai
    FROM projects
    LEFT JOIN tasks
        ON projects.id_project = tasks.id_project
    WHERE projects.id_ketua = ?
    GROUP BY projects.id_project, projects.nama_project
    ORDER BY projects.id_project DESC
");

mysqli_stmt_bind_param($query, "i", $id_ketua);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Progres Proyek</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/progres_proyek_ketua.css">
    <style>
       
    </style>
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
            <a href="progres_proyek.php" class="nav-link active"><i class="fa-solid fa-chart-line"></i> Progres Proyek</a>
            <a href="project.php" class="nav-link"><i class="fa-solid fa-folder-open"></i> Kelola Proyek</a>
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
            <div><h1>Progres Proyek</h1><p>Perkembangan setiap proyek</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <section class="panel">
            <div class="panel-header"><div><h3>Progres Setiap Proyek</h3><p>Klik nama proyek untuk melihat detail tugas</p></div></div>
            <?php if (mysqli_num_rows($result) > 0) { ?>
            <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>No</th><th>Nama Proyek</th><th>Total Tugas</th><th>Todo</th><th>Proses</th><th>Selesai</th><th>Penyelesaian</th></tr></thead>
                <tbody>
                <?php
                $no = 1;

                while ($data = mysqli_fetch_assoc($result)) {
                    $persen = $data['jumlah_tugas'] > 0 ? round($data['jumlah_selesai'] / $data['jumlah_tugas'] * 100) : 0;
                ?>
                    <tr>
                        <td class="row-num"><?= $no++; ?></td>
                        <td>
                            <a class="task-title" href="detail_progres.php?id=<?= $data['id_project']; ?>">
                                <?= htmlspecialchars($data['nama_project']); ?> <i class="fa-solid fa-arrow-right" style="font-size:9px;color:#8a9d78"></i>
                            </a>
                        </td>
                        <td><?= $data['jumlah_tugas']; ?></td>
                        <td><span class="pill p-todo"><?= (int) $data['jumlah_todo']; ?></span></td>
                        <td><span class="pill p-proses"><?= (int) $data['jumlah_proses']; ?></span></td>
                        <td><span class="pill p-selesai"><?= (int) $data['jumlah_selesai']; ?></span></td>
                        <td><div class="mini-progress"><div class="mini-track"><div class="mini-fill" style="width:<?= $persen ?>%"></div></div><b><?= $persen ?>%</b></div></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            </div>
            <?php } else { ?>
                <div class="empty"><i class="fa-regular fa-folder-open"></i><strong>Belum ada proyek</strong><span>Proyek yang kamu buat akan muncul di sini.</span></div>
            <?php } ?>
        </section>
    </div>
</div>
<script src="../frontend/js/progres_proyek_ketua.js">
</script>
</body>
</html>