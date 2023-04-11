<?php

include 'koneksi.php';
error_reporting(0);
session_start();

if (isset($_POST['submit'])) {
    $Nama = $_POST['Nama'];
    $Email = $_POST['Email'];
    $Password = md5($_POST['Password']);
    $CPassword = md5($_POST['CPassword']);

    if ($Password == $CPassword) {
        $sql = "SELECT * FROM user_form WHERE Email='$Email'";
        $sql = "SELECT * FROM user_form WHERE Nama='$Nama'";
        $result = mysqli_query($conn, $sql);
        if (!$result->num_rows > 0) {
            $sql = "INSERT INTO user_form VALUES ('','$Nama','$Email','$Password','2')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                echo "<script>alert('Selamat, registrasi berhasil! Silahkan klik Masuk sekarang')</script>";
                $Nama = "";
                $Email = "";
                $_POST['Password'] = "";
                $_POST['CPassword'] = "";
            } else {
                echo "<script>alert('Woops! Terjadi kesalahan.')</script>";
            }
        } else {
            echo "<script>alert('Woops! Email atau Nama udah Terdaftar.')</script>";
        }
    } else {
        echo "<script>alert('Password Tidak Sesuai')</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register form</title>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <div class="form-container">

        <form action="" method="post">
            <h3>masuk sekarang</h3>
            <?php
            if (isset($error)) {
                foreach ($error as $error) {
                    echo '<span class="error-msg">' . $error . '</span>';
                };
            };
            ?>
            <input style="color:white" type="name" name="Nama" required placeholder="Masukkan nama legkap" autocomplete="off">
            <input style="color:white" type="email" name="Email" required placeholder="Masukkan email" autocomplete="off">
            <input style="color:white" type="password" name="Password" required placeholder="Masukkan password" autocomplete="off">
            <input style="color:white" type="password" name="CPassword" required placeholder="Konfirmasi password" autocomplete="off">
            <input style="color:white" type="submit" name="submit" value="daftar" class="form-btn">
            <p>saya sudah punya akun <a href="index.php">Masuk sekarang</a></p>
        </form>

    </div>

</body>

</html>