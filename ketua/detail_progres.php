<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_ketua = $_SESSION['id_user'];
$id_project = (int) $_GET['id'];

$query = mysqli_prepare($koneksi, "
    SELECT nama_project
    FROM projects
    WHERE id_project = ? AND id_ketua = ?
");

mysqli_stmt_bind_param($query, "ii", $id_project, $id_ketua);
mysqli_stmt_execute($query);

$result_project = mysqli_stmt_get_result($query);
$project = mysqli_fetch_assoc($result_project);

if (!$project) {
    die("Proyek tidak ditemukan!");
}

$query_tugas = mysqli_prepare($koneksi, "
    SELECT
        tasks.judul,
        tasks.prioritas,
        tasks.status,
        tasks.status_review,
        tasks.deadline,
        users.nama AS nama_anggota,
        CASE
            WHEN tasks.status = 'selesai'
                THEN 'selesai'
            WHEN tasks.deadline < CURDATE()
                THEN 'terlambat'
            WHEN tasks.deadline <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
                THEN 'mendekati'
            ELSE 'aman'
        END AS status_deadline
    FROM tasks
    LEFT JOIN users
        ON tasks.id_user = users.id_user
    WHERE tasks.id_project = ?
    ORDER BY tasks.deadline ASC
");

mysqli_stmt_bind_param($query_tugas, "i", $id_project);
mysqli_stmt_execute($query_tugas);

$result_tugas = mysqli_stmt_get_result($query_tugas);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Detail Progres Proyek</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="../frontend/css/dtail_progress_ketua.css">
       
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
                <div><h1>Detail Progres Proyek</h1><p>Rincian tugas dan peringatan deadline</p></div>
            </div>
            <div class="user-chip">
                <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
                <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
            </div>
        </header>
        <div class="dashboard-content">
            <a href="progres_proyek.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Progres Proyek</a>

            <?php
            $jml = 0; $jml_selesai = 0; $jml_telat = 0; $jml_dekat = 0;
            $baris = mysqli_fetch_all($result_tugas, MYSQLI_ASSOC);
            foreach ($baris as $b) {
                $jml++;
                if ($b['status_deadline'] == 'selesai') $jml_selesai++;
                if ($b['status_deadline'] == 'terlambat') $jml_telat++;
                if ($b['status_deadline'] == 'mendekati') $jml_dekat++;
            }
            $persen = $jml > 0 ? round($jml_selesai / $jml * 100) : 0;
            ?>

            <section class="welcome-card" style="min-height:150px">
                <div class="welcome-content">
                    <span class="welcome-label">DETAIL PROGRES PROYEK</span>
                    <h2><?= htmlspecialchars($project['nama_project']); ?></h2>
                    <p><?= $jml_selesai ?> dari <?= $jml ?> tugas selesai (<?= $persen ?>%).</p>
                </div>
            </section>

            <div class="stats-grid stats-4">
                <div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-list-check"></i></div><div><p>Total Tugas</p><strong><?= $jml ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div><div><p>Selesai</p><strong><?= $jml_selesai ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-clock"></i></div><div><p>Mendekati Deadline</p><strong><?= $jml_dekat ?></strong></div></div>
                <div class="stat-card"><div class="stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div><div><p>Terlambat</p><strong><?= $jml_telat ?></strong></div></div>
            </div>

            <section class="panel">
                <div class="panel-header"><div><h3>Daftar Tugas</h3><p>Diurutkan berdasarkan deadline terdekat</p></div></div>
                <?php if ($jml > 0) { ?>
                <div class="table-wrap">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>No</th><th>Nama Tugas</th><th>Anggota</th><th>Prioritas</th><th>Status</th><th>Status Review</th><th>Deadline</th><th>Peringatan Deadline</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;

                    foreach ($baris as $data) {
                    ?>
                        <tr>
                            <td class="row-num"><?= $no++; ?></td>
                            <td class="task-title"><?= htmlspecialchars($data['judul']); ?></td>
                            <td><?= htmlspecialchars($data['nama_anggota'] ?? '-'); ?></td>
                            <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['prioritas'])) ?>"><?= htmlspecialchars($data['prioritas']); ?></span></td>
                            <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status'])) ?>"><?= htmlspecialchars($data['status']); ?></span></td>
                            <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status_review'])) ?>"><?= htmlspecialchars($data['status_review']); ?></span></td>
                            <td><?= htmlspecialchars($data['deadline']); ?></td>
                            <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status_deadline'])) ?>"><?= htmlspecialchars($data['status_deadline']); ?></span></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                </div>
                <?php } else { ?>
                    <div class="empty"><i class="fa-regular fa-folder-open"></i><strong>Belum ada tugas</strong><span>Proyek ini belum memiliki tugas.</span></div>
                <?php } ?>
            </section>
        </div>
    </div>
        <script src="../frontend/js/dtail_progress_ketua.js">
           
        </script>
    </body>
</html>