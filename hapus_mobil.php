<?php
include 'koneksi.php';

$id = $_GET['id'];

$hapus = mysqli_query($conn,
"DELETE FROM mobil WHERE id_mobil='$id'");

if($hapus){

    header("Location: admin.php");

}else{

    echo "Data gagal dihapus";

}
?>