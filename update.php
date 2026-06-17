<?php

include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$alamat = $_POST['alamat'];
$penyakit = $_POST['penyakit'];

mysqli_query($koneksi,"UPDATE pasien SET
nama='$nama',
umur='$umur',
alamat='$alamat',
penyakit='$penyakit'
WHERE id='$id'
");

header("location:index.php");

?>