<?php 
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$email = $_POST['email'];


mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama',nim='$nim',jurusan='$jurusan',email='$email' WHERE id='$id'");
header("location: index.php");


?>