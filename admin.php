<?php
session_start();
include 'koneksi.php';

$total_mobil = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mobil"));
$bagus       = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mobil WHERE kondisi='bagus'"));
$rusak       = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mobil WHERE kondisi='rusak'"));
$penyewaan   = mysqli_query($conn, "SELECT * FROM penyewaan");
$total_sewa  = $penyewaan ? mysqli_num_rows($penyewaan) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Rental Mobil</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0F1117;
            --surface:   #1A1D27;
            --surface2:  #1F2233;
            --border:    #2A2D3A;
            --text:      #F0F0F5;
            --muted:     #6B6E80;
            --accent:    #3B6EF5;
            --accent2:   #2954D0;
            --green:     #22C55E;
            --green-bg:  rgba(34,197,94,.1);
            --red:       #F87171;
            --red-bg:    rgba(248,113,113,.1);
            --yellow:    #FBBF24;
            --yellow-bg: rgba(251,191,36,.1);
            --radius:    10px;
            --shadow:    0 4px 24px rgba(0,0,0,.3);
        }

        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 230px; height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            padding: 28px 0; z-index: 100;
        }
        .sidebar-logo { padding: 0 24px 28px; border-bottom: 1px solid var(--border); }
        .sidebar-logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(59,110,245,.3);
        }
        .sidebar-logo span { font-size: 16px; font-weight: 600; color: var(--text); display: block; }
        .sidebar-logo small { font-size: 11px; color: var(--muted); }
        .nav { padding: 20px 12px; flex: 1; }
        .nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: var(--muted); text-decoration: none;
            font-size: 13.5px; transition: all .15s; margin-bottom: 2px;
        }
        .nav a:hover { background: rgba(255,255,255,.04); color: var(--text); }
        .nav a.active { background: rgba(59,110,245,.12); color: var(--accent); font-weight: 500; }
        .sidebar-footer { padding: 16px 12px 0; border-top: 1px solid var(--border); }
        .sidebar-footer a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: var(--muted); text-decoration: none;
            font-size: 13px; transition: all .15s;
        }
        .sidebar-footer a:hover { color: var(--red); }

        /* MAIN */
        .main { margin-left: 230px; padding: 36px 40px; min-height: 100vh; }

        /* HEADER */
        .header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 28px;
            animation: fadeDown .4s ease both;
        }
        .header-title h1 { font-size: 22px; font-weight: 600; letter-spacing: -.4px; }
        .header-title p { font-size: 13px; color: var(--muted); margin-top: 2px; }
        .header-date {
            font-size: 12.5px; color: var(--muted);
            background: var(--surface); border: 1px solid var(--border);
            padding: 7px 14px; border-radius: 8px;
        }

        /* STATS */
        .stats {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;
            margin-bottom: 24px;
            animation: fadeUp .4s .05s ease both;
        }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 18px 20px;
        }
        .stat-icon {
            width: 34px; height: 34px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
        }
        .stat-icon.blue   { background: rgba(59,110,245,.15); color: var(--accent); }
        .stat-icon.green  { background: var(--green-bg);      color: var(--green); }
        .stat-icon.red    { background: var(--red-bg);        color: var(--red); }
        .stat-icon.yellow { background: var(--yellow-bg);     color: var(--yellow); }
        .stat-label { font-size: 11.5px; color: var(--muted); margin-bottom: 4px; }
        .stat-value { font-size: 28px; font-weight: 600; font-family: 'DM Mono', monospace; }

        /* CARD */
        .card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius); overflow: hidden;
            animation: fadeUp .4s .1s ease both;
        }
        .card-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 24px; border-bottom: 1px solid var(--border);
        }
        .card-header h2 { font-size: 15px; font-weight: 600; }
        .btn-tambah {
            display: flex; align-items: center; gap: 7px;
            padding: 8px 16px; border-radius: 8px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff; text-decoration: none;
            font-size: 13px; font-weight: 600;
            box-shadow: 0 2px 10px rgba(59,110,245,.3);
            transition: opacity .15s;
        }
        .btn-tambah:hover { opacity: .85; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: var(--surface2); padding: 11px 20px;
            text-align: left; font-size: 11.5px; font-weight: 600;
            color: var(--muted); text-transform: uppercase; letter-spacing: .5px;
            border-bottom: 1px solid var(--border);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(255,255,255,.02); }
        tbody td { padding: 13px 20px; font-size: 13.5px; vertical-align: middle; }
        .mono { font-family: 'DM Mono', monospace; font-size: 13px; }
        .text-muted { color: var(--muted); font-size: 12px; }

        .kondisi-chip {
            display: inline-flex; align-items: center;
            padding: 3px 10px; border-radius: 6px;
            font-size: 12px; font-weight: 500;
        }
        .kondisi-chip.bagus  { background: var(--green-bg);  color: var(--green); }
        .kondisi-chip.rusak  { background: var(--red-bg);    color: var(--red); }
        .kondisi-chip.sedang { background: var(--yellow-bg); color: var(--yellow); }

        .jumlah-chip {
            display: inline-flex; padding: 3px 10px; border-radius: 6px;
            font-size: 12.5px; font-weight: 500; font-family: 'DM Mono', monospace;
            background: rgba(255,255,255,.05); color: var(--text);
        }

        .aksi-wrap { display: flex; gap: 8px; }
        .btn-edit {
            padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 500;
            text-decoration: none; background: rgba(59,110,245,.1); color: var(--accent);
            border: 1px solid rgba(59,110,245,.2); transition: all .15s;
        }
        .btn-edit:hover { background: rgba(59,110,245,.2); }
        .btn-hapus {
            padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 500;
            text-decoration: none; background: var(--red-bg); color: var(--red);
            border: 1px solid rgba(248,113,113,.2); transition: all .15s;
        }
        .btn-hapus:hover { background: rgba(248,113,113,.2); }

        .btn-sewa{
    padding:5px 12px;
    border-radius:6px;
    font-size:12px;
    font-weight:500;
    text-decoration:none;
    background:rgba(34,197,94,.1);
    color:#22C55E;
    border:1px solid rgba(34,197,94,.2);
    transition:all .15s;
}

