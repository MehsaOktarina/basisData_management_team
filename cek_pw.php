<?php
include "config/koneksi.php";

$password = "Ketua12345";

$query = mysqli_query($koneksi, "SELECT password FROM users WHERE id_user = 1");

$data = mysqli_fetch_assoc($query);

if ($data) {
    if (password_verify($password, $data['password'])) {
        echo "Password cocok!";
    } else {
        echo "Password tidak cocok!";
    }
} else {
    echo "Akun Ketua tidak ditemukan!";
}
?>