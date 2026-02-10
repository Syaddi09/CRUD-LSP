<?php

//ambil data dari config.php (isi database)
include 'connect.php';

// jika tombol simpan di kilk
if(isset($_POST['simpan'])){
	
	// ambil data dari formulir input
	$id = $_POST['id'];
	$nama = $_POST['nama'];
	$alamat = $_POST['alamat'];
	$jenis_kelamin = $_POST['jenis_kelamin'];
	$sekolah_asal = $_POST['sekolah_asal'];
    
	// update query database table calon peserta
	$sql = "UPDATE calon_peserta SET nama='$nama', alamat='$alamat', jenis_kelamin='$jenis_kelamin', sekolah_asal='$sekolah_asal' 
	WHERE id=$id";
	$query = mysqli_query($db, $sql);
	
	// apakah query update berhasil?
	if( $query ) {
		// kalau berhasil alihkan ke halaman datapeserta.php
		header('Location: datapeserta.php');
	} else {
		// kalau gagal tampilkan pesan
		die("Gagal menyimpan perubahan...");
	}
	
} else {
	die("Akses dilarang...");
}
?>


