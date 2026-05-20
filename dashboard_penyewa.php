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

$data = mysqli_query($conn, "SELECT * FROM mobil");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penyewa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins',sans-serif;
            background:#0b0b0b;
            color:#f3f1ee;
            min-height:100vh;
            padding:40px 20px;
        }

        .container{
            max-width:900px;
            margin:auto;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
        }

        h2{
            font-size:24px;
            font-weight:700;
        }

        .welcome{
            font-size:14px;
            color:rgba(255,255,255,.7);
            margin-top:5px;
        }

        .btn-logout{
            padding:10px 18px;
            background:#ef4444;
            color:white;
            text-decoration:none;
            border-radius:10px;
            font-size:13px;
            font-weight:600;
        }

        .btn-logout:hover{
            opacity:.85;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:#2b2b2b;
            border-radius:14px;
            overflow:hidden;
        }

        th{
            text-align:left;
            padding:14px 18px;
            font-size:11px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:rgba(243,241,238,.4);
            background:rgba(255,255,255,.03);
            border-bottom:1px solid rgba(255,255,255,.06);
        }

        td{
            padding:14px 18px;
            font-size:14px;
            border-bottom:1px solid rgba(255,255,255,.04);
        }

        tr:last-child td{
            border-bottom:none;
        }

        tbody tr:hover{
            background:rgba(156,220,170,.05);
        }

        .badge-kondisi{
            display:inline-block;
            padding:3px 10px;
            border-radius:20px;
            font-size:12px;
            font-weight:600;
        }

        .badge-bagus{
            background:rgba(156,220,170,.15);
            color:#9cdcaa;
        }

        .badge-sedang{
            background:rgba(250,204,21,.15);
            color:#facc15;
        }

        .badge-rusak{
            background:rgba(239,68,68,.15);
            color:#ef4444;
        }

        .btn-sewa{
            display:inline-block;
            padding:6px 16px;
            background:#9cdcaa;
            color:#0b0b0b;
            border-radius:8px;
            font-size:12px;
            font-weight:600;
            text-decoration:none;
            transition:.2s;
        }

        .btn-sewa:hover{
            background:#7cc994;
        }

        .stok-habis{
            font-size:12px;
            color:rgba(243,241,238,.25);
        }

        .harga{
            font-weight:600;
            color:#9cdcaa;
        }

        @media(max-width:640px){

            .container{
                overflow-x:auto;
            }

            table{
                min-width:700px;
            }

            .topbar{
                flex-direction:column;
                align-items:flex-start;
                gap:15px;
            }
        }

    </style>
</head>
<body>

<div class="container">

    <div class="topbar">

        <div>
            <h2>Dashboard Penyewa</h2>

            <div class="welcome">
                Selamat datang,
                <b><?= $_SESSION['nama']; ?></b>
            </div>
        </div>

        <a href="logout.php" class="btn-logout">
            Logout
        </a>

    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Mobil</th>
                <th>Merk</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Harga Sewa</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php while($d = mysqli_fetch_array($data)) { ?>

            <tr>

                <td><?= $d['id_mobil']; ?></td>

                <td><?= $d['nama_mobil']; ?></td>

                <td><?= $d['merk']; ?></td>

                <td><?= $d['jumlah']; ?></td>

                <td>

                    <?php
                    $k = strtolower($d['kondisi']);

                    $cls = ($k == 'bagus')
                        ? 'badge-bagus'
                        : (($k == 'sedang')
                        ? 'badge-sedang'
                        : 'badge-rusak');
                    ?>

                    <span class="badge-kondisi <?= $cls; ?>">
                        <?= $d['kondisi']; ?>
                    </span>

                </td>

                <td class="harga">
                    Rp <?= number_format($d['harga_sewa'],0,',','.'); ?>
                </td>

                <td>

                    <?php if($d['jumlah'] > 0) { ?>

                        <a href="sewa.php?id=<?= $d['id_mobil']; ?>"
                           class="btn-sewa">
                            Sewa
                        </a>

                    <?php } else { ?>

                        <span class="stok-habis">
                            Stok Habis
                        </span>

                    <?php } ?>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>