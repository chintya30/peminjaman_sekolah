<?php
include 'config.php';

if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = mysqli_real_escape_string($conn, $_POST['password']);

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    
    if (mysqli_num_rows($q) > 0) {
        $data = mysqli_fetch_assoc($q);
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        
        echo "<script>alert('Berhasil Login sebagai " . $data['role'] . "'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal! Username atau Password salah.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Peminjaman Alat Sekolah</title>
    <style>
        /* Desain Background & Body */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #71b7e6, #9b59b6); /* Warna gradien biru ungu */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        /* Kotak Login */
        .login-container {
            background: #ffffff;
            width: 350px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h3 {
            color: #333;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Desain Input */
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box; /* Agar padding tidak merusak lebar */
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border: 1px solid #9b59b6;
            box-shadow: 0 0 8px rgba(155, 89, 182, 0.2);
        }

        /* Tombol Masuk */
        button {
            width: 100%;
            background: linear-gradient(to right, #71b7e6, #9b59b6);
            color: white;
            padding: 12px;
            margin: 20px 0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Tambahan teks kecil */
        .footer-text {
            font-size: 12px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h3>E-Inventory</h3>
        <p style="color: #666; font-size: 14px; margin-top: -20px; margin-bottom: 20px;">Sistem Peminjaman Alat Sekolah</p>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">LOGIN SEKARANG</button>
        </form>

        <div class="footer-text">
            &copy; 2024 Sarpras Management System
        </div>
    </div>

</body>
</html>