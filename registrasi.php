<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
    <link rel="stylesheet" href="./bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <script src="./bootstrap-5.3.3-dist/js/bootstrap.min.js"></script>
    <script src="./bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<?php include 'navbar.php';?>

<?php
//ambil database dari connect.php//
include 'connect.php';

//jika tombol register di klik
//mengambil data dari formulir input "username dan password" menggunakan metode POST
if (isset($_POST['register'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $usertype = $_POST['usertype'];
    
//memasukan data formulir ke database table users
$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$usertype')";

if ($db->query($sql)){
    echo "<script>alert('registrasi berhasil, silakan login!')</script>";
} else {
     echo "<script>alert('coba lagi!')</script>";
}

}




?>



<div class="container mt-5 card col-6 ">
        <div class="row card-body justify-content-center">
            <!-- Form registrasi -->
            <div class="col-md-6">
                <h2>Registrasi</h2>

                <form action="registrasi.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input name="username"type="text" class="form-control" id="username" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input name="password" type="password" class="form-control" id="password" placeholder="Masukkan password" required>
                    </div>
                    <div class="form-group">
                        <label for="usertype" class="mt-3">User Type</label>
                        <select name="usertype" class="form-control"  required>
                            <option value="">Pilih User Type</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                    
                    <button name="register" type="submit" class="btn btn-primary mt-3">Registrasi</button>
                    <p class="text-center mt-3">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                </form>
            </div>
</div>

</body>
</html>