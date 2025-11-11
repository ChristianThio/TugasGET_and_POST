<html>
    <head>
        <title>Contoh Request POST</title>
    </head>
    <body>
        <h1>Input dua bilangan</h1>
        <?php
        $bil1 = $_POST['bil1'];
        $bil2 = $_POST['bil2'];
        
        echo "<p>Anda telah memasukkan bilangan pertama = ".$_POST['bil1']. "</p>";
        echo "<p>Anda telah memasukkan bilangan kedua = ".$_POST['bil2']. "</p>";
        ?>
    </body>
</html>