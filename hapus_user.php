
<?php
include "config/koneksi.php";

$id = (int) $_GET['id'];

$query = mysqli_prepare($koneksi, "DELETE FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query)) {
    echo "Data pengguna berhasil dihapus!";
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}

echo "<br><a href='index.php'>Kembali</a>";
?>
