<?php 
 
 //memulai atau mengaktifkan sesi session PHP. //
 session_start();
 // session_destroy(); perintah untuk mengakhiri (hapus). 
 //semua data sesi yang terkait dengan pengguna saat ini akan dihapus. 
 session_destroy();
  
 //Setelah sesi dihapus, akan diarahkan kembali ke halaman "index.php" menggunakan fungsi header()
 header("Location: index.php");
  
 ?>

 