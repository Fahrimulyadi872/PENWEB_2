<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'personal_homepage';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>