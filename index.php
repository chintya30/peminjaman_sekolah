<?php 
include 'config.php';
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Peminjaman Alat</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        /* Header Gradien Modern */
        .header {
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            color: white;
            padding: 50px 20px; /* Padding lebih besar agar lega */
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* Styling Teks Sapaan */
        .user-greeting {
            font-size: 24px;
            font-weight: 300;
            margin-bottom: 5px;
            opacity: 0.9;
        }

        /* Nama User yang Besar dan Gagah */
        .user-name-display {
            font-size: 48px; 
            font-weight: 800;
            text-transform: capitalize;
            margin: 0;
            text-shadow: 2px 4px 6px rgba(0,0,0,0.2);
            letter-spacing: 1px;
        }

        /* Badge Role yang Diperbesar */
        .role-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 6px 20px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
            border: 2px solid white;
            margin-top: 15px;
            letter-spacing: 2px;
        }

        /* Tombol Logout Keren */
        .btn-logout {
            display: inline-block;
            margin-top: 30px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            border: 2px solid white;
            padding: 10px 25px;
            border-radius: 10px;
            transition: 0.3s;
            background: transparent;
        }

        .btn-logout:hover {
            background: white;
            color: #9b59b6;
            transform: translateY(-2px);
        }

        /* Container & Card Konten */
        .container {
            max-width: 1100px;
            margin: -40px auto 40px; 
            padding: 0 20px;
        }

        .main-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        /* Global Table Styling agar file include otomatis rapi */
        table { 
            border-collapse: collapse; 
            width: 100%; 
            margin-top: 20px; 
        }
        
        th { 
            background-color: #f8f9fa; 
            color: #333; 
            font-weight: 600;
            padding: 15px; 
            text-align: left; 
            border-bottom: 3px solid #eee;
        }
        
        td { 
            padding: 15px; 
            border-bottom: 1px solid #eee;
            color: #555;
        }

        tr:hover { background-color: #f9f9f9; }

        .btn-pinjam { 
            background: linear-gradient(to right, #71b7e6, #9b59b6); 
            color: white !important; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-pinjam:hover {
            opacity: 0.9;
            box-shadow: 0 4px 10px rgba(155, 89, 182, 0.3);
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="user-greeting">Selamat Datang,</div>
        <h1 class="user-name-display"><?= $_SESSION['username']; ?></h1>
        <div class="role-badge"><?= $_SESSION['role']; ?></div>
        <br>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">🚪LOGOUT </a>
    </div>

    <div class="container">
        <div class="main-card">
            <?php 
            if ($_SESSION['role'] == 'admin') include 'admin_page.php';
            elseif ($_SESSION['role'] == 'customer') include 'customer_page.php';
            elseif ($_SESSION['role'] == 'peminjam') include 'peminjam_page.php';
            ?>
        </div>
    </div>

</body>
</html>
