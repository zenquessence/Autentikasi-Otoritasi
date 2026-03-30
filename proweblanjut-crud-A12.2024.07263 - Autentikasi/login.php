<?php
session_start();

// Jika sudah login, redirect ke index.php
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

require_once 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek kredensial ke database (menggunakan password plain text sesuai requirement)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$username, $password]);
    $user = $stmt->fetch();

    if ($user) {
        // Jika valid, set session dan redirect
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Peminjaman Kamera</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-wrapper {
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            background-color: #f4f7f6;
        }
        .login-container {
            max-width: 400px; 
            width: 100%; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            border-radius: 8px; 
            padding: 30px; 
            background: white;
        }
    </style>
</head>
<body class="login-wrapper">
    <div class="login-container">
        <h1 style="text-align: center; margin-bottom: 25px;">Login Sistem</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="username" style="display: block; margin-bottom: 8px; font-weight: 600;">Username</label>
                <input type="text" id="username" name="username" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;" required autofocus>
            </div>
            
            <div class="form-group" style="margin-bottom: 25px;">
                <label for="password" style="display: block; margin-bottom: 8px; font-weight: 600;">Password</label>
                <input type="password" id="password" name="password" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; background-color: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: 600;">Login</button>
        </form>
    </div>
</body>
</html>
