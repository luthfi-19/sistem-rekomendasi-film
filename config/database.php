<?php
$host = "localhost";
$user = "root";     // Default user Laragon/XAMPP
$pass = "";         // Default password kosong
$db   = "db_film_recommendation";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>