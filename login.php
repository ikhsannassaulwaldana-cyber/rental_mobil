<?php
session_start();
include 'koneksi.php';

/* PROSES LOGIN */
if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM user 
         WHERE username='$username'
         AND password='$password'"
    );

    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['level']   = $data['level'];

        // LOGIN ADMIN
        if($data['level'] == 'admin'){

            header("Location: admin.php");
            exit;

        }

        // LOGIN PENYEWA
        else if($data['level'] == 'penyewa'){

            header("Location: dashboard_penyewa.php");
            exit;

        }

    }else{

        header("Location: login.php?error=1");
        exit;

    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Rental Mobil</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg:#0F1117;
            --surface:#1A1D27;
            --border:#2A2D3A;
            --text:#F0F0F5;
            --muted:#6B6E80;
            --accent:#3B6EF5;
            --accent2:#2954D0;
        }

        body{
            font-family:'DM Sans',sans-serif;
            min-height:100vh;
            background:var(--bg);
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            position:relative;
        }

        .bg-glow{
            position:absolute;
            width:500px;
            height:500px;
            border-radius:50%;
            background:radial-gradient(circle, rgba(59,110,245,.12) 0%, transparent 70%);
            top:-100px;
            right:-100px;
        }

        .wrapper{
            position:relative;
            z-index:2;
            width:100%;
            max-width:420px;
            padding:20px;
        }

        .brand{
            text-align:center;
            margin-bottom:25px;
        }

        .brand-icon{
            width:60px;
            height:60px;
            margin:auto;
            border-radius:16px;
            background:linear-gradient(135deg,var(--accent),var(--accent2));
            display:flex;
            align-items:center;
            justify-content:center;
            margin-bottom:15px;
        }

        .brand h1{
            color:var(--text);
            font-size:24px;
        }

        .brand p{
            color:var(--muted);
            font-size:13px;
            margin-top:5px;
        }

        .card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:18px;
            padding:32px;
        }

        .error-msg{
            background:rgba(220,53,69,.12);
            border:1px solid rgba(220,53,69,.25);
            color:#ff6b7a;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
            font-size:13px;
        }

        .field{
            margin-bottom:18px;
        }

        label{
            display:block;
            color:var(--muted);
            font-size:12px;
            margin-bottom:8px;
            font-weight:600;
        }

        .input-wrap{
            position:relative;
        }

        .input-icon{
            position:absolute;
            left:14px;
            top:50%;
            transform:translateY(-50%);
            color:var(--muted);
        }

        input{
            width:100%;
            padding:13px 14px 13px 42px;
            border-radius:10px;
            border:1px solid var(--border);
            background:var(--bg);
            color:var(--text);
            outline:none;
            font-size:14px;
        }

        input:focus{
            border-color:var(--accent);
        }

        .toggle-pw{
            position:absolute;
            right:12px;
            top:50%;
            transform:translateY(-50%);
            background:none;
            border:none;
            color:var(--muted);
            cursor:pointer;
        }

        .btn-login{
            width:100%;
            border:none;
            padding:14px;
            border-radius:10px;
            background:linear-gradient(135deg,var(--accent),var(--accent2));
            color:white;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            margin-top:10px;
        }

        .btn-login:hover{
            opacity:.9;
        }

        .footer{
            text-align:center;
            color:#2A2D3A;
            margin-top:18px;
            font-size:12px;
        }
    </style>
</head>
<body>

<div class="bg-glow"></div>

<div class="wrapper">

    <div class="brand">

        <div class="brand-icon">
            🚗
        </div>

        <h1>Rental Mobil</h1>
        <p>Login Admin & Penyewa</p>

    </div>

    <div class="card">

        <?php if(isset($_GET['error'])){ ?>
            <div class="error-msg">
                Username atau password salah!
            </div>
        <?php } ?>

        <form method="POST">

            <div class="field">

                <label>Username</label>

                <div class="input-wrap">

                    <span class="input-icon">👤</span>

                    <input type="text"
                           name="username"
                           placeholder="Masukkan username"
                           required>

                </div>
            </div>

            <div class="field">

                <label>Password</label>

                <div class="input-wrap">

                    <span class="input-icon">🔒</span>

                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Masukkan password"
                           required>

                    <button type="button"
                            class="toggle-pw"
                            onclick="togglePw()">
                        👁
                    </button>

                </div>
            </div>

            <button type="submit"
                    name="login"
                    class="btn-login">
                Masuk
            </button>

        </form>

    </div>

    <div class="footer">
        Rental Mobil &copy; <?= date('Y') ?>
    </div>

</div>

<script>
function togglePw(){

    const input = document.getElementById('password');

    if(input.type === 'password'){
        input.type = 'text';
    }else{
        input.type = 'password';
    }
}
</script>

</body>
</html>