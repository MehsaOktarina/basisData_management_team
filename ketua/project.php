<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT * FROM projects
    WHERE id_ketua = ?
    ORDER BY id_project DESC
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
    <title>Kelola Proyek</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/project.css">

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
            <div><h1>Kelola Proyek</h1><p>Daftar proyek yang kamu pimpin</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <div class="toolbar">
            <div></div>
            <a href="tambah_project.php" class="crud-btn primary-btn"><i class="fa-solid fa-plus"></i> Tambah Proyek</a>
        </div>
        <section class="panel">
            <div class="panel-header"><div><h3>Daftar Proyek</h3><p><?= mysqli_num_rows($result) ?> proyek yang kamu pimpin</p></div></div>
            <?php if (mysqli_num_rows($result) > 0) { ?>
            <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>No</th><th>Nama Proyek</th><th>Deskripsi</th><th>Deadline</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $no = 1; ?>

                <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td class="row-num"><?= $no++ ?></td>
                    <td class="task-title"><?= htmlspecialchars($data['nama_project']) ?></td>
                    <td class="desc-cell"><?= htmlspecialchars($data['deskripsi']) ?></td>
                    <td><?= htmlspecialchars($data['deadline']) ?></td>
                    <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status'])) ?>"><?= htmlspecialchars($data['status']) ?></span></td>
                    <td>
                        <div class="actions">
                            <a class="act" href="edit_project.php?id=<?= $data['id_project'] ?>"><i class="fa-solid fa-pen"></i> Edit</a>
                            <a class="act" href="tugas.php?id=<?= $data['id_project'] ?>"><i class="fa-solid fa-list-check"></i> Tugas</a>
                            <a class="act" href="anggota.php?id=<?= $data['id_project'] ?>"><i class="fa-solid fa-users"></i> Anggota</a>
                            <a class="act danger" href="hapus_project.php?id=<?= $data['id_project'] ?>" onclick="return confirm('Hapus proyek ini?')"><i class="fa-solid fa-trash"></i> Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
            </div>
            <?php } else { ?>
                <div class="empty"><i class="fa-regular fa-folder-open"></i><strong>Belum ada proyek</strong><span>Klik "Tambah Proyek" untuk membuat proyek pertama.</span></div>
            <?php } ?>
        </section>
        <br>
        <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
</div>
<script src="../frontend/js/project.js">
</script>
</body>
</html>