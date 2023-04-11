<?php
// Memanggil atau membutuhkan file function.php
require 'koneksi/function.php';

// Mengambil data dari ID dengan fungsi get
$ID = $_GET['ID'];

// Jika fungsi hapus lebih dari 0/data terhapus, maka munculkan alert dibawah
if (hapus($ID) > 0) {
    echo "<script>
                alert('Data pegawai berhasil dihapus!');
                document.location.href = 'index.php';
            </script>";
} else {
    // Jika fungsi hapus dibawah dari 0/data tidak terhapus, maka munculkan alert dibawah
    echo "<script>
            alert('Data pegawai gagal dihapus!');
        </script>";
}
