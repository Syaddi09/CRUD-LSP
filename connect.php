<?php 

//menghubungkan database
$host = 'localhost'; //nama server
$username = 'root';  //nama usernanme database
$password = '';      //password database
$dbname = 'db_jwp'; //nama database

//koneksi
$db = new mysqli($host, $username, $password, $dbname );

//cek koneksi
if ($db->connect_error){
    echo("koneksi gagal : " . $db->connect_eror);
}


?>


