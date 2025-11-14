<?php
if (isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $filePath = "../../uploads/" . $file; 

    if (file_exists($filePath)) {
        if (unlink($filePath)) {
            echo "<script>
                    alert('Gambar berhasil dihapus!');
                    window.location = '../../index.php?page=m2';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus gambar!');
                    window.location = '../../index.php?page=m2';
                  </script>";
        }
    } else {
        echo "<script>
                alert('File tidak ditemukan!');
                window.location = '../../index.php?page=m2';
              </script>";
    }
} else {
    echo "<script>
            alert('Tidak ada file yang dipilih!');
            window.location = '../../index.php?page=m2';
          </script>";
}
?>