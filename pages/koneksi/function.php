<?php
// Koneksi Database
$koneksi = mysqli_connect("localhost", "root", "", "db_user");

// membuat fungsi query dalam bentuk array
function query($query)
{
    // Koneksi database
    global $koneksi;

    $result = mysqli_query($koneksi, $query);

    // membuat varibale array
    $rows = [];

    // mengambil semua data dalam bentuk array
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

// Membuat fungsi tambah
function tambah($data)
{
    global $koneksi;

    $ID = $data['ID'];
    $Nama = htmlspecialchars($data['Nama']);
    $Jabatan = $data['Jabatan'];
    $Tempat_Lahir = htmlspecialchars($data['Tempat_Lahir']);
    $Tanggal_Lahir = $data['Tanggal_Lahir'];
    $Jekel = $data['Jekel'];
    $Alamat = htmlspecialchars($data['Alamat']);
    $Gambar = upload();

    if (!$Gambar) {
        return false;
    }

    // $sql = "INSERT INTO data_pegawai(ID, Nama, Jabatan, Tempat_Lahir, Tanggal_Lahir, Jekel, Alamat) VALUES ('$ID','$Nama','$Jabatan','$Tempat_Lahir','$Tanggal_Lahir','$Jekel','$Alamat')";
    $sql = "INSERT INTO data_pegawai VALUES (null, '$ID','$Nama','$Jabatan','$Tempat_Lahir','$Tanggal_Lahir','$Jekel','$Alamat','$Gambar')";

    mysqli_query($koneksi, $sql);

    return mysqli_affected_rows($koneksi);
}

// Membuat fungsi hapus
function hapus($ID)
{
    global $koneksi;

    mysqli_query($koneksi, "DELETE FROM data_pegawai WHERE ID = $ID");
    return mysqli_affected_rows($koneksi);
}

// Membuat fungsi ubah
function ubah($data)
{
    global $koneksi;

    $ID = $data['ID'];
    $Nama = htmlspecialchars($data['Nama']);
    $Jabatan = $data['Jabatan'];
    $Tempat_Lahir = htmlspecialchars($data['Tempat_Lahir']);
    $Tanggal_Lahir = $data['Tanggal_Lahir'];
    $Jekel = $data['Jekel'];
    $Alamat = htmlspecialchars($data['Alamat']);
    $GambarLama = $data['GambarLama'];

    if ($_FILES['Gambar']['error'] === 4) {
        $Gambar = $GambarLama;
    } else {
        $Gambar = upload();
    }


    $sql = "UPDATE data_pegawai SET Nama = '$Nama', Jabatan = '$Jabatan', Tempat_Lahir = '$Tempat_Lahir', Tanggal_Lahir = '$Tanggal_Lahir', Jekel = '$Jekel', Alamat = '$Alamat', Gambar = '$Gambar' WHERE ID = $ID";

    mysqli_query($koneksi, $sql);

    return mysqli_affected_rows($koneksi);
}
// Membuat fungsi upload gambar
function upload()
{
    // Syarat
    $namaFile = $_FILES['Gambar']['name'];
    $ukuranFile = $_FILES['Gambar']['size'];
    $error = $_FILES['Gambar']['error'];
    $tmpName = $_FILES['Gambar']['tmp_name'];

    // Jika tidak mengupload gambar atau tidak memenuhi persyaratan diatas maka akan menampilkan alert dibawah
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // format atau ekstensi yang diperbolehkan untuk upload gambar adalah
    $extValid = ['jpg', 'jpeg', 'png'];
    $ext = explode('.', $namaFile);
    $ext = strtolower(end($ext));

    // Jika format atau ekstensi bukan gambar maka akan menampilkan alert dibawah
    if (!in_array($ext, $extValid)) {
        echo "<script>alert('Yang anda upload bukanlah gambar!');</script>";
        return false;
    }

    // Jika ukuran gambar lebih dari 3.000.000 byte maka akan menampilkan alert dibawah
    if ($ukuranFile > 3000000) {
        echo "<script>alert('Ukuran gambar anda terlalu besar!');</script>";
        return false;
    }

    // nama gambar akan berubah angka acak/unik jika sudah berhasil tersimpan
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ext;

    // memindahkan file ke dalam folde img dengan nama baru
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}
