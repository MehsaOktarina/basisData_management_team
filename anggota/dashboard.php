<?php
    include "../includes/cek_anggota.php";
    include "../config/koneksi.php";

    $id_user = $_SESSION['id_user'];

    $query_profil = mysqli_prepare($koneksi, "
        SELECT nama, foto
        FROM users
        WHERE id_user = ?
    ");

    mysqli_stmt_bind_param($query_profil, "i", $id_user);
    mysqli_stmt_execute($query_profil);

    $result_profil = mysqli_stmt_get_result($query_profil);
    $profil = mysqli_fetch_assoc($result_profil);


    $query_notifikasi = mysqli_prepare($koneksi, "
        SELECT COUNT(*) AS jumlah
        FROM task_reviews
        INNER JOIN task_submissions
            ON task_reviews.id_submission = task_submissions.id_submission
        INNER JOIN tasks
            ON task_submissions.id_task = tasks.id_task
        WHERE tasks.id_user = ?
        AND task_reviews.dibaca = 0
    ");

    mysqli_stmt_bind_param($query_notifikasi, "i", $id_user);
    mysqli_stmt_execute($query_notifikasi);

    $result_notifikasi = mysqli_stmt_get_result($query_notifikasi);
    $data_notifikasi = mysqli_fetch_assoc($result_notifikasi);

    $jumlah_notifikasi = $data_notifikasi['jumlah'];
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Anggota</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="../frontend/css/dashboard_anggota.css">
     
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
                <a href="dashboard.php" class="nav-link active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="tugas.php" class="nav-link"><i class="fa-solid fa-list-check"></i> Tugas Saya</a>
                <a href="notifikasi.php" class="nav-link"><i class="fa-solid fa-bell"></i> Notifikasi<?php if ($jumlah_notifikasi > 0) { ?><span class="nav-badge"><?= (int) $jumlah_notifikasi ?></span><?php } ?></a>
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
                <div><h1>Dashboard Anggota</h1><p>Ringkasan akun dan menu anggota</p></div>
            </div>
            <div class="user-chip">
                <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
                <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
            </div>
        </header>
        <div class="dashboard-content">
            <section class="welcome-card">
                <div class="welcome-content">
                    <span class="welcome-label">DASHBOARD ANGGOTA</span>
                    <h2>Selamat datang, <?= htmlspecialchars($profil['nama']) ?>!</h2>
                    <p>Pantau tugasmu, kirim hasil kerja, dan lihat hasil pemeriksaan dari Ketua di satu tempat.</p>
                    <span class="welcome-date"><i class="fa-regular fa-calendar"></i> <span id="today"></span></span>
                </div>
                <?php if (!empty($profil['foto'])) { ?>
                    <img class="hero-photo" src="../uploads/foto_profil/<?= htmlspecialchars($profil['foto']) ?>" alt="Foto profil">
                <?php } else { ?>
                    <div class="hero-photo" title="Foto profil belum tersedia"><?= htmlspecialchars(strtoupper(mb_substr($profil['nama'], 0, 1))) ?></div>
                <?php } ?>
            </section>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fa-solid fa-bell"></i></div>
                    <div><p>Notifikasi baru</p><strong><?= $jumlah_notifikasi; ?></strong></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-user-check"></i></div>
                    <div><p>Akun</p><strong style="font-size:15px"><?= htmlspecialchars($_SESSION['nama']) ?></strong></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fa-solid fa-image"></i></div>
                    <div><p>Foto profil</p><strong style="font-size:15px"><?= !empty($profil['foto']) ? 'Sudah ada' : 'Belum ada' ?></strong></div>
                </div>
            </div>

            <div class="module-grid">
                <a href="tugas.php" class="module-card">
                    <span class="module-icon"><i class="fa-solid fa-list-check"></i></span>
                    <h3>Tugas Saya</h3><p>Lihat daftar tugas, perbarui progres, dan kumpulkan hasil kerja.</p>
                    <span class="module-open">Buka <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="notifikasi.php" class="module-card">
                    <span class="module-icon"><i class="fa-solid fa-bell"></i></span>
                    <h3>Notifikasi Pemeriksaan (<?= $jumlah_notifikasi; ?>)</h3><p>Hasil pemeriksaan dan catatan dari Ketua untuk tugasmu.</p>
                    <span class="module-open">Buka <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="../profil.php" class="module-card">
                    <span class="module-icon"><i class="fa-solid fa-user-gear"></i></span>
                    <h3>Kelola Profil</h3><p>Ubah nama, e-mail, foto, dan password akunmu.</p>
                    <span class="module-open">Buka <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>

            <div class="panel">
                <div class="panel-header"><div><h3>Alur kerja anggota</h3><p>Yang bisa kamu lakukan di sistem ini</p></div></div>
                <div class="flow-list">
                    <div class="flow-step"><i class="fa-solid fa-folder-open"></i>Lihat Proyek</div>
                    <div class="flow-step"><i class="fa-solid fa-clipboard-list"></i>Lihat Tugas</div>
                    <div class="flow-step"><i class="fa-solid fa-chart-line"></i>Update Progres</div>
                    <div class="flow-step"><i class="fa-solid fa-paper-plane"></i>Kirim Hasil Tugas</div>
                </div>
            </div>
        </div>
    </div>
    <script src="../frontend/js/dashboard_anggota.js"></script>
    </body>
</html>