.btn-sewa:hover{
    background:rgba(34,197,94,.2);
}

.stok-habis{
    padding:5px 12px;
    border-radius:6px;
    font-size:12px;
    background:rgba(255,255,255,.05);
    color:#999;
}
        .empty-state { text-align: center; padding: 60px 24px; color: var(--muted); }
        .empty-state p { font-size: 14px; margin-top: 12px; }

        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
            <svg width="18" height="18" fill="none" stroke="white" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M5 17H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1l3-4h10l3 4h1a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2"/>
                <circle cx="7.5" cy="17.5" r="2.5"/><circle cx="16.5" cy="17.5" r="2.5"/>
                <line x1="10" y1="17" x2="14" y2="17"/>
            </svg>
        </div>
        <span>Rental Mobil</span>
        <small>Panel Admin</small>
    </div>
    <nav class="nav">
        <a href="admin.php" class="active">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a>
        <a href="tambah_mobil.php">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M5 17H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1l3-4h10l3 4h1a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="16.5" cy="17.5" r="2.5"/></svg>
            Tambah Mobil
        </a>
        <a href="lihat_penyewaan.php">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            Data Penyewaan
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Keluar
        </a>
    </div>
</aside>

<!-- MAIN -->
<main class="main">

    <div class="header">
        <div class="header-title">
            <h1>Dashboard Admin</h1>
            <p>Kelola data armada dan penyewaan mobil</p>
        </div>
        <div class="header-date" id="currentDate"></div>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M5 17H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1l3-4h10l3 4h1a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="16.5" cy="17.5" r="2.5"/></svg>
            </div>
            <div class="stat-label">Total Armada</div>
            <div class="stat-value"><?= $total_mobil ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="stat-label">Kondisi Bagus</div>
            <div class="stat-value"><?= $bagus ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div class="stat-label">Kondisi Rusak</div>
            <div class="stat-value"><?= $rusak ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div class="stat-label">Total Penyewaan</div>
            <div class="stat-value"><?= $total_sewa ?></div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-header">
            <h2>Data Armada Mobil</h2>
            <a href="tambah_mobil.php" class="btn-tambah">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Mobil
            </a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Mobil</th>
                    <th>Kondisi</th>
                    <th>Harga Sewa</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM mobil");
            if (mysqli_num_rows($data) === 0):
            ?>
                <tr><td colspan="6">
                    <div class="empty-state">
                        <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="opacity:.3"><path d="M5 17H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1l3-4h10l3 4h1a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="16.5" cy="17.5" r="2.5"/></svg>
                        <p>Belum ada data mobil.</p>
                    </div>
                </td></tr>
            <?php else: $no = 1; while ($d = mysqli_fetch_array($data)):
                $kondisi = strtolower($d['kondisi']);
                $chipClass = ($kondisi === 'bagus') ? 'bagus' : (($kondisi === 'rusak') ? 'rusak' : 'sedang');
            ?>
                <tr>
                    <td class="text-muted"><?= $no++ ?></td>
                    <td style="font-weight:500"><?= htmlspecialchars($d['nama_mobil']) ?></td>
                    <td><span class="kondisi-chip <?= $chipClass ?>"><?= htmlspecialchars($d['kondisi']) ?></span></td>
                    <td class="mono">Rp <?= number_format($d['harga_sewa'], 0, ',', '.') ?></td>
                    <td><span class="jumlah-chip"><?= $d['jumlah'] ?></span></td>
                   <td>
    <div class="aksi-wrap">

        <a href="edit_mobil.php?id=<?= $d['id_mobil'] ?>" class="btn-edit">
            Edit
        </a>

        <a href="hapus_mobil.php?id=<?= $d['id_mobil'] ?>" 
           class="btn-hapus"
           onclick="return confirm('Hapus mobil ini?')">
            Hapus
        </a>

        <?php if($d['jumlah'] > 0) { ?>

            <a href="sewa.php?id=<?= $d['id_mobil'] ?>" 
               class="btn-sewa"
               onclick="return confirm('Sewa mobil ini?')">
                Sewa
            </a>

        <?php } else { ?>

            <span class="stok-habis">Habis</span>

        <?php } ?>

    </div>
</td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>

</main>

<script>
    const d = new Date();
    document.getElementById('currentDate').textContent =
        d.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
</script>

</body>
</html>