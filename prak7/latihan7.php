<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LATIHAN 7 PEMROGRAMAN WEB</title>
</head>
<body>
    <form method="get">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>:</td>
                <td><input type="text" name="nim"></td>
            </tr>
            <tr align="center">
                <td colspan="3"><input type="submit" value="simpan"/>&nbsp;
                <input type="reset" name="Reset"/></td>
            </tr>    
        </table>
    </form>
    <?php
            if(isset($_GET['submit'])){ //pengecekan jika diproses tombol submit mana bernilai true
            $nama = $_GET ['nama']; //variabel untuk mengambil nilai dari url nama
            $nim =  $_GET ['nim']; //variabel untuk mengambil nilai dari url nim
                        
            echo "<br/><br/> INI OUTPUT SESUAI INPUTAN DARI FORM DIATAS <br/>";
            echo "Nama : " . $nama;
            echo "Nim : " . $nim;
            } 
        ?>
    </body>
</html>