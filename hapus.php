<?php

include 'config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"DELETE FROM siswa WHERE id='$id'");

if($query){

    header("Location: index.php?pesan=hapus");

}else{

    header("Location: index.php?pesan=gagal");

}

?>