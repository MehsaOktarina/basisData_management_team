<?php
    include "../includes/cek_anggota.php";
    include "../config/koneksi.php";

    $id_task = (int) $_GET['id'];
    $id_user = $_SESSION['id_user'];

    $query = mysqli_prepare($koneksi, "
        SELECT tasks.*, projects.nama_project
        FROM tasks
        INNER JOIN projects
        ON tasks.id_project = projects.id_project
        WHERE tasks.id_task = ? AND tasks.id_user = ?
    ");

    mysqli_stmt_bind_param($query, "ii", $id_task, $id_user);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Tugas tidak ditemukan!");
    }

    $pesan = "";

    if (isset($_POST['update'])) {
        $status = $_POST['status'];

        if (!in_array($status, ['todo', 'proses', 'selesai'])) {
            $pesan = "Status tidak valid!";
        } else {
            $query = mysqli_prepare($koneksi, "
                UPDATE tasks
                SET status = ?
                WHERE id_task = ? AND id_user = ?
            ");

            mysqli_stmt_bind_param($query, "sii", $status, $id_task, $id_user);

            if (mysqli_stmt_execute($query)) {
                header("Location: detail_tugas.php?id=" . $id_task);
                exit;
            } else {
                $pesan = "Gagal mengubah status tugas!";
            }
        }
    }

    $query_komentar = mysqli_prepare($koneksi, "
        SELECT comments.*, users.nama
        FROM comments
        INNER JOIN users ON comments.id_user = users.id_user
        WHERE comments.id_task = ?
        ORDER BY comments.created_at ASC
    ");

    mysqli_stmt_bind_param($query_komentar, "i", $id_task);
    mysqli_stmt_execute($query_komentar);

    $result_komentar = mysqli_stmt_get_result($query_komentar);

    $query_review = mysqli_prepare($koneksi, "
        SELECT
            task_reviews.keputusan,
            task_reviews.catatan,
            task_reviews.reviewed_at,
            users.nama AS nama_ketua
        FROM task_reviews
        INNER JOIN task_submissions
            ON task_reviews.id_submission = task_submissions.id_submission
        INNER JOIN users
            ON task_reviews.id_ketua = users.id_user
        WHERE task_submissions.id_task = ?
        ORDER BY task_reviews.reviewed_at DESC,
                task_reviews.id_review DESC
        LIMIT 1
    ");

    mysqli_stmt_bind_param($query_review, "i", $id_task);
    mysqli_stmt_execute($query_review);

    $result_review = mysqli_stmt_get_result($query_review);
    $review = mysqli_fetch_assoc($result_review);

    $query_riwayat = mysqli_prepare($koneksi, "
        SELECT
            task_submissions.file_hasil,
            task_submissions.keterangan,
            task_submissions.submitted_at,
            task_reviews.keputusan,
            task_reviews.catatan,
            task_reviews.reviewed_at
        FROM task_submissions
        LEFT JOIN task_reviews
            ON task_submissions.id_submission = task_reviews.id_submission
        WHERE task_submissions.id_task = ?
        ORDER BY task_submissions.submitted_at DESC
    ");

    mysqli_stmt_bind_param($query_riwayat, "i", $id_task);
    mysqli_stmt_execute($query_riwayat);

    $result_riwayat = mysqli_stmt_get_result($query_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Detail Tugas</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="../frontend/css/dtail_tugas_anggota.css">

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
                <div><h1>Detail Tugas</h1><p>Informasi, progres, dan pengumpulan tugas</p></div>
            </div>
            <div class="user-chip">
                <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
                <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
            </div>
        </header>
        <div class="dashboard-content">
            <a href="tugas.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Tugas Saya</a>

            <?php if ($pesan !== "") { ?>
                <div class="alert"><i class="fa-solid fa-circle-exclamation"></i><span><?= htmlspecialchars($pesan) ?></span></div>
            <?php } ?>

            <div class="content-grid">
            <div class="stack">

                <section class="panel">
                    <div class="panel-header"><div><h3><?= htmlspecialchars($data['judul']) ?></h3><p>Proyek: <?= htmlspecialchars($data['nama_project']) ?></p></div></div>
                    <dl class="detail-list">
                        <div><dt>Proyek</dt><dd><?= htmlspecialchars($data['nama_project']) ?></dd></div>
                        <div><dt>Judul Tugas</dt><dd><?= htmlspecialchars($data['judul']) ?></dd></div>
                        <div class="full"><dt>Deskripsi</dt><dd><?= nl2br(htmlspecialchars($data['deskripsi'])) ?></dd></div>
                        <div><dt>Prioritas</dt><dd><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['prioritas'])) ?>"><?= htmlspecialchars($data['prioritas']) ?></span></dd></div>
                        <div><dt>Deadline</dt><dd><?= htmlspecialchars($data['deadline']) ?></dd></div>
                        <div><dt>Status Pengerjaan</dt><dd><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status'])) ?>"><?= htmlspecialchars($data['status']) ?></span></dd></div>
                        <div><dt>Status Review</dt><dd><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $data['status_review'])) ?>"><?= htmlspecialchars($data['status_review']) ?></span></dd></div>
                    </dl>
                </section>

                <section class="panel">
                    <div class="panel-header"><div><h3>Hasil Pemeriksaan Ketua</h3><p>Pemeriksaan terbaru</p></div></div>
                    <?php if ($review) { ?>
                        <div class="review-box">
                            <div class="row"><div><span class="k">Nama Ketua</span><br><?= htmlspecialchars($review['nama_ketua']) ?></div>
                                <span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) $review['keputusan'])) ?>"><?= htmlspecialchars($review['keputusan']) ?></span></div>
                            <div><span class="k">Catatan</span><br><?= nl2br(htmlspecialchars($review['catatan'] ?? 'Tidak ada catatan')) ?></div>
                            <div><span class="k">Waktu Pemeriksaan</span><br><?= htmlspecialchars($review['reviewed_at']) ?></div>
                        </div>
                    <?php } else { ?>
                        <div class="empty"><i class="fa-regular fa-hourglass-half"></i><strong>Belum diperiksa</strong><span>Hasil tugas belum diperiksa oleh Ketua.</span></div>
                    <?php } ?>
                </section>

                <section class="panel">
                    <div class="panel-header"><div><h3>Riwayat Pengumpulan</h3><p>Semua file yang pernah kamu kumpulkan</p></div></div>
                    <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>No</th><th>Nama File</th><th>Keterangan</th><th>Waktu Pengumpulan</th><th>Keputusan</th><th>Catatan Ketua</th></tr></thead>
                        <tbody>
                        <?php
                        $no = 1;

                        while ($riwayat = mysqli_fetch_assoc($result_riwayat)) {
                        ?>
                            <tr>
                                <td class="row-num"><?= $no++; ?></td>
                                <td><i class="fa-regular fa-file" style="color:#8a9d78"></i> <?= htmlspecialchars($riwayat['file_hasil']); ?></td>
                                <td class="wrap"><?= htmlspecialchars($riwayat['keterangan'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($riwayat['submitted_at']); ?></td>
                                <td><span class="pill p-<?= preg_replace('/[^a-z0-9]/', '', strtolower((string) ($riwayat['keputusan'] ?? 'menunggu'))) ?>"><?= htmlspecialchars($riwayat['keputusan'] ?? 'Menunggu pemeriksaan'); ?></span></td>
                                <td class="wrap"><?= htmlspecialchars($riwayat['catatan'] ?? '-'); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-header"><div><h3>Diskusi Tugas</h3><p>Tanya jawab seputar tugas ini</p></div></div>

                    <?php while ($komentar = mysqli_fetch_assoc($result_komentar)) { ?>
                        <div class="comment">
                            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($komentar['nama'], 0, 1))) ?></span>
                            <div>
                                <strong><?= htmlspecialchars($komentar['nama']) ?></strong>
                                <p><?= nl2br(htmlspecialchars($komentar['isi'])) ?></p>
                                <small><?= htmlspecialchars($komentar['created_at']) ?></small>
                            </div>
                        </div>
                    <?php } ?>

                    <form action="../proses/komentar.php" method="POST" style="margin-top:14px">
                        <input type="hidden" name="id_task" value="<?= $id_task ?>">
                        <div class="field">
                            <label for="isi">Tulis Komentar</label>
                            <textarea id="isi" name="isi" required></textarea>
                        </div>
                        <button type="submit" class="crud-btn primary-btn"><i class="fa-solid fa-paper-plane"></i> Kirim Komentar</button>
                    </form>
                </section>

            </div>

            <div class="stack">

                <section class="panel">
                    <div class="panel-header"><div><h3>Update Progres</h3><p>Perbarui status pengerjaan</p></div></div>
                    <form method="POST">
                        <div class="field">
                            <label for="status">Status Pengerjaan</label>
                            <select id="status" name="status" required>
                                <option value="todo" <?= $data['status'] == 'todo' ? 'selected' : '' ?>>
                                    Belum Dikerjakan
                                </option>

                                <option value="proses" <?= $data['status'] == 'proses' ? 'selected' : '' ?>>
                                    Sedang Dikerjakan
                                </option>

                                <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : '' ?>>
                                    Selesai
                                </option>
                            </select>
                        </div>
                        <button type="submit" name="update" class="crud-btn primary-btn"><i class="fa-solid fa-floppy-disk"></i> Simpan Progres</button>
                    </form>
                </section>

                <section class="panel">
                    <div class="panel-header"><div><h3>Kumpulkan Hasil Tugas</h3><p>Unggah file hasil pekerjaanmu</p></div></div>
                    <form action="../proses/upload_hasil.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_task" value="<?php echo $data['id_task']; ?>">
                        <div class="field">
                            <label for="file_hasil">File Hasil Tugas</label>
                            <input type="file" id="file_hasil" name="file_hasil" required>
                        </div>
                        <div class="field">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" placeholder="Tambahkan keterangan hasil tugas"></textarea>
                        </div>
                        <button type="submit" name="upload" class="crud-btn primary-btn"><i class="fa-solid fa-cloud-arrow-up"></i> Kumpulkan Tugas</button>
                    </form>
                </section>

            </div>
            </div>
        </div>
    </div>
    <script src="../frontend/js/dtail_tugas_anggota.js"></script>
    </body>
</html>