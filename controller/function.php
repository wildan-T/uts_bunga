<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "uts";

$conn = new mysqli($servername,$username,$password,$dbname);

// if(!$conn){
//     die("koneksi gagal!");
// }else{
//     echo "koneksi berhasil!";
// }

function query($query){
    global $conn;
    $result = mysqli_query($conn,$query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data){
    global $conn;
    $nama = htmlspecialchars($data['nama']);
    $nim = htmlspecialchars($data['nim']);
    $alamat = htmlspecialchars($data['alamat']);
    $nomor_wa = htmlspecialchars($data['nomor_wa']);
    $jurusan = htmlspecialchars($data['jurusan']);

    $query = "INSERT INTO mahasiswa(nama, nim, alamat, nomor_wa, jurusan) 
                VALUES
                ('$nama','$nim','$alamat','$nomor_wa','$jurusan')";
    mysqli_query($conn,$query);

   return mysqli_affected_rows($conn);

}


function hapus($id){
    global $conn;
    mysqli_query($conn,"DELETE FROM mahasiswa WHERE id = $id");
    return mysqli_affected_rows($conn);
}

function edit($data){
    global $conn;
    $id = $data['id'];
    $nama = htmlspecialchars($data['nama']);
    $nim = htmlspecialchars($data['nim']);
    $alamat = htmlspecialchars($data['alamat']);
    $nomor_wa = htmlspecialchars($data['nomor_wa']);
    $jurusan = htmlspecialchars($data['jurusan']);

    $query = "UPDATE mahasiswa SET
                nama = '$nama',
                nim = '$nim',
                alamat = '$alamat',
                nomor_wa = '$nomor_wa',
                jurusan ='$jurusan'
                WHERE id = '$id';
                ";
    mysqli_query($conn,$query);

   return mysqli_affected_rows($conn);
}

function cari($keyword){
    $query = "SELECT * FROM mahasiswa 
            WHERE
                nama LIKE '%$keyword%' OR 
                nim LIKE '%$keyword%' OR 
                alamat LIKE '%$keyword%' OR
                nomor_wa LIKE '%$keyword%' OR
                jurusan LIKE '%$keyword%' 
                ";
    return query($query);
}
?>