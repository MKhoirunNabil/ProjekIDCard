<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Main Menu</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>
   <?php

   include 'koneksi.php';

   session_start();

   if (!isset($_SESSION["Email"])) {
      header("Location: index.php");
   }
   ?>
   <div class="container">

      <div class="content">
         <h3>hi, <span>ADMIN</span></h3>
         <h1>selamat datang <span><?php echo $_SESSION['Email'] ?></span></h1>
         <p>ini halaman menu</p>
         <a href="logout.php" class="btn">keluar</a> |
         <a href="pages/index.php" class="btn">ID Card</a>
      </div>

   </div>
</body>

</html>