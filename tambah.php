<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</head>

<body>

<?php include('navbar.php'); ?>
<div class="container mt-5 col-6">
        <div class="card">
            <div class="card-header text-center">
                <h2>Form Pendaftaran</h2>
            </div>
            <div class="card-body">
                <form action="prosestambah.php" method="POST" >
                    <div class="form-group">
                        <label for="nama" class="mt-3">Nama</label>
                        <input name="nama" type="text" class="form-control" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat" class="mt-3">Alamat</label>
                        <input name="alamat" type="text" class="form-control" placeholder="Masukkan alamat Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="jenisKelamin" class="mt-3">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control"  required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="laki-laki">Laki-laki</option>
                            <option value="perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="asalSekolah" class="mt-3">Asal Sekolah</label>
                        <input name="sekolah_asal" type="text" class="form-control" placeholder="Masukkan asal sekolah Anda" required>
                    </div>
                    <button name="tambah" type="submit" class="btn btn-primary mt-3">Tambah</button>
                </form>
            </div>
        </div>
    </div>

	</body>
</html>
