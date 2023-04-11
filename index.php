<?php

@include 'koneksi.php';
error_reporting(0);
session_start();

if(isset($_POST['submit'])){

   $Email = mysqli_real_escape_string($conn, $_POST['Email']);
   $Password = md5($_POST['Password']);

   $select = "SELECT * FROM user_form WHERE Email = '$Email' && Password = '$Password'";

   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){

      $row = mysqli_fetch_array($result);
      $_SESSION['Email'] = $row['Nama'];
      // cek jika user login sebagai admin
	}if($row['Level']=="1"){
 
		// buat session login dan username
		$_SESSION['Nama'] = $Nama;
		$_SESSION['Level'] = "1";
		// alihkan ke halaman dashboard admin
		header("location:MainMenuAdmin.php");
 
	// cek jika user login sebagai pegawai
	}else if($row['Level']=="2"){
		// buat session login dan username
		$_SESSION['Nama'] = $Nama;
		$_SESSION['Level'] = "2";
		// alihkan ke halaman dashboard pegawai
		header("location:MainMenuUser.php");

   }else{
      $error[] = 'Email atau password Anda salah!';
   }

};
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Masuk Sekarang</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input style="color:white" type="Email" name="Email" required placeholder="Email" autocomplete="off">
      <input style="color:white" type="Password" name="Password" required placeholder="Password" autocomplete="off">
      <input type="submit" name="submit" value="masuk" class="form-btn">
      <p>Belum punya akun? <a href="register_form.php">Daftar sekarang</a></p>
   </form>

</div>

</body>
</html>