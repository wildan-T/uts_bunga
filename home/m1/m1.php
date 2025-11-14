<?php 
require "./controller/function.php";

$mahasiswa = query("SELECT * FROM mahasiswa");

if(isset($_POST['cari'])){
    $mahasiswa = cari($_POST['keyword']);
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA MAHASISWA</title>
</head>
<body bgcolor="black" style="opacity: 0.9;">
    <div class="container">

        <table border="1" cellpadding="10" cellspacing="0" style="color: white;">
            <h1>DATA MAHASISWA</h1>
            <a href="index.php?page=tambah">TAMBAH DATA!</a>
            <br><br>
            <form action="" method="post">
             <input type="text" name="keyword" id="keyword" size="40" placeholder="CARI MAHASISWA!" autofocus autocomplete="off">
            <button type="submit" name="cari" style="margin-left: 1rem;">CARI</button>
            </form>
            <br><br>
            <tr>
                <th>NO</th>
                <th>NAMA</th>
                <th>NIM</th>
                <th>ALAMAT</th>
                <th>NOMOR WA</th>
                <th>JURUSAN</th>
                <th>OPSI</th>
            </tr>
            <?php $no = 1; ?>
            <?php foreach ($mahasiswa as $row) : ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['nim']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['nomor_wa']; ?></td>
                <td><?= $row['jurusan']; ?></td>
                <td>
                    <a href="index.php?page=edit&id=<?= $row['id']; ?>">EDIT</a> |
                    <a href='index.php?page=hapus&id=<?= $row['id']; ?>' onclick="return confirm('YAKIN INGIN MENGHAPUS DATA-NYA!')">HAPUS</a>
                </td>
            </tr>
            <?php $no++; ?>
            <?php endforeach; ?>
        </table>
    </div>
    </body>
    </html>