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



<div class="container mt-5 card col-6 ">
        <div class="row card-body justify-content-center">
            <!-- Form Login -->
            <div class="col-md-6">
                <h2>Login</h2>

                <form action="ceklogin.php" method="POST">
                    <div class="form-group mt-2">
                        <label for="username">Username</label>
                        <input name="username" type="text" class="form-control" id="username" placeholder="Masukkan username" required >
                    </div>
                    <div class="form-group mt-2">
                        <label for="password">Password</label>
                        <input name="password" type="password" class="form-control" id="password" placeholder="Masukkan password" required>
                    </div>

                    <button  name="login" type="submit" class="btn btn-primary mt-3">Login</button>
                    <p class="text-center mt-3">Sudah punya akun? <a href="registrasi.php">daftar di sini</a></p>
                </form>
            </div>
        </div>
</div>


</body>
</html>