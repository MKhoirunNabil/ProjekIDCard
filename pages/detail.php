</html>
<?php
if (isset($_GET['ID'])) {
    $ID = $_GET['ID'];
} else {
    die("Error. No ID Selected!");
}
include "koneksi/function.php";
$query    = mysqli_query($koneksi, "SELECT * FROM data_pegawai WHERE ID='$ID'");
$row    = mysqli_fetch_array($query);
?>
<html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.0/font/bootstrap-icons.css">
    <!-- Font Google -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Righteous&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/67c2c90cf9.js" crossorigin="anonymous"></script>
    <!-- Own CSS -->
    <link rel="stylesheet" href="pages/css/style.css">
    <link rel="stylesheet" href="css/bg.css">

    <title>Ubah Data</title>
</head>

<body>
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    <!-- Close Navbar -->
</body>

<body>
    <div class="container">
        <div class="row my-2">
            <div class="col-md">
                <table id="data" class="table table-striped table-responsive table-hover text-center">
                    <h2>Detail Data Karyawan</h2>
                    <p><i>Note: Dibawah ini adalah detail informasi karyawan berdasarkan ID</i> <b><?php echo $ID ?></b></p>
                    <table cellpadding="4">
                        <tr>
                            <td align="center"><a></a> <?php echo "<img src='img/$row[Gambar]' width='105' height='144' />"; ?></td>
                        </tr>
                        <tr>
                            <td>ID</td>
                            <td>: <?php echo $row['ID'] ?></td>
                        </tr>
                        <tr>
                            <td>Nama</td>
                            <td>: <?php echo $row['Nama'] ?></td>
                        </tr>
                        <tr>
                            <td>Jabatan</td>
                            <td>: <?php echo $row['Jabatan'] ?></td>
                        </tr>
                        <tr>
                            <td>Tempat Tanggal Lahir</td>
                            <td>: <?php echo $row['Tempat_Lahir'] ?>, <?php echo $row['Tanggal_Lahir'] ?></td>
                        </tr>
                        <tr>
                            <td>Jenis Kelamin</td>
                            <td>: <?php echo $row['Jekel'] ?></td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td>: <?php echo $row['Alamat'] ?></td>
                        </tr>
                    </table>
                </table>
            </div>
        </div>
    </div>
</body>

<!-- Container -->
<div class="container">
    <a href="./table.php"><span></span><span></span><span></span><span></span><i class="bi bi-back"></i> Kembali</a> 
    <a href="idCard.php?ID=<?= $row['ID']; ?>"><span></span><span></span><span></span><span></span><i class="fa-solid fa-id-card"></i></i> ID Card </a>
</div>

<!-- Close Container -->
<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
</body>

</html>