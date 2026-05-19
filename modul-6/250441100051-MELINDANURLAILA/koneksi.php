<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "reservasi_hotel"
);

if($conn->connect_error){
    die("Koneksi gagal");
}
?>