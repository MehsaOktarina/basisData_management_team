//pemeriksaan
<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_ketua = $_SESSION['id_user'];
$query = mysqli_prepare($koneksi, "
    SELECT
        task_submissions.id_submission,
        task_submissions.file_hasil,
        task_submissions.keterangan,
        task_submissions.submitted_at,
        tasks.id_task,
        tasks.judul,
        tasks.status_review,
        users.nama,
        (
            SELECT MAX(ts.id_submission)
            FROM task_submissions ts
            WHERE ts.id_task = tasks.id_task
        ) AS pengumpulan_terbaru
    FROM task_submissions
    INNER JOIN tasks
        ON task_submissions.id_task = tasks.id_task
    INNER JOIN projects
        ON tasks.id_project = projects.id_project
    INNER JOIN users
        ON task_submissions.id_user = users.id_user
    WHERE projects.id_ketua = ?
    ORDER BY task_submissions.submitted_at DESC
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
    <title>Pemeriksaan Tugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/pemeriksaan_ketua.css">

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
            <a href="project.php" class="nav-link"><i class="fa-solid fa-folder-open"></i> Kelola Proyek</a>
            <a href="pemeriksaan.php" class="nav-link active"><i class="fa-solid fa-clipboard-check"></i> Pemeriksaan Tugas</a>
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
            <div><h1>Pemeriksaan Tugas</h1><p>Periksa hasil tugas anggota</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <div class="panel-header" style="margin-bottom:14px"><div><h3 style="font-size:16px">Daftar Pengumpulan Tugas</h3><p><?= mysqli_num_rows($result) ?> pengumpulan dari anggota</p></div></div>
        <?php if (mysqli_num_rows($result) > 0) { ?>
        <?php
        $no = 1;

        while ($data = mysqli_fetch_assoc($result)) {
        ?>
        <article class="sub">
            <div class="sub-head">
                <div>
                    <h3><?= htmlspecialchars($data['judul']) ?></h3>
                    <div class="sub-meta">
                        <span><i class="fa-regular fa-user"></i> <?= htmlspecialchars($data['nama']) ?></span>
                        <span><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($data['submitted_at']) ?></span>
                        <span>#<?= $no++ ?></span>
                    </div>
                </div>
                <span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status_review'])) ?>"><?= htmlspecialchars($data['status_review']) ?></span>
            </div>

            <?php if (($data['keterangan'] ?? '') !== '') { ?>
                <div class="sub-note"><?= htmlspecialchars($data['keterangan'] ?? '') ?></div>
            <?php } ?>

            <a class="act" href="download_hasil.php?id=<?= $data['id_submission'] ?>" style="margin-top:12px">
                <i class="fa-solid fa-download"></i> Download File
            </a>

            <?php if ($data['id_submission'] == $data['pengumpulan_terbaru']) { ?>

                <form action="../proses/review_tugas.php" method="POST" class="sub-form">
                    <input type="hidden" name="id_submission"
                        value="<?= $data['id_submission'] ?>">

                    <div class="field">
                        <label>Keputusan</label>

                        <select name="keputusan" required>
                            <option value="">Pilih Keputusan</option>
                            <option value="diterima">Terima Tugas</option>
                            <option value="revisi">Minta Revisi</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Catatan Ketua</label>
                        <textarea name="catatan" style="min-height:44px"></textarea>
                    </div>

                    <div class="full">
                        <button type="submit" name="review" class="crud-btn primary-btn">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Keputusan
                        </button>
                    </div>
                </form>

            <?php } else { ?>

                <span class="old-tag"><i class="fa-solid fa-clock-rotate-left"></i> Pengumpulan Lama</span>

            <?php } ?>
        </article>

        <?php } ?>
        <?php } else { ?>
            <section class="panel"><div class="empty"><i class="fa-regular fa-inbox"></i><strong>Belum ada pengumpulan</strong><span>Hasil tugas dari anggota akan muncul di sini.</span></div></section>
        <?php } ?>

        <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
</div>
<script src="../frontend/js/pemeriksaan_ketua.js">
</script>
</body>
</html>