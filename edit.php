<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM pasien WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Edit Data Pasien</h2>

<form method="POST" action="update.php">

<input type="hidden" name="id" value="<?php echo $d['id']; ?>">

<input type="text" name="nama" value="<?php echo $d['nama']; ?>" required>

<input type="number" name="umur" value="<?php echo $d['umur']; ?>" required>

<textarea name="alamat" required><?php echo $d['alamat']; ?></textarea>

<input type="text" name="penyakit" value="<?php echo $d['penyakit']; ?>" required>

<button type="submit">Update</button>

</form>

</div>

</body>
</html>