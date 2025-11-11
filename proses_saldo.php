<html>
<head>
    <title>Hasil Perhitungan Saldo Akhir</title>
</head>
<body>
<h1>Hasil Perhitungan Saldo Akhir</h1>
<?php
$saldo_awal = $_POST['saldo_awal'];
$bunga = $_POST['bunga'];
$bulan = $_POST['bulan'];

// Rumus bunga majemuk: Saldo akhir = saldo_awal * (1 + bunga/100)^bulan
$saldo_akhir = $saldo_awal * pow((1 + $bunga / 100), $bulan);

echo "<p>Saldo awal: Rp. " . number_format($saldo_awal, 2, ',', '.') . "</p>";
echo "<p>Bunga per bulan: $bunga %</p>";
echo "<p>Lama menabung: $bulan bulan</p>";
echo "<h3>Saldo Akhir: Rp. " . number_format($saldo_akhir, 2, ',', '.') . "</h3>";
?>
</body>
</html>
