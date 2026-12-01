//tugas anggota
<?php
    // session_start();

    include "../includes/cek_anggota.php";
    include "../config/koneksi.php";

    $id_user = $_SESSION['id_user'];

    $query = mysqli_prepare($koneksi, "
        SELECT tasks.*, projects.nama_project
        FROM tasks
        INNER JOIN projects
        ON tasks.id_project = projects.id_project
        WHERE tasks.id_user = ?
        ORDER BY tasks.id_task DESC
    ");

    mysqli_stmt_bind_param($query, "i", $id_user);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tugas Saya</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="../frontend/css/tugas_anggota.css">
        
            
    </head>
    <body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <div class="logo-text"><h2>Team<span>Work</span></h2><p>PPLG Anggota</p></div>
            <button class="close-sidebar" id="closeSidebar" type="button" aria-label="Tutup menu"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="sidebar-label">MENU ANGGOTA</div>
        <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="tugas.php" class="nav-link active"><i class="fa-solid fa-list-check"></i> Tugas Saya</a>
                <a href="notifikasi.php" class="nav-link"><i class="fa-solid fa-bell"></i> Notifikasi</a>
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
                <div><h1>Tugas Saya</h1><p>Semua tugas yang diberikan kepadamu</p></div>
            </div>
            <div class="user-chip">
                <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
                <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
            </div>
        </header>
        <div class="dashboard-content">
            <div class="panel">
                <div class="panel-header">
                    <div><h3>Daftar Tugas Saya</h3><p><?= mysqli_num_rows($result) ?> tugas ditugaskan kepadamu</p></div>
                </div>
                <?php if (mysqli_num_rows($result) > 0) { ?>
                <div class="table-wrap">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>No</th><th>Proyek</th><th>Judul Tugas</th><th>Prioritas</th><th>Status</th><th>Status Review</th><th>Deadline</th><th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; ?>
                    <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td class="row-num"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($data['nama_project']) ?></td>
                            <td class="task-title"><?= htmlspecialchars($data['judul']) ?></td>
                            <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['prioritas'])) ?>"><?= htmlspecialchars($data['prioritas']) ?></span></td>
                            <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status'])) ?>"><?= htmlspecialchars($data['status']) ?></span></td>
                            <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status_review'])) ?>"><?= htmlspecialchars($data['status_review']) ?></span></td>
                            <td><i class="fa-regular fa-clock" style="color:#b58b59"></i> <?= htmlspecialchars($data['deadline']) ?></td>
                            <td>
                                <a class="open-btn" href="detail_tugas.php?id=<?= $data['id_task'] ?>">Detail <i class="fa-solid fa-arrow-right"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                </div>
                <?php } else { ?>
                    <div class="empty"><i class="fa-regular fa-folder-open"></i><strong>Belum ada tugas</strong><span>Tugas yang diberikan kepadamu akan muncul di sini.</span></div>
                <?php } ?>
            </div>
            <br>
            <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard</a>
        </div>
    </div>
    <script src="../frontend/js/tugas_anggota.js"></script>
    </body>
</html>