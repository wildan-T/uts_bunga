<?php
session_start();

// Jika belum login, arahkan kembali ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: ../../index.php?page=m3");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            background-color: black;
    
            font-family: Arial;
            text-align: center;
            
        }
        a {
            color: limegreen;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Selamat datang, <?= htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    <p>Halo guys, selamat datang di web Bunga!</p>
   <a href="index.php?page=logout" style="color:limegreen;">Logout</a>


</body>
</html>
