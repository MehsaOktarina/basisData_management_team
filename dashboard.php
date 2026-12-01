<?php
session_start();
include "includes/cek_login.php";

if ($_SESSION['role'] == 'ketua') {
    header("Location: ketua/dashboard.php");
    exit;
} else {
    header("Location: anggota/dashboard.php");
    exit;
}
?>