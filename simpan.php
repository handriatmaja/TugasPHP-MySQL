<?php
include "db.php";

$nim  = $_POST['nim'];
$nama = $_POST['nama'];
$prodi= $_POST['prodi'];

// validasi NIM unik
$cek = $conn->query("SELECT * FROM mahasiswa WHERE nim='$nim'");
if ($cek->num_rows > 0) {
    echo "NIM sudah ada! <a href='tambah.php'>Kembali</a>";
} else {
    $sql = "INSERT INTO mahasiswa (nim,nama,prodi) VALUES ('$nim','$nama','$prodi')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
