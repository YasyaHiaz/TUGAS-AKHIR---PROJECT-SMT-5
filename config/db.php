<?php
// Koneksi Database Fatimah Collection
$host = "localhost";
$user = "root"; // sesuaikan jika kamu pakai hosting
$pass = "";     // password MySQL (kosong kalau pakai XAMPP/Laragon)
$db   = "fatimah_collection";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);

}

?>
