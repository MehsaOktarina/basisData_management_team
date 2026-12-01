<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_project = $_GET['id'];
$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT id_project, nama_project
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

$pesan = "";

if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $id_user = $_POST['id_user'];
    $prioritas = $_POST['prioritas'];
    $deadline = $_POST['deadline'];

    if ($judul == "" || $deskripsi == "" || $id_user == "" || $deadline == "") {
        $pesan = "Semua kolom harus diisi!";
    } else {
        $cek = mysqli_prepare($koneksi, "
            SELECT id_user
            FROM project_members
            WHERE id_project = ? AND id_user = ?
        ");

        mysqli_stmt_bind_param($cek, "ii", $id_project, $id_user);
        mysqli_stmt_execute($cek);

        $hasil_cek = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil_cek) == 0) {
            $pesan = "Anggota tidak terdaftar dalam proyek ini!";
        } else {
            $query = mysqli_prepare($koneksi, "
                INSERT INTO tasks
                (id_project, id_user, judul, deskripsi, prioritas, status, deadline, status_review)
                VALUES (?, ?, ?, ?, ?, 'todo', ?, 'menunggu')
            ");
            mysqli_stmt_bind_param(
                $query,
                "iissss",
                $id_project,
                $id_user,
                $judul,
                $deskripsi,
                $prioritas,
                $deadline
            );
            if (mysqli_stmt_execute($query)) {
                header("Location: tugas.php?id=" . $id_project);
                exit;
            } else {
                $pesan = "Gagal membuat tugas!";
            }
        }
    }
}

$query_anggota = mysqli_prepare($koneksi, "
    SELECT users.id_user, users.nama
    FROM project_members
    INNER JOIN users ON project_members.id_user = users.id_user
    WHERE project_members.id_project = ?
");
mysqli_stmt_bind_param($query_anggota, "i", $id_project);
mysqli_stmt_execute($query_anggota);
$result_anggota = mysqli_stmt_get_result($query_anggota);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Tugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/tambah_tugas_ketua.css">
  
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
            <div><h1>Tambah Tugas</h1><p>Buat tugas baru untuk anggota</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <a href="tugas.php?id=<?= $id_project ?>" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        <?php if ($pesan !== "") { ?>
            <div class="alert"><i class="fa-solid fa-circle-exclamation"></i><span><?= htmlspecialchars($pesan) ?></span></div>
        <?php } ?>
        <section class="panel form-card">
            <div class="project-chip"><i class="fa-solid fa-folder-open"></i><div><small>Proyek</small><strong><?= htmlspecialchars($project['nama_project']) ?></strong></div></div>
            <div class="panel-header"><div><h3>Tambah Tugas</h3><p>Beri tugas baru kepada anggota proyek</p></div></div>
            <form method="POST">
                <div class="field">
                    <label for="judul">Judul Tugas</label>
                    <input type="text" id="judul" name="judul" placeholder="Contoh: Desain halaman login" required>
                </div>
                <div class="field">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" required></textarea>
                </div>
                <div class="form-grid">
                    <div class="field full">
                        <label for="id_user">Anggota</label>
                        <select id="id_user" name="id_user" required>
                            <option value="">-- Pilih Anggota --</option>

                            <?php while ($anggota = mysqli_fetch_assoc($result_anggota)) { ?>
                                <option value="<?= $anggota['id_user'] ?>">
                                    <?= htmlspecialchars($anggota['nama']) ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>
                    <div class="field">
                        <label for="prioritas">Prioritas</label>
                        <select id="prioritas" name="prioritas" required>
                            <option value="rendah">Rendah</option>
                            <option value="sedang">Sedang</option>
                            <option value="tinggi">Tinggi</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="deadline">Deadline</label>
                        <input type="date" id="deadline" name="deadline" required>
                    </div>
                </div>
                <div class="btn-row">
                    <button type="submit" name="tambah" class="crud-btn primary-btn"><i class="fa-solid fa-floppy-disk"></i> Simpan Tugas</button>
                    <a href="tugas.php?id=<?= $id_project ?>" class="crud-btn btn-ghost">Kembali</a>
                </div>
            </form>
        </section>
    </div>
</div>
<script src="../frontend/js/tambah_tugas_ketua.js">
</script>
</body>
</html>