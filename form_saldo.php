<html>
<head>
    <title>Hitung Saldo Akhir Tabungan</title>
</head>
<body>
<h1>Hitung Saldo Akhir Tabungan</h1>
<form method="post" action="proses_saldo.php">
    <table>
        <tr><td>Saldo Awal</td><td>:</td><td><input type="text" name="saldo_awal"></td></tr>
        <tr><td>Bunga per Bulan (%)</td><td>:</td><td><input type="text" name="bunga"></td></tr>
        <tr><td>Lama (bulan)</td><td>:</td><td><input type="text" name="bulan"></td></tr>
    </table>
    <input type="submit" name="submit" value="Hitung">
    <input type="reset" name="reset" value="Hapus">
</form>
</body>
</html>
