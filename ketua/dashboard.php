<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_ketua = $_SESSION['id_user'];

$query_profil = mysqli_prepare($koneksi, "
    SELECT nama, foto
    FROM users
    WHERE id_user = ?
");

mysqli_stmt_bind_param($query_profil, "i", $id_ketua);
mysqli_stmt_execute($query_profil);

$result_profil = mysqli_stmt_get_result($query_profil);
$profil = mysqli_fetch_assoc($result_profil);

$query_project = mysqli_prepare($koneksi, "
    SELECT COUNT(*) AS jumlah
    FROM projects
    WHERE id_ketua = ?
");

mysqli_stmt_bind_param($query_project, "i", $id_ketua);
mysqli_stmt_execute($query_project);

$result_project = mysqli_stmt_get_result($query_project);
$data_project = mysqli_fetch_assoc($result_project);

$jumlah_project = $data_project['jumlah'];

$query_tugas = mysqli_prepare($koneksi, "
    SELECT COUNT(*) AS jumlah
    FROM tasks
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    WHERE projects.id_ketua = ?
");

mysqli_stmt_bind_param($query_tugas, "i", $id_ketua);
mysqli_stmt_execute($query_tugas);

$result_tugas = mysqli_stmt_get_result($query_tugas);
$data_tugas = mysqli_fetch_assoc($result_tugas);

$jumlah_tugas = $data_tugas['jumlah'];

$query_menunggu = mysqli_prepare($koneksi, "
    SELECT COUNT(*) AS jumlah
    FROM tasks
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    WHERE projects.id_ketua = ?
    AND tasks.status_review = 'menunggu'
");

mysqli_stmt_bind_param($query_menunggu, "i", $id_ketua);
mysqli_stmt_execute($query_menunggu);

$result_menunggu = mysqli_stmt_get_result($query_menunggu);
$data_menunggu = mysqli_fetch_assoc($result_menunggu);

$jumlah_menunggu = $data_menunggu['jumlah'];


$query_status = mysqli_prepare($koneksi, "
    SELECT
        tasks.status,
        COUNT(*) AS jumlah
    FROM tasks
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    WHERE projects.id_ketua = ?
    GROUP BY tasks.status
");

mysqli_stmt_bind_param($query_status, "i", $id_ketua);
mysqli_stmt_execute($query_status);

$result_status = mysqli_stmt_get_result($query_status);

$jumlah_todo = 0;
$jumlah_proses = 0;
$jumlah_selesai = 0;

while ($data_status = mysqli_fetch_assoc($result_status)) {
    if ($data_status['status'] == 'todo') {
        $jumlah_todo = $data_status['jumlah'];
    } elseif ($data_status['status'] == 'proses') {
        $jumlah_proses = $data_status['jumlah'];
    } elseif ($data_status['status'] == 'selesai') {
        $jumlah_selesai = $data_status['jumlah'];
    }
}

$query_kinerja = mysqli_prepare($koneksi, "
    SELECT
        users.id_user,
        users.nama,
        COUNT(DISTINCT tasks.id_task) AS jumlah_tugas,
        COUNT(DISTINCT CASE
            WHEN tasks.status = 'selesai'
            THEN tasks.id_task
        END) AS jumlah_selesai
    FROM project_members
    INNER JOIN projects
        ON project_members.id_project = projects.id_project
    INNER JOIN users
        ON project_members.id_user = users.id_user
    LEFT JOIN tasks
        ON tasks.id_project = projects.id_project
        AND tasks.id_user = users.id_user
    WHERE projects.id_ketua = ?
    GROUP BY users.id_user, users.nama
    ORDER BY users.nama ASC
");

mysqli_stmt_bind_param($query_kinerja, "i", $id_ketua);
mysqli_stmt_execute($query_kinerja);

$result_kinerja = mysqli_stmt_get_result($query_kinerja);

$query_terlambat = mysqli_prepare($koneksi, "
    SELECT COUNT(*) AS jumlah
    FROM tasks
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    WHERE projects.id_ketua = ?
    AND tasks.deadline < CURDATE()
    AND tasks.status != 'selesai'
");

mysqli_stmt_bind_param($query_terlambat, "i", $id_ketua);
mysqli_stmt_execute($query_terlambat);

$result_terlambat = mysqli_stmt_get_result($query_terlambat);
$data_terlambat = mysqli_fetch_assoc($result_terlambat);

$jumlah_terlambat = $data_terlambat['jumlah'];
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Ketua</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="../frontend/css/dashboard_ketua.css">
      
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
                <a href="dashboard.php" class="nav-link active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="cari_tugas.php" class="nav-link"><i class="fa-solid fa-magnifying-glass"></i> Cari &amp; Filter Tugas</a>
                <a href="progres_proyek.php" class="nav-link"><i class="fa-solid fa-chart-line"></i> Progres Proyek</a>
                <a href="project.php" class="nav-link"><i class="fa-solid fa-folder-open"></i> Kelola Proyek</a>
                <a href="pemeriksaan.php" class="nav-link"><i class="fa-solid fa-clipboard-check"></i> Pemeriksaan Tugas<?php if ($jumlah_menunggu > 0) { ?><span class="nav-badge"><?= (int) $jumlah_menunggu ?></span><?php } ?></a>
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
                <div><h1>Dashboard Ketua</h1><p>Statistik tim dan pemantauan proyek</p></div>
            </div>
            <div class="user-chip">
                <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
                <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'ketua') ?></span></div>
            </div>
        </header>
        <div class="dashboard-content">
            <section class="welcome-card">
                <div class="welcome-content">
                    <span class="welcome-label">DASHBOARD KETUA</span>
                    <h2>Selamat datang, <?= htmlspecialchars($profil['nama']) ?>!</h2>
                    <p>Pantau proyek, progres tugas, dan kinerja anggota tim, lalu periksa hasil tugas yang masuk.</p>
                    <span class="welcome-date"><i class="fa-regular fa-calendar"></i> <span id="today"></span></span>
                </div>
                <?php if (!empty($profil['foto'])) { ?>
                    <img class="hero-photo" src="../uploads/foto_profil/<?= htmlspecialchars($profil['foto']) ?>" alt="Foto profil">
                <?php } else { ?>
                    <div class="hero-photo" title="Foto profil belum tersedia"><?= htmlspecialchars(strtoupper(mb_substr($profil['nama'], 0, 1))) ?></div>
                <?php } ?>
            </section>

            <div class="section-title"><div><h3>Statistik Tim</h3><p>Ringkasan proyek dan tugas yang kamu pimpin</p></div></div>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-folder-open"></i></div><div><p>Jumlah Proyek</p><strong><?= $jumlah_project; ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-list-check"></i></div><div><p>Jumlah Tugas</p><strong><?= $jumlah_tugas; ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-hourglass-half"></i></div><div><p>Menunggu Pemeriksaan</p><strong><?= $jumlah_menunggu; ?></strong></div></div>
            </div>

            <div class="section-title"><div><h3>Progres Pekerjaan</h3><p>Sebaran status seluruh tugas</p></div></div>
            <div class="stats-grid stats-4">
                <div class="stat-card"><div class="stat-icon blue"><i class="fa-regular fa-circle"></i></div><div><p>Belum Dikerjakan</p><strong><?= $jumlah_todo; ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-spinner"></i></div><div><p>Sedang Dikerjakan</p><strong><?= $jumlah_proses; ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div><div><p>Selesai Dikerjakan</p><strong><?= $jumlah_selesai; ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div><div><p>Tugas Terlambat</p><strong><?= $jumlah_terlambat; ?></strong></div></div>
            </div>

            <?php $total_status = $jumlah_todo + $jumlah_proses + $jumlah_selesai; ?>
            <?php if ($total_status > 0) { ?>
            <div class="panel" style="margin-bottom:24px">
                <div class="split-bar" role="img" aria-label="Sebaran status tugas">
                    <span class="sb-todo" style="width:<?= round($jumlah_todo / $total_status * 100, 1) ?>%"></span>
                    <span class="sb-proses" style="width:<?= round($jumlah_proses / $total_status * 100, 1) ?>%"></span>
                    <span class="sb-selesai" style="width:<?= round($jumlah_selesai / $total_status * 100, 1) ?>%"></span>
                </div>
                <div class="legend">
                    <span><i style="background:#8ba6c9"></i>Belum dikerjakan (<?= $jumlah_todo ?>)</span>
                    <span><i style="background:#e6bb76"></i>Sedang dikerjakan (<?= $jumlah_proses ?>)</span>
                    <span><i style="background:#7f9c6c"></i>Selesai (<?= $jumlah_selesai ?>)</span>
                </div>
            </div>
            <?php } ?>

            <section class="panel" style="margin-bottom:24px">
                <div class="panel-header"><div><h3>Kinerja Anggota</h3><p>Jumlah tugas dan tugas yang sudah selesai</p></div></div>
                <?php if (mysqli_num_rows($result_kinerja) > 0) { ?>
                <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>No</th><th>Nama Anggota</th><th>Jumlah Tugas</th><th>Tugas Selesai</th><th>Penyelesaian</th></tr></thead>
                    <tbody>
                    <?php
                    $no = 1;

                    while ($anggota = mysqli_fetch_assoc($result_kinerja)) {
                        $persen = $anggota['jumlah_tugas'] > 0 ? round($anggota['jumlah_selesai'] / $anggota['jumlah_tugas'] * 100) : 0;
                    ?>
                        <tr>
                            <td class="row-num"><?= $no++; ?></td>
                            <td><div class="member"><span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($anggota['nama'], 0, 1))) ?></span><?= htmlspecialchars($anggota['nama']); ?></div></td>
                            <td><?= $anggota['jumlah_tugas']; ?></td>
                            <td><?= $anggota['jumlah_selesai']; ?></td>
                            <td><div class="mini-progress"><div class="mini-track"><div class="mini-fill" style="width:<?= $persen ?>%"></div></div><b><?= $persen ?>%</b></div></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                </div>
                <?php } else { ?>
                    <div class="empty"><i class="fa-solid fa-users"></i><strong>Belum ada anggota</strong><span>Anggota proyek akan tampil di sini.</span></div>
                <?php } ?>
            </section>

            <div class="section-title"><div><h3>Menu Ketua</h3><p>Akses cepat ke fitur pengelolaan</p></div></div>
            <div class="module-grid" style="grid-template-columns:repeat(2,minmax(0,1fr))">
                <a href="progres_proyek.php" class="module-card"><span class="module-icon"><i class="fa-solid fa-chart-line"></i></span><h3>Pemantauan Progres Proyek</h3><p>Lihat perkembangan setiap proyek yang kamu pimpin.</p><span class="module-open">Buka <i class="fa-solid fa-arrow-right"></i></span></a>
                <a href="cari_tugas.php" class="module-card"><span class="module-icon"><i class="fa-solid fa-magnifying-glass"></i></span><h3>Pencarian dan Filter Tugas</h3><p>Cari tugas berdasarkan kata kunci atau filter tertentu.</p><span class="module-open">Buka <i class="fa-solid fa-arrow-right"></i></span></a>
                <a href="project.php" class="module-card"><span class="module-icon"><i class="fa-solid fa-folder-open"></i></span><h3>Kelola Proyek</h3><p>Atur proyek, anggota, dan tugas tim.</p><span class="module-open">Buka <i class="fa-solid fa-arrow-right"></i></span></a>
                <a href="pemeriksaan.php" class="module-card"><span class="module-icon"><i class="fa-solid fa-clipboard-check"></i></span><h3>Pemeriksaan Tugas</h3><p>Periksa hasil tugas yang dikumpulkan anggota.</p><span class="module-open">Buka <i class="fa-solid fa-arrow-right"></i></span></a>
            </div>

            <div class="panel">
                <div class="panel-header"><div><h3>Alur kerja ketua</h3><p>Yang bisa kamu lakukan di sistem ini</p></div></div>
                <div class="flow-list">
                    <div class="flow-step"><i class="fa-solid fa-folder-open"></i>Kelola Proyek</div>
                    <div class="flow-step"><i class="fa-solid fa-users"></i>Kelola Anggota</div>
                    <div class="flow-step"><i class="fa-solid fa-list-check"></i>Kelola Tugas</div>
                    <div class="flow-step"><i class="fa-solid fa-clipboard-check"></i>Periksa Hasil Tugas</div>
                </div>
            </div>
        </div>
    </div>
        <script src="../frontend/js/dashboard_ketua.js">
           
        </script>
    </body>
</html>