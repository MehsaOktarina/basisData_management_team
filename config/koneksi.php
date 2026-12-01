<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'php_management_team';

$koneksi = mysqli_connect($host,$user,$password,$database);

if(!$koneksi){
    die("Koneksi Gagal : ".mysqli_connect_error());
}

?>