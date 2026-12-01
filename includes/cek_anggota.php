<?php
include "cek_login.php";

if ($_SESSION['role'] != 'anggota') {
    header("Location: ../ketua/dashboard.php");
    exit;
}
?>