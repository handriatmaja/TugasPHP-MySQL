<?php
// Nama: Andhika Kevin Handriatmaja
// NIM : [21060122130056]

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kampus";

// koneksi ke MySQL tanpa database dulu
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// buat database kalau belum ada
$conn->query("CREATE DATABASE IF NOT EXISTS $db");

// pilih database
$conn->select_db($db);

// buat tabel kalau belum ada
$sql = "CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(15) UNIQUE,
    nama VARCHAR(50),
    prodi VARCHAR(50)
)";
$conn->query($sql);
?>
