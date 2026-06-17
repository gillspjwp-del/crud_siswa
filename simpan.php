<?php

include 'config/koneksi.php';

$nama = $_POST['nama'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

$query = mysqli_query(
    $conn,
    "INSERT INTO siswa (nama, nis, kelas, jurusan)
    VALUES ('$nama','$nis','$kelas','$jurusan')"
);

if($query){

    header("Location: index.php?pesan=tambah");

}else{

    header("Location: index.php?pesan=gagal");

}

?>