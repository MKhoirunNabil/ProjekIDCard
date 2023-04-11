<?php

@include 'pages/koneksi/function.php';

session_start();
session_unset();
session_destroy();

header('location:index.php');

?>