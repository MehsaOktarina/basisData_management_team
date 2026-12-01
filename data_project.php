
<?php
include "config/koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT
        projects.nama_project,
        users.nama AS nama_ketua
    FROM projects
    INNER JOIN users
    ON projects.id_ketua = users.id_user
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Proyek</title>
</head>
<body>

    <h2>Daftar Proyek</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Proyek</th>
            <th>Nama Ketua</th>
        </tr>

        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= htmlspecialchars($data['nama_project']) ?></td>
            <td><?= htmlspecialchars($data['nama_ketua']) ?></td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>
