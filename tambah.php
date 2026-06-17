<?php

include 'koneksi.php';

$nama = $_POST['nama'];
$umur = $_POST['umur'];
$alamat = $_POST['alamat'];
$penyakit = $_POST['penyakit'];

mysqli_query($koneksi,"INSERT INTO pasien VALUES(
'',
'$nama',
'$umur',
'$alamat',
'$penyakit'
)");

header("location:index.php");

?>