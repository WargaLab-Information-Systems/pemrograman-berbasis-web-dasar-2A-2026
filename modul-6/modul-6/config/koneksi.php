<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "pengaduan_app";

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function sandi($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}
?>