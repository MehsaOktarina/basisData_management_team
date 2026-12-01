
<?php
include "config/koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT
        tasks.judul,
        users.nama AS nama_anggota,
        projects.nama_project
    FROM tasks
    INNER JOIN users
    ON tasks.id_user = users.id_user
    INNER JOIN projects
    ON tasks.id_project = projects.id_project
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Tugas</title>
</head>
<body>

    <h2>Daftar Tugas Tim</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Judul Tugas</th>
            <th>Nama Anggota</th>
            <th>Nama Proyek</th>
        </tr>

        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= htmlspecialchars($data['judul']) ?></td>
            <td><?= htmlspecialchars($data['nama_anggota']) ?></td>
            <td><?= htmlspecialchars($data['nama_project']) ?></td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>
