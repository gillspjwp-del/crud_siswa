<?php

include 'config/koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

$query = mysqli_query(
    $conn,
    "UPDATE siswa SET
    nama='$nama',
    nis='$nis',
    kelas='$kelas',
    jurusan='$jurusan'
    WHERE id='$id'"
);

if($query){

    header("Location: index.php?pesan=update");

}else{

    header("Location: index.php?pesan=gagal");

}

?>