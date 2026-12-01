<?php
session_start();

$sudah_login = isset($_SESSION['id_user']);

$link_dashboard = "";

if ($sudah_login) {
    if ($_SESSION['role'] == 'ketua') {
        $link_dashboard = "ketua/dashboard.php";
    } else {
        $link_dashboard = "anggota/dashboard.php";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeamWork PPLG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="frontend/css/landing.css">
    
</head>
<body>

    <header>
        <nav class="container">
            <a href="#beranda" class="brand">
                <span class="logo-icon"><i class="fa-solid fa-people-group"></i></span>
                <span class="t">Team<span>Work</span> PPLG</span>
            </a>

            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#fitur">Fitur</a></li>
                <li><a href="#tentang">Tentang</a></li>
            </ul>

            <div class="nav-actions">
                <?php if ($sudah_login) { ?>
                    <a href="<?= $link_dashboard ?>" class="btn btn-primary btn-sm">Dashboard</a>
                <?php } else { ?>
                    <a href="auth/login.php" class="btn btn-ghost btn-sm">Login</a>
                    <a href="auth/register.php" class="btn btn-primary btn-sm">Daftar</a>
                <?php } ?>
            </div>
        </nav>
    </header>

    <main>

        <section id="beranda" class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow"><i class="fa-solid fa-sparkles"></i> Manajemen tugas untuk tim PPLG</span>
                    <h1>Kelola Proyek dan Tugas Tim dengan <em>Lebih Terarah</em></h1>

                    <p>
                        TeamWork PPLG adalah sistem informasi manajemen tugas
                        yang membantu tim dalam mengelola proyek, membagi tugas,
                        memantau progres, dan berkomunikasi dalam satu tempat.
                    </p>

                    <div class="cta-row">
                        <?php if ($sudah_login) { ?>
                            <a href="<?= $link_dashboard ?>" class="btn btn-primary">Masuk ke Dashboard <i class="fa-solid fa-arrow-right"></i></a>
                        <?php } else { ?>
                            <a href="auth/register.php" class="btn btn-primary">Mulai Sekarang <i class="fa-solid fa-arrow-right"></i></a>
                            <a href="auth/login.php" class="btn btn-ghost">Masuk ke Akun</a>
                        <?php } ?>
                    </div>
                </div>

                <div class="mock" aria-hidden="true">
                    <div class="mock-top"><strong>Contoh tampilan dashboard</strong><span class="dots"><i></i><i></i><i></i></span></div>
                    <div class="mock-banner"><small>PROYEK BERJALAN</small><b>Website Kelas XII PPLG</b><div class="bar"><span></span></div></div>
                    <div class="mock-row"><span class="mock-ic"><i class="fa-solid fa-palette"></i></span><div><b>Desain halaman login</b><small>Deadline 3 hari lagi</small></div><span class="tag g">Selesai</span></div>
                    <div class="mock-row"><span class="mock-ic"><i class="fa-solid fa-database"></i></span><div><b>Rancang database</b><small>Menunggu pemeriksaan</small></div><span class="tag o">Review</span></div>
                    <div class="mock-row"><span class="mock-ic"><i class="fa-solid fa-code"></i></span><div><b>Buat fitur komentar</b><small>Sedang dikerjakan</small></div><span class="tag b">Proses</span></div>
                </div>
            </div>
        </section>

        <section id="fitur">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">Fitur</span>
                    <h2>Fitur Utama</h2>
                </div>

                <div class="features">
                    <article>
                        <div class="f-icon"><i class="fa-solid fa-folder-open"></i></div>
                        <h3>Manajemen Proyek</h3>
                        <p>
                            Membuat dan mengelola proyek serta mengatur anggota
                            yang terlibat di dalamnya.
                        </p>
                    </article>

                    <article>
                        <div class="f-icon"><i class="fa-solid fa-list-check"></i></div>
                        <h3>Pembagian Tugas</h3>
                        <p>
                            Membagikan tugas kepada anggota tim berdasarkan
                            tanggung jawab masing-masing.
                        </p>
                    </article>

                    <article>
                        <div class="f-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>Pemantauan Progres</h3>
                        <p>
                            Memantau perkembangan tugas dan proyek agar pekerjaan
                            tim lebih terorganisir.
                        </p>
                    </article>

                    <article>
                        <div class="f-icon"><i class="fa-solid fa-comments"></i></div>
                        <h3>Diskusi Tim</h3>
                        <p>
                            Memungkinkan anggota dalam satu proyek saling
                            memberikan komentar dan berdiskusi.
                        </p>
                    </article>

                    <article>
                        <div class="f-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <h3>Pengumpulan Hasil</h3>
                        <p>
                            Mengunggah hasil pekerjaan agar dapat diperiksa
                            oleh ketua tim.
                        </p>
                    </article>

                    <article>
                        <div class="f-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                        <h3>Pemeriksaan Tugas</h3>
                        <p>
                            Ketua dapat memberikan keputusan berupa penerimaan
                            tugas atau permintaan revisi.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section id="tentang">
            <div class="container about-grid">
                <div>
                    <span class="eyebrow">Tentang</span>
                    <h2>Tentang TeamWork PPLG</h2>

                    <p>
                        TeamWork PPLG merupakan aplikasi berbasis web yang
                        dirancang untuk membantu pengelolaan tugas dan proyek
                        kelompok, khususnya dalam lingkungan pembelajaran
                        Pengembangan Perangkat Lunak dan Gim (PPLG).
                    </p>
                </div>

                <div class="about-points">
                    <div><i class="fa-solid fa-user-tie"></i> Ketua mengelola proyek, tugas, dan pemeriksaan</div>
                    <div><i class="fa-solid fa-user-group"></i> Anggota mengerjakan dan mengumpulkan hasil tugas</div>
                    <div><i class="fa-solid fa-globe"></i> Berbasis web, bisa diakses dari mana saja</div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="cta">
                    <h2>Mulai Kelola Proyek Tim Kamu</h2>

                    <p>
                        Gunakan TeamWork PPLG untuk mengelola pekerjaan tim
                        dengan lebih terstruktur.
                    </p>

                    <?php if ($sudah_login) { ?>
                        <a href="<?= $link_dashboard ?>" class="btn btn-light">Buka Dashboard <i class="fa-solid fa-arrow-right"></i></a>
                    <?php } else { ?>
                        <a href="auth/register.php" class="btn btn-light">Daftar Sekarang <i class="fa-solid fa-arrow-right"></i></a>
                    <?php } ?>
                </div>
            </div>
        </section>

    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> TeamWork PPLG. All Rights Reserved.</p>
    </footer>

</body>
</html>