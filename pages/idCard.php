<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/design.css">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.0/font/bootstrap-icons.css">

    <title>ID Card</title>
</head>


<?php
if (isset($_GET['ID'])) {
    $ID = $_GET['ID'];
} else {
    die("Error. No ID Selected!");
}
include "koneksi/function.php";
$query    = mysqli_query($koneksi, "SELECT * FROM data_pegawai WHERE ID='$ID'");
$row      = mysqli_fetch_array($query);
?>

<body>
    <div class="container">
        <div class="font">
            <div class="top">
                <table>
                    <tr>
                        <td align="center"><?php echo "<img src='img/$row[Gambar]'  />"; ?></td>
                    </tr>
                </table>
            </div>
            <div class="bottom">
                <p style="color:white" ,align="center"><?php echo $row['Nama'] ?></p>
            </div>
            <div class="desi">
                <p><?php echo $row['ID'] ?></p>
            </div>
        </div>
        <div class="back">
            <div class="Details">
                <p>Visi</p>
                <ul class="details-info" type="none">
                    <li>Menjadi PERUMDA Yang Dicintai Masyarakat</li>
                </ul>

                <div class="title">
                    </p>Misi</p>
                    <ul class="details-info" type="none">
                        <li>1.Meningkatkan Pelayanan Prima</li>
                        <li>2.Meningkatkan Cakupan Pelayanan</li>
                        <li>3.Menjaga Kelestarian Sumber Air</li>
                        <li>4.Meningkatkan Kesehatan Masyarakat</li>
                        <li>5.Meningkatkan Kualitas SDM</li>
                        <li>6.Meningkatkan Kepedulian Kepada Masyarakat & Lingkungan</li>
                    </ul>
                </div>


            </div>
            <div class="barcode">
                <tr>
                    <td align="center"><?php echo "<img src='qr/$row[ID].png'/>"; ?></td>
                </tr>
                <?php
                require_once('phpqrcode/qrlib.php');
                $sql = "SELECT * FROM data_pegawai";
                $result = mysqli_query($koneksi, $sql);

                while ($row = mysqli_fetch_assoc($result)) {
                    $qrvalue = $row['ID'];
                    $ID = $row['ID'];
                    $name = $row['Nama'];
                    $tempDir = "qr/";
                    $filename = $qrvalue  . '.png';
                    $codeContents = $qrvalue;
                    $codeContents .= 'FN:' . $name . "\n";
                    $codeContents .= 'END:VCARD';
                    $pngAbsoluteFilePath = $tempDir . $filename;
                    $urlRelativeFilePath = $tempDir . $filename;
                    if (!file_exists($pngAbsoluteFilePath)) {
                        QRcode::png($codeContents, $pngAbsoluteFilePath, QR_ECLEVEL_L, 3);
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>