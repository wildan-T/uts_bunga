<?php 
require "./controller/function.php";

if(isset($_POST['simpan'])){
    if(tambah($_POST) > 0 ){
        echo "
        <script>
        alert('DATA BERHASIL DITAMBAH!')
        document.location.href = 'index.php?page=m1'
        </script>
        ";
    }else{
        echo "
         <script>
        alert('DATA GAGAL DITAMBAH!')
        document.location.href = 'index.php?page=m1'
        </script>
        ";
        
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAMBAH MAHASISWA</title>
    <style>
    

        h1 {
            text-align: center;
        }

        form{
            display: flex;
            flex-direction: column;
        }

        ul {
            list-style: none;
        }
        
    </style>
</head>
<body bgcolor="black">
    <h1>TAMBAH MAHASISWA</h1>
    <form action="" method="post" >
        <ul>
            <li>
                <input type="text" name="nama" id="nama" placeholder="NAMA" size="40">
            </li><br>
            <li>
                
                <input type="text" name="nim" id="nim" placeholder="NIM" size="40">
            </li><br>
            <li>
               
                <input type="text" name="alamat" id="alamat" placeholder="ALAMAT" size="40">
            </li><br>
            <li>
                
                <input type="text" name="nomor_wa" id="nomor_wa" placeholder="NOMOR WHATSAPP" size="40">
            </li><br>
            <li>
                
                <input type="text" name="jurusan" id="jurusan" placeholder="JURUSAN" size="40">
            </li><br>
            <li>
                <button type="submit" name="simpan">TAMBAH!</button>
            </li>
        </ul>
    </form>
</body>
</html>