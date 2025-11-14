<?php
// upload.php

if (isset($_POST['upload'])) {
    $namaFile = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    $folderTujuan = "uploads/";

    // Jika folder belum ada, buat baru
    if (!is_dir($folderTujuan)) {
        mkdir($folderTujuan, 0777, true);
    }

    // Validasi ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'gif'];
    $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('Format file tidak didukung!');</script>";
    } else {
        $namaBaru = uniqid() . '.' . $ekstensiFile;
        move_uploaded_file($tmpName, $folderTujuan . $namaBaru);
        echo "<script>alert('Upload berhasil!');</script>";
    }
}

// Ambil semua file di folder uploads
$files = [];
if (is_dir('uploads')) {
    $files = array_diff(scandir('uploads'), ['.', '..']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Gambar</title>
</head>
<body style="background-color:black;">
    <h2>Upload Gambar</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="gambar" required>
        <button type="submit" name="upload">Upload</button>
    </form>

    <hr>
    <h3>Daftar Gambar</h3>

    <?php if (empty($files)): ?>
        <p>Tidak ada file yang diupload.</p>
    <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="0" style="color:white;">
            <tr>
                <th>No</th>
                <th>Nama File</th>
                <th>Preview</th>
                <th>Opsi</th>
            </tr>
            <?php $no = 1; foreach ($files as $file): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($file); ?></td>
                <td><img src="uploads/<?= htmlspecialchars($file); ?>" width="100"></td>
                <td>
                <a href="home/m2/download.php?file=<?= urlencode($file); ?>" 
                   class="btn-download" 
                   style="background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px;">
                   Download
                </a>

                <a href="home/m2/hapus.php?file=<?= urlencode($file); ?>" 
                   onclick="return confirm('Yakin ingin menghapus gambar ini secara permanen?')"
                   class="btn-hapus"
                   style="background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;">
                   Hapus
                </a>
            </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
