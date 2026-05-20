<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama_mobil = $_POST['nama_mobil'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $harga_sewa = $_POST['harga_sewa'];

    $stmt = mysqli_prepare($conn, "INSERT INTO mobil (nama_mobil, jumlah, kondisi, harga_sewa) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "siss", $nama_mobil, $jumlah, $kondisi, $harga_sewa);
    mysqli_stmt_execute($stmt);

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mobil</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 520px;
            background: rgba(255,255,255,0.96);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 24px 28px;
        }

        .card-header h2 {
            font-size: 24px;
            margin-bottom: 6px;
        }

        .card-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .card-body {
            padding: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
            transition: 0.3s ease;
            font-size: 15px;
            background: #f8fafc;
        }

        input:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s ease;
            margin-top: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.35);
        }

        @media (max-width: 480px) {
            .card-header, .card-body {
                padding-left: 20px;
                padding-right: 20px;
            }

            .card-header h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>Tambah Data Mobil</h2>
        <p>Isi form berikut untuk menambahkan mobil baru.</p>
    </div>

    <div class="card-body">
        <form action="" method="POST">
            <div class="form-group">
                <label for="nama_mobil">Nama Mobil</label>
                <input type="text" id="nama_mobil" name="nama_mobil" placeholder="Contoh: Avanza" required>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" placeholder="Contoh: 3" required>
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi</label>
                <input type="text" id="kondisi" name="kondisi" placeholder="Contoh: Baik" required>
            </div>

            <div class="form-group">
                <label for="harga_sewa">Harga Sewa</label>
                <input type="number" id="harga_sewa" name="harga_sewa" placeholder="Contoh: 250000" required>
            </div>

            <button type="submit" name="submit" class="btn">Simpan Data</button>
        </form>
    </div>
</div>

</body>
</html>