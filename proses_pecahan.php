<html>
<head>
    <title>Hasil Pecahan Uang</title>
</head>
<body>
<h1>Hasil Pecahan Uang</h1>
<?php
$jumlah = $_POST['jumlah'];
$sisa = $jumlah;

$pecahan = [100000, 50000, 20000, 5000, 100, 50];

echo "<p>Jumlah uang: Rp. " . number_format($jumlah, 0, ',', '.') . "</p>";
echo "<table border='1' cellpadding='5'><tr><th>Pecahan</th><th>Jumlah Lembar</th></tr>";

foreach ($pecahan as $nilai) {
    $lembar = floor($sisa / $nilai);
    $sisa = $sisa % $nilai;
    echo "<tr><td>Rp " . number_format($nilai, 0, ',', '.') . "</td><td>$lembar</td></tr>";
}

echo "</table>";
?>
</body>
</html>
