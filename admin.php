// admin.php
<?php
session_start(1);
if($_SESSION['role'] != "admin"){
    header("location:login.php");
}

echo "Selamat datang Admin, " . $_SESSION['username'];
?>
