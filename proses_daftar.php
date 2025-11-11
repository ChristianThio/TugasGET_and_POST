<html>
<head>
    <title>Hasil Pendaftaran</title>
</head>
<body>
<?php
$nama = $_POST['nama'];
$tempat = $_POST['tempat'];
$tgl = $_POST['tgl'];
$bln = $_POST['bln'];
$thn = $_POST['thn'];
$alamat = $_POST['alamat'];
$jk = $_POST['jk'];
$asal = $_POST['asal'];
$nilai = $_POST['nilai'];

echo "<h3>Terimakasih $nama sudah mengisi form pendaftaran.</h3>";
echo "Nama Lengkap : $nama<br>";
echo "Tempat Lahir : $tempat<br>";
echo "Tanggal Lahir : $tgl-$bln-$thn<br>";
echo "Alamat Rumah : $alamat<br>";
echo "Jenis Kelamin : $jk<br>";
echo "Asal Sekolah : $asal<br>";
echo "Nilai UAN : $nilai<br>";
?>
</body>
</html>
