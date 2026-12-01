//edit project ketua
<?php
include "../includes/cek_ketua.php";
include "../config/koneksi.php";

$id_project = $_GET['id'];
$id_ketua = $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT * FROM projects
    WHERE id_project = ? AND id_ketua = ?
");

mysqli_stmt_bind_param($query, "ii", $id_project, $id_ketua);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Proyek tidak ditemukan!");
}

$pesan = "";

if (isset($_POST['edit'])) {
    $nama_project = trim($_POST['nama_project']);
    $deskripsi = trim($_POST['deskripsi']);
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    if ($nama_project == "" || $deskripsi == "" || $deadline == "") {
        $pesan = "Semua kolom harus diisi!";
    } else {
        $query = mysqli_prepare($koneksi, "
            UPDATE projects
            SET nama_project = ?, deskripsi = ?, deadline = ?, status = ?
            WHERE id_project = ? AND id_ketua = ?
        ");

        mysqli_stmt_bind_param(
            $query,
            "ssssii",
            $nama_project,
            $deskripsi,
            $deadline,
            $status,
            $id_project,
            $id_ketua
        );

        if (mysqli_stmt_execute($query)) {
            header("Location: project.php");
            exit;
        } else {
            $pesan = "Gagal mengubah proyek!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Proyek</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/edit_prject_ketua.css">
    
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
            <div><h1>Edit Proyek</h1><p>Ubah data proyek</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <a href="project.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        <?php if ($pesan !== "") { ?>
            <div class="alert"><i class="fa-solid fa-circle-exclamation"></i><span><?= htmlspecialchars($pesan) ?></span></div>
        <?php } ?>
        <section class="panel form-card">
            <div class="panel-header"><div><h3>Edit Proyek</h3><p>Perbarui informasi dan status proyek</p></div></div>
            <form method="POST">
                <div class="field">
                    <label for="nama_project">Nama Proyek</label>
                    <input type="text" id="nama_project" name="nama_project" value="<?= htmlspecialchars($data['nama_project']) ?>" required>
                </div>
                <div class="field">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label for="deadline">Deadline</label>
                        <input type="date" id="deadline" name="deadline" value="<?= htmlspecialchars($data['deadline']) ?>" required>
                    </div>
                    <div class="field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="berjalan" <?= $data['status'] == 'berjalan' ? 'selected' : '' ?>>Berjalan</option>
                            <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="btn-row">
                    <button type="submit" name="edit" class="crud-btn primary-btn"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                    <a href="project.php" class="crud-btn btn-ghost">Kembali</a>
                </div>
            </form>
        </section>
    </div>
</div>
<script src="../frontend/js/edit_prject_ketua.js">
</script>
</body>
</html>