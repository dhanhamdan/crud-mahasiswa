<?php 

include "koneksi.php";

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$email = $_POST['email'];

mysqli_query($koneksi, "INSERT INTO mahasiswa VALUES('','$gambar','$nama','$nim','$jurusan','$email')");
header("location: index.php");

// echo $nama;
// echo $nim;
// echo $jurusan;
// echo $email;

?>