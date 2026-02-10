<?php


//ambil database dari connect.php
include 'connect.php';

//jika tombol register di klik
//mengambil data dari formulir input "username dan password" menggunakan metode POST
if (isset($_POST['tambah'])){
    $nama = $_POST['nama'];
	$alamat = $_POST['alamat'];
	$jenis_kelamin = $_POST['jenis_kelamin'];
	$sekolah_asal = $_POST['sekolah_asal'];
    
    
//memasukan data formulir ke database table users
$sql = "INSERT INTO calon_peserta (nama, alamat, jenis_kelamin, sekolah_asal ) 
VALUES ('$nama', '$alamat', '$jenis_kelamin', '$sekolah_asal')";

if ($db->query($sql)){
    echo "<script>alert('pendaftaran berhasil,!')</script>";
} else {
     echo "<script>alert('coba lagi!')</script>";
}

}


