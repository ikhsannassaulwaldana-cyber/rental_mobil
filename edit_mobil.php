<?php
include 'koneksi.php';

 $id = $_GET['id'];
 $data = mysqli_query($conn, "SELECT * FROM mobil WHERE id_mobil='$id'");
 $d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $nama_mobil = $_POST['nama_mobil'];
    $jumlah     = $_POST['jumlah'];
    $kondisi    = $_POST['kondisi'];
    $harga_sewa = $_POST['harga_sewa'];

    $update = mysqli_query($conn, "UPDATE mobil SET
        nama_mobil='$nama_mobil',
        jumlah='$jumlah',
        kondisi='$kondisi',
        harga_sewa='$harga_sewa'
        WHERE id_mobil='$id'");

    if($update){
        header("Location: admin.php");
    } else {
        echo "<script>alert('Data gagal diupdate');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mobil</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0b0b0b;
            color: #f3f1ee;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Blob background */
        body::before {
            content: '';
            position: fixed;
            top: 20%;
            left: -5%;
            width: 300px;
            height: 300px;
            background: rgba(156, 220, 170, 0.15);
            border-radius: 50%;
            filter: blur(120px);
            pointer-events: none;
        }

        .card {
            background: #2b2b2b;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            position: relative;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 32px;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            background: rgba(156, 220, 170, 0.12);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .card-header h2 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .card-header p {
            font-size: 13px;
            color: rgba(243,241,238,0.4);
            margin-top: 2px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(243,241,238,0.5);
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            color: #f3f1ee;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #9cdcaa;
            box-shadow: 0 0 0 3px rgba(156, 220, 170, 0.12);
            background: rgba(255,255,255,0.06);
        }

        .form-group select option {
            background: #2b2b2b;
            color: #f3f1ee;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(243,241,238,0.4);
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 24px;
            transition: color 0.3s;
        }

        .btn-back:hover {
            color: #9cdcaa;
        }

        .btn-update {
            width: 100%;
            padding: 14px;
            background: #9cdcaa;
            color: #0b0b0b;
            border: none;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
        }

        .btn-update:hover {
            background: #7cc994;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(156, 220, 170, 0.2);
        }

        .btn-update:active {
            transform: translateY(0);
        }

        /* Badge ID */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            background: rgba(156, 220, 170, 0.1);
            color: #9cdcaa;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        /* Divider */
        .divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 24px 0;
        }

        @media (max-width: 500px) {
            .card { padding: 28px 20px; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="card">

    <a href="admin.php" class="btn-back">← Kembali</a>

    <div class="card-header">
        <div class="card-icon">🚗</div>
        <div>
            <h2>Edit Mobil</h2>
            <p>ID: <span class="badge"><?php echo $id; ?></span></p>
        </div>
    </div>

    <form method="POST">

        <div class="form-group">
            <label>Nama Mobil</label>
            <input type="text" name="nama_mobil" value="<?php echo $d['nama_mobil']; ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" value="<?php echo $d['jumlah']; ?>" min="0" required>
            </div>
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi" required>
                    <option value="bagus" <?php if($d['kondisi']=='bagus') echo 'selected'; ?>>Bagus</option>
                    <option value="sedang" <?php if($d['kondisi']=='sedang') echo 'selected'; ?>>Sedang</option>
                    <option value="rusak" <?php if($d['kondisi']=='rusak') echo 'selected'; ?>>Rusak</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Harga Sewa (Rp)</label>
            <input type="number" name="harga_sewa" value="<?php echo $d['harga_sewa']; ?>" min="0" required>
        </div>

        <div class="divider"></div>

        <button type="submit" name="update" class="btn-update">Update</button>

    </form>
</div>

</body>
</html>