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
<?php include('navbar.php'); 

session_start();
if($_SESSION['role'] != "admin"){
	header("location:login.php");
}

   ?> 
    <!--ambil data dari config.php (isi database)-->
   <?php include 'connect.php'; ?>
   <a href="logout.php" class="btn btn-danger ms-5">Logout</a>
	<header>
		<h3 class="text-center mt-5 ">Data Peserta Sertifikasi</h3>
	</header>
	
	
	<table class=" container table table-striped mt-5">
	   <thead class="table-primary">
		<tr>
			<th>No</th>
			<th>Nama</th>
			<th>Alamat</th>
			<th>Jenis Kelamin</th>
			<th>Sekolah Asal</th>
			<th>Tindakan</th>
		</tr>
	    </thead>








	   <tbody>

	   <!--melakukan query untuk mengambil data pada tabel database-->
		<?php
		$sql = "SELECT * FROM calon_peserta ";
		$query = mysqli_query($db, $sql);
		
		 //Perulangan while akan mengulang selama masih ada isi dalam tabel.//
		while($data = mysqli_fetch_array($query)){
			echo "<tr>";
			
			echo "<td>".$data['id']."</td>";
			echo "<td>".$data['nama']."</td>";
			echo "<td>".$data['alamat']."</td>";
			echo "<td>".$data['jenis_kelamin']."</td>";
			echo "<td>".$data['sekolah_asal']."</td>";
			
			echo "<td>";
			echo "<a href='edit.php?id=" . $data['id'] . "' class='btn btn-warning btn-sm'>Edit</a> ";
			echo "<a href='hapus.php?id=" . $data['id']."' class='btn btn-danger btn-sm'>Hapus</a> ";
			echo "<a href='tambah.php?id=" . $data['id']."' class='btn btn-primary btn-sm'>Tambah</a>";
			echo "</td>";
			
			echo "</tr>";
		}		
		?>
	</tbody>
	</table>
	
	<script src="search.js"></script>
	</body>
</html>
