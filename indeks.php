<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien Rumah Sakit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Data Pasien Rumah Sakit</h1>

<form method="POST" action="tambah.php">
    <input type="text" name="nama" placeholder="Nama Pasien" required>

    <input type="number" name="umur" placeholder="Umur" required>

    <textarea name="alamat" placeholder="Alamat" required></textarea>

    <input type="text" name="penyakit" placeholder="Penyakit" required>

    <button type="submit">Tambah Data</button>
</form>

<hr>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Umur</th>
        <th>Alamat</th>
        <th>Penyakit</th>
        <th>Aksi</th>
    </tr>

<?php

$data = mysqli_query($koneksi,"SELECT * FROM pasien");

while($d = mysqli_fetch_array($data)){
?>

<tr>
    <td><?php echo $d['id']; ?></td>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['umur']; ?></td>
    <td><?php echo $d['alamat']; ?></td>
    <td><?php echo $d['penyakit']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
        |
        <a href="hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
    </td>
</tr>

<?php
}
?>

</table>

</div>

</body>
</html>