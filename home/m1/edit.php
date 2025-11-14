<?php 
require "./controller/function.php";

$id = $_GET['id'];

$mhs = query("SELECT * FROM mahasiswa WHERE id = $id")[0];

if(isset($_POST['simpan'])){
    if(edit($_POST) > 0 ){
        echo "
        <script>
        alert('DATA BERHASIL DI-EDIT!')
        document.location.href = 'index.php?page=m1'
        </script>
        ";
    }else{
        echo "
         <script>
        alert('DATA GAGAL DI-EDIT!')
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
    <title>EDIT MAHASISWA</title>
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
    <h1>EDIT MAHASISWA</h1>
    <form action="" method="post" >
        <input type="hidden" name="id" id="id" value=" <?= $mhs['id'] ?>">
        <ul>
            <li>
                <input type="text" name="nama" id="nama" placeholder="NAMA" size="40" value="<?= $mhs['nama'] ?>" >
            </li><br>
            <li>
                
                <input type="text" name="nim" id="nim" placeholder="NIM" size="40" value="<?= $mhs['nim'] ?>">
            </li><br>
            <li>
               
                <input type="text" name="alamat" id="alamat" placeholder="ALAMAT" size="40" value="<?= $mhs['alamat'] ?>">
            </li><br>
            <li>
                
                <input type="text" name="nomor_wa" id="nomor_wa" placeholder="NOMOR WHATSAPP" size="40" value="<?= $mhs['nomor_wa'] ?>">
            </li><br>
            <li>
                
                <input type="text" name="jurusan" id="jurusan" placeholder="JURUSAN" size="40" value="<?= $mhs['jurusan'] ?>">
            </li><br>
            <li>
                <button type="submit" name="simpan">TAMBAH!</button>
            </li>
        </ul>
    </form>
</body>
</html>