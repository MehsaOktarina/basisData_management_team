<?php
include "cek_login.php";

if ($_SESSION['role'] != 'ketua') {
    header("Location: ../anggota/dashboard.php");
    exit;
}
?>