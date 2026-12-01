<?php
    include "../includes/cek_anggota.php";
    include "../config/koneksi.php";

    $id_user = $_SESSION['id_user'];

    $query_baca = mysqli_prepare($koneksi, "
        UPDATE task_reviews
        INNER JOIN task_submissions
            ON task_reviews.id_submission = task_submissions.id_submission
        INNER JOIN tasks
            ON task_submissions.id_task = tasks.id_task
        SET task_reviews.dibaca = 1
        WHERE tasks.id_user = ?
    ");

    mysqli_stmt_bind_param($query_baca, "i", $id_user);
    mysqli_stmt_execute($query_baca);

    $query = mysqli_prepare($koneksi, "
        SELECT
            tasks.judul,
            task_reviews.keputusan,
            task_reviews.catatan,
            task_reviews.reviewed_at,
            users.nama AS nama_ketua
        FROM task_reviews
        INNER JOIN task_submissions
            ON task_reviews.id_submission = task_submissions.id_submission
        INNER JOIN tasks
            ON task_submissions.id_task = tasks.id_task
        INNER JOIN users
            ON task_reviews.id_ketua = users.id_user
        WHERE tasks.id_user = ?
        ORDER BY task_reviews.reviewed_at DESC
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
        <title>Notifikasi Pemeriksaan</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="../frontend/css/notifikasi.css">
        
          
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
                <a href="tugas.php" class="nav-link"><i class="fa-solid fa-list-check"></i> Tugas Saya</a>
                <a href="notifikasi.php" class="nav-link active"><i class="fa-solid fa-bell"></i> Notifikasi</a>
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
                <div><h1>Notifikasi</h1><p>Pemeriksaan tugas oleh Ketua</p></div>
            </div>
            <div class="user-chip">
                <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
                <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
            </div>
        </header>
        <div class="dashboard-content">
            <div class="panel">
                <div class="panel-header"><div><h3>Notifikasi Pemeriksaan Tugas</h3><p>Hasil pemeriksaan dari Ketua</p></div></div>
                <?php if (mysqli_num_rows($result) > 0) { ?>
                    <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                        <div class="notif">
                            <div class="notif-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                            <div class="notif-body">
                                <div class="notif-top">
                                    <h3><?= htmlspecialchars($data['judul']); ?></h3>
                                    <span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['keputusan'])) ?>"><?= htmlspecialchars($data['keputusan']); ?></span>
                                </div>
                                <p class="meta"><i class="fa-solid fa-user-tie"></i> Ketua: <?= htmlspecialchars($data['nama_ketua']); ?> &nbsp;•&nbsp; <i class="fa-regular fa-clock"></i> <?= htmlspecialchars($data['reviewed_at']); ?></p>
                                <div class="note"><?= nl2br(htmlspecialchars($data['catatan'] ?? '-')); ?></div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="empty"><i class="fa-regular fa-bell-slash"></i><strong>Belum ada notifikasi</strong><span>Belum ada notifikasi pemeriksaan tugas.</span></div>
                <?php } ?>
            </div>
            <br>
            <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard</a>
        </div>
    </div>
    <script src="../frontend/js/notifikasi.js"></script>
    </body>
</html>