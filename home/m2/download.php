<?php
if (isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $filePath = "../../uploads/" . $file;

    if (file_exists($filePath)) {
        header("Content-Disposition: attachment; filename=" . $file);
        header("Content-Type: application/octet-stream");
        header("Content-Length: " . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        echo "<script>alert('File tidak ditemukan!');window.location='../../index.php?page=m2';</script>";
    }
} else {
    echo "<script>alert('Tidak ada file yang dipilih!');window.location='../../index.php?page=m2';</script>";
}
?>
