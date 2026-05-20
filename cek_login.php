<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,
    "SELECT * FROM user 
     WHERE username='$username' 
     AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if ($data) {

    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama']    = $data['nama'];
    $_SESSION['level']   = $data['level'];

    // ADMIN
    if ($data['level'] == 'admin') {

        header("Location: admin.php");
        exit;

    }

    // PENYEWA
    else if ($data['level'] == 'penyewa') {

        header("Location: dashboard_penyewa.php");
        exit;

    }

} else {

    echo "Username atau password salah!";

}
?>