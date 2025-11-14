<?php
include "./template/header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS</title>
    <link rel="stylesheet" href="./assets/style/style.css">
</head>
<body>
    <div class="menu">
        <ul class="in">
            <li><a href="index.php?page=home">HOME</a></li>
            <li><a href="index.php?page=m1">M1</a></li>
            <li><a href="index.php?page=m2">M2</a></li>
            <li><a href="index.php?page=m3">M3</a></li>
            <li><a href="index.php?page=m4">M4</a></li>
        </ul>
    </div>
    <div class="badan">
        <?php 
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'home':
                    include "home/home.php";
                    break;
                case 'm1':
                    include "home/m1/m1.php";
                    break;
                case 'tambah':
                    include "home/m1/tambah.php";
                    break;
                case 'hapus':
                    include "home/m1/hapus.php";
                    break;
                case 'edit':
                    include "home/m1/edit.php";
                    break;
                case 'm2':
                    include "home/m2/upload.php";
                    break;
                case 'm3':
                    include "home/m3/login.php";
                    break;
                case 'dashboard':
                    include "home/m3/dashboard.php";
                    break;
                case 'logout':
                    include "home/m3/logout.php";
                    break;

                default:
                    echo "<center><h3>Maaf. Halaman tidak ditemukan!</h3></center>";
                    break;
            }
        } else {
            include "home/home.php";
        }
        ?>
    </div>

<?php include "./template/footer.php"; ?>
</body>
</html>
