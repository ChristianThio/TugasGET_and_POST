<html>
<head>
    <title>Form Pendaftaran Mahasiswa Baru</title>
</head>
<body>
<h1>Form Pendaftaran Mahasiswa Baru</h1>
<form method="post" action="proses_daftar.php">
    Nama Lengkap : <input type="text" name="nama"><br><br>
    Tempat Lahir : <input type="text" name="tempat"><br><br>
    Tanggal Lahir :
    <select name="tgl">
        <?php for($i=1; $i<=31; $i++) echo "<option>$i</option>"; ?>
    </select>
    <select name="bln">
        <?php for($i=1; $i<=12; $i++) echo "<option>$i</option>"; ?>
    </select>
    <select name="thn">
        <?php for($i=1980; $i<=2005; $i++) echo "<option>$i</option>"; ?>
    </select><br><br>
    Alamat Rumah : <br><textarea name="alamat" rows="3" cols="30"></textarea><br><br>
    Jenis Kelamin :
    <input type="radio" name="jk" value="Pria">Pria
    <input type="radio" name="jk" value="Wanita">Wanita<br><br>
    Asal Sekolah : <input type="text" name="asal"><br><br>
    Nilai UAN : <input type="text" name="nilai"><br><br>
    <input type="submit" value="Kirim">
    <input type="reset" value="Hapus">
</form>
</body>
</html>
