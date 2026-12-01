<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_ketua = $_SESSION['id_user'];

$cari = $_GET['cari'] ?? '';
$status = $_GET['status'] ?? '';
$prioritas = $_GET['prioritas'] ?? '';

$kata_cari = "%" . $cari . "%";

$query = mysqli_prepare($koneksi, "
    SELECT
        tasks.id_task,
        tasks.judul,
        tasks.prioritas,
        tasks.status,
        tasks.deadline,
        users.nama AS nama_anggota,
        projects.nama_project
    FROM tasks
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    LEFT JOIN users
        ON tasks.id_user = users.id_user
    WHERE projects.id_ketua = ?
    AND (? = '' OR tasks.judul LIKE ? OR users.nama LIKE ?)
    AND (? = '' OR tasks.status = ?)
    AND (? = '' OR tasks.prioritas = ?)
    ORDER BY tasks.deadline ASC
");

mysqli_stmt_bind_param(
    $query,
    "isssssss",
    $id_ketua,
    $cari,
    $kata_cari,
    $kata_cari,
    $status,
    $status,
    $prioritas,
    $prioritas
);

mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pencarian dan Filter Tugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/cari_tugas_ketua.css">k
 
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
            <a href="cari_tugas.php" class="nav-link active"><i class="fa-solid fa-magnifying-glass"></i> Cari &amp; Filter Tugas</a>
            <a href="progres_proyek.php" class="nav-link"><i class="fa-solid fa-chart-line"></i> Progres Proyek</a>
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
            <div><h1>Cari &amp; Filter Tugas</h1><p>Temukan tugas dengan cepat</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <section class="panel" style="margin-bottom:20px">
            <div class="panel-header"><div><h3>Pencarian dan Filter Tugas</h3><p>Cari berdasarkan judul, nama anggota, status, atau prioritas</p></div></div>
            <form method="GET">
                <div class="filter-grid">
                    <div class="field">
                        <label for="cari">Cari Judul atau Nama Anggota</label>
                        <input
                            type="text"
                            id="cari"
                            name="cari"
                            value="<?= htmlspecialchars($cari); ?>"
                            placeholder="Masukkan kata pencarian"
                        >
                    </div>

                    <div class="field">
                        <label for="status">Status Tugas</label>
                        <select id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="todo" <?= $status == 'todo' ? 'selected' : ''; ?>>
                                Todo
                            </option>
                            <option value="proses" <?= $status == 'proses' ? 'selected' : ''; ?>>
                                Proses
                            </option>
                            <option value="selesai" <?= $status == 'selesai' ? 'selected' : ''; ?>>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="prioritas">Prioritas</label>
                        <select id="prioritas" name="prioritas">
                            <option value="">Semua Prioritas</option>
                            <option value="rendah" <?= $prioritas == 'rendah' ? 'selected' : ''; ?>>
                                Rendah
                            </option>
                            <option value="sedang" <?= $prioritas == 'sedang' ? 'selected' : ''; ?>>
                                Sedang
                            </option>
                            <option value="tinggi" <?= $prioritas == 'tinggi' ? 'selected' : ''; ?>>
                                Tinggi
                            </option>
                        </select>
                    </div>

                    <div class="btn-row" style="margin:0">
                        <button type="submit" class="crud-btn primary-btn"><i class="fa-solid fa-magnifying-glass"></i> Cari Tugas</button>
                        <a href="cari_tugas.php" class="crud-btn btn-ghost">Reset</a>
                    </div>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-header"><div><h3>Hasil Pencarian</h3><p><?= mysqli_num_rows($result) ?> tugas ditemukan</p></div></div>
            <?php if (mysqli_num_rows($result) > 0) { ?>
            <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>No</th><th>Judul Tugas</th><th>Proyek</th><th>Anggota</th><th>Prioritas</th><th>Status</th><th>Deadline</th></tr></thead>
                <tbody>
                <?php
                $no = 1;

                while ($data = mysqli_fetch_assoc($result)) {
                ?>

                    <tr>
                        <td class="row-num"><?= $no++; ?></td>
                        <td class="task-title"><?= htmlspecialchars($data['judul']); ?></td>
                        <td><?= htmlspecialchars($data['nama_project']); ?></td>
                        <td><?= htmlspecialchars($data['nama_anggota'] ?? '-'); ?></td>
                        <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['prioritas'])) ?>"><?= htmlspecialchars($data['prioritas']) ?></span></td>
                        <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status'])) ?>"><?= htmlspecialchars($data['status']) ?></span></td>
                        <td><?= htmlspecialchars($data['deadline']); ?></td>
                    </tr>

                <?php } ?>
                </tbody>
            </table>
            </div>
            <?php } else { ?>
                <div class="empty"><i class="fa-regular fa-face-meh"></i><strong>Tidak ada hasil</strong><span>Coba ubah kata kunci atau filter.</span></div>
            <?php } ?>
        </section>
    </div>
</div>
<script src="../frontend/js/cari_tugas_ketua.js">
</script>
</body>
</html>