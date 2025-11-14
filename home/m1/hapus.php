<?php 
require "./controller/function.php";

$id = $_GET['id'];

if (hapus($id) > 0) {
    echo "
        <script>
        alert('DATA BERHASIL DIHAPUS!')
        document.location.href = 'index.php?page=m1'
        </script>
        ";
} else {
    echo "
        <script>
        alert('DATA GAGAL DIHAPUS!')
        document.location.href = 'index.php?page=m1'
        </script>
        ";
}
?>
