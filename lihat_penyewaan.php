<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0b0b0b;
            color: #f3f1ee;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container { max-width: 720px; margin: 0 auto; }

        h2 { font-size: 22px; font-weight: 700; margin-bottom: 24px; }

        a.btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: #9cdcaa;
            text-decoration: none;
            font-size: 13px;
        }
        a.btn-back:hover { text-decoration: underline; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #2b2b2b;
            border-radius: 14px;
            overflow: hidden;
        }
        th {
            text-align: left;
            padding: 14px 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(243,241,238,0.4);
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        td {
            padding: 14px 20px;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: rgba(156,220,170,0.05); }
    </style>
</head>
<body>

<div class="container">
    <a href="admin.php" class="btn-back">← Kembali</a>
    <h2>Data Penyewaan</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ID User</th>
                <th>ID Mobil</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM penyewaan ORDER BY id_sewa DESC");
            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $d['id_sewa']; ?></td>
                <td><?php echo $d['id_user']; ?></td>
                <td><?php echo $d['id_mobil']; ?></td>
                <td><?php echo date('d M Y', strtotime($d['tanggal_sewa'])); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>