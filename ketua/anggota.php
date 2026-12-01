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

$result_project = mysqli_stmt_get_result($query);
$project = mysqli_fetch_assoc($result_project);

if (!$project) {
    die("Proyek tidak ditemukan!");
}

$pesan = "";

if (isset($_POST['tambah'])) {
    $id_user = $_POST['id_user'];

    $query = mysqli_prepare($koneksi, "
        INSERT INTO project_members (id_project, id_user, peran_tim)
        SELECT ?, id_user, 'anggota'
        FROM users
        WHERE id_user = ? AND role = 'anggota'
    ");

    mysqli_stmt_bind_param($query, "ii", $id_project, $id_user);

    if (mysqli_stmt_execute($query)) {
        if (mysqli_stmt_affected_rows($query) > 0) {
            $pesan = "Anggota berhasil ditambahkan!";
        } else {
            $pesan = "Akun tidak ditemukan atau bukan anggota.";
        }
    } else {
        $pesan = "Anggota sudah terdaftar dalam proyek ini.";
    }
}

$query_anggota = mysqli_prepare($koneksi, "
    SELECT users.id_user, users.nama, users.email,
           project_members.peran_tim
    FROM project_members
    INNER JOIN users
    ON project_members.id_user = users.id_user
    WHERE project_members.id_project = ?
");

mysqli_stmt_bind_param($query_anggota, "i", $id_project);
mysqli_stmt_execute($query_anggota);

$result_anggota = mysqli_stmt_get_result($query_anggota);

$query_users = mysqli_query($koneksi, "
    SELECT id_user, nama, email
    FROM users
    WHERE role = 'anggota'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anggota Proyek</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../frontend/css/anggota.css">
    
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
            <div><h1>Anggota Proyek</h1><p>Kelola anggota tim proyek</p></div>
        </div>
        <div class="user-chip">
            <span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($_SESSION['nama'] ?? 'A', 0, 1))) ?></span>
            <div><strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong><span><?= htmlspecialchars($_SESSION['role'] ?? 'anggota') ?></span></div>
        </div>
    </header>
    <div class="dashboard-content">
        <a href="project.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Proyek</a>
        <?php if ($pesan !== "") { ?>
            <div class="alert <?= stripos($pesan, 'berhasil') !== false ? 'success' : '' ?>"><i class="fa-solid <?= stripos($pesan, 'berhasil') !== false ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i><span><?= htmlspecialchars($pesan) ?></span></div>
        <?php } ?>
        <div class="content-grid">
            <section class="panel">
                <div class="panel-header"><div><h3>Daftar Anggota</h3><p><?= mysqli_num_rows($result_anggota) ?> anggota terdaftar</p></div></div>
                <?php if (mysqli_num_rows($result_anggota) > 0) { ?>
                <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Peran Tim</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php $no = 1; ?>

                    <?php while ($anggota = mysqli_fetch_assoc($result_anggota)) { ?>

                        <tr>
                            <td class="row-num"><?= $no++ ?></td>
                            <td><div class="member"><span class="avatar"><?= htmlspecialchars(strtoupper(mb_substr($anggota['nama'], 0, 1))) ?></span><?= htmlspecialchars($anggota['nama']) ?></div></td>
                            <td><?= htmlspecialchars($anggota['email']) ?></td>
                            <td><span class="pill"><?= htmlspecialchars($anggota['peran_tim']) ?></span></td>
                            <td>
                                <a class="act danger" href="hapus_anggota.php?id_project=<?= $id_project ?>&id_user=<?= $anggota['id_user'] ?>"
                                onclick="return confirm('Keluarkan anggota ini dari proyek?')">
                                    <i class="fa-solid fa-user-minus"></i> Keluarkan
                                </a>
                            </td>
                        </tr>

                    <?php } ?>
                    </tbody>
                </table>
                </div>
                <?php } else { ?>
                    <div class="empty"><i class="fa-regular fa-user"></i><strong>Belum ada anggota</strong><span>Tambahkan anggota lewat form di samping.</span></div>
                <?php } ?>
            </section>

            <div class="stack">
                <section class="panel">
                    <div class="project-chip"><i class="fa-solid fa-folder-open"></i><div><small>Proyek</small><strong><?= htmlspecialchars($project['nama_project']) ?></strong></div></div>
                    <div class="panel-header"><div><h3>Tambah Anggota</h3><p>Pilih akun dengan role anggota</p></div></div>
                    <form method="POST">
                        <div class="field">
                            <label for="id_user">Pilih Anggota</label>
                            <select id="id_user" name="id_user" required>
                                <option value="">-- Pilih Anggota --</option>

                                <?php while ($user = mysqli_fetch_assoc($query_users)) { ?>
                                    <option value="<?= $user['id_user'] ?>">
                                        <?= htmlspecialchars($user['nama']) ?>
                                        (<?= htmlspecialchars($user['email']) ?>)
                                    </option>
                                <?php } ?>

                            </select>
                        </div>
                        <button type="submit" name="tambah" class="crud-btn primary-btn"><i class="fa-solid fa-user-plus"></i> Tambah Anggota</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</div>
<script src="../frontend/js/anggota.js">
</script>
</body>
</html>