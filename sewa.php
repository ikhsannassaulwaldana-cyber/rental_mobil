<?php
session_start();
include 'koneksi.php';

/* CEK LOGIN */
if(!isset($_SESSION['level'])){
    header("Location: login.php");
    exit;
}

/* KHUSUS PENYEWA */
if($_SESSION['level'] != 'penyewa'){
    header("Location: admin.php");
    exit;
}

/* AMBIL ID MOBIL */
$id_mobil = $_GET['id'];

/* DATA MOBIL */
$mobil = mysqli_query($conn,
"SELECT * FROM mobil WHERE id_mobil='$id_mobil'");

$d = mysqli_fetch_assoc($mobil);

/* PROSES SEWA */
if(isset($_POST['sewa'])){

    $id_user      = $_SESSION['id_user'];
    $jumlah_sewa  = $_POST['jumlah_sewa'];
    $tanggal_sewa = date('Y-m-d');

    /* CEK STOK */
    if($jumlah_sewa > $d['jumlah']){

        echo "
        <script>
            alert('Stok mobil tidak cukup!');
            window.location='dashboard_penyewa.php';
        </script>
        ";

    }else{

        /* SIMPAN PENYEWAAN */
        mysqli_query($conn,
        "INSERT INTO penyewaan
        (id_user,id_mobil,jumlah_sewa,tanggal_sewa)
        VALUES
        ('$id_user','$id_mobil','$jumlah_sewa','$tanggal_sewa')");

        /* KURANGI STOK */
        mysqli_query($conn,
        "UPDATE mobil
         SET jumlah = jumlah - '$jumlah_sewa'
         WHERE id_mobil='$id_mobil'");

        echo "
        <script>
            alert('Mobil berhasil disewa!');
            window.location='dashboard_penyewa.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sewa Mobil</title>
</head>
<body>

<h2>Sewa Mobil</h2>

<table border="1" cellpadding="10">

<tr>
    <td>Nama Mobil</td>
    <td><?= $d['nama_mobil']; ?></td>
</tr>

<tr>
    <td>Harga Sewa</td>
    <td>Rp <?= number_format($d['harga_sewa']); ?></td>
</tr>

<tr>
    <td>Stok</td>
    <td><?= $d['jumlah']; ?></td>
</tr>

</table>

<br>

<form method="POST">

    Jumlah Sewa <br>
    <input type="number"
           name="jumlah_sewa"
           min="1"
           max="<?= $d['jumlah']; ?>"
           required>

    <br><br>

    <button type="submit" name="sewa">
        Sewa Sekarang
    </button>

</form>

<br>

<a href="dashboard_penyewa.php">
    Kembali
</a>

</body>
</html>