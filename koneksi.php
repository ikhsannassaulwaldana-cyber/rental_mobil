<?php
$conn = mysqli_connect("localhost", "root", "nassa123", "rental_mobil");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>