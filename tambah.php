<!doctype html>
<html>
<head>
  <title>Tambah Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav>
    <a href="index.php">Home</a>
  </nav>

  <h1>Tambah Mahasiswa</h1>
  <form method="post" action="simpan.php">
    <p>NIM: <input type="text" name="nim" required></p>
    <p>Nama: <input type="text" name="nama" required></p>
    <p>Prodi: <input type="text" name="prodi" required></p>
    <button type="submit">Simpan</button>
  </form>
</body>
</html>
