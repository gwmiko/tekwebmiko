<?php

$host = "localhost";
$user = "root";
$pass = "Dzaki567";
$db   = "glowskincare";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>