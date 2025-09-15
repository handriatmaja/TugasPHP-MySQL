<?php include "db.php"; ?>
<!doctype html>
<html>
<head>
  <title>Daftar Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav>
    <a href="index.php">Home</a>
    <a href="tambah.php">Tambah Mahasiswa</a>
  </nav>

  <h1>Daftar Mahasiswa</h1>
  <table>
    <tr>
      <th>ID</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Aksi</th>
    </tr>
    <?php
    $sql = "SELECT * FROM mahasiswa";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nim']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['prodi']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}'>Edit</a> | 
                        <a href='hapus.php?id={$row['id']}' onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>Belum ada data</td></tr>";
    }
    ?>
  </table>
</body>
</html>
