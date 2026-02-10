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

 <!--ambil data dari navbar-->
<?php include('navbar.php'); ?>

<?php 

//database dari connect.php
include 'connect.php';

// cek id di query string
if( !isset($_GET['id']) ){
	header('Location: datapeserta.php');
}

//ambil id dari query string
$id = $_GET['id'];

// buat query untuk ambil data dari database
$sql = "SELECT * FROM calon_peserta WHERE id=$id";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_assoc($query);

// jika data yang di-edit tidak ditemukan
if( mysqli_num_rows($query) < 1 ){
	die("data tidak ditemukan...");
}

?>



	<div class="container mt-5 col-6">
        <div class="card">
            <div class="card-header">
                <h2>Edit Data</h2>
            </div>
            <div class="card-body">
                <form action="prosesedit.php" method="POST" >

					<input type="hidden" name="id" value="<?php echo $data['id'] ?>" />

                    <div class="form-group">
                        <label for="nama" class="mt-3">Nama</label>
                        <input name="nama" type="text" class="form-control" id="nama" placeholder="Masukkan nama Anda" 
                        required value="<?php echo $data['nama'] ?>" />
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="mt-3">Alamat</label>
                        <input name="alamat" type="text" class="form-control" id="alamat" placeholder="Masukkan alamat Anda" 
                        required value="<?php echo $data['alamat'] ?>" />
                    </div>

                    <div class="form-group mt-3">
					  <label for="jenis_kelamin">Jenis Kelamin: </label>
			          <?php $jenis_kelamin = $data['jenis_kelamin']; ?>
			          <label><input type="radio" name="jenis_kelamin" value="laki-laki" 
                             <?php echo ($jenis_kelamin == 'laki-laki') ? "checked": "" ?>> Laki-laki</label>
			           <label><input type="radio" name="jenis_kelamin" value="perempuan" 
                             <?php echo ($jenis_kelamin == 'perempuan') ? "checked": "" ?>> Perempuan</label>
                    </div>

                    <div class="form-group">
                        <label for="asalSekolah" class="mt-3">Asal Sekolah</label>
                        <input name="sekolah_asal" type="text" class="form-control" id="asalSekolah" placeholder="Masukkan asal sekolah Anda" 
                        required value="<?php echo $data['sekolah_asal'] ?>">
                    </div>

                    <button name="simpan" type="submit" class="btn btn-primary mt-3">Simpan</button>
                </form>
            </div>
        </div>
    </div>


	
	</body>
</html>
