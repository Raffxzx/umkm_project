<?php
include 'includes/config.php';
if (isset($_SESSION['user'])) { header("Location: index.php"); exit(); }

$error = "";
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Login Sederhana (Username: admin, Pass: 123)
    if ($user == "admin" && $pass == "123") {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | UMKM Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f1f5f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 380px; border: 1px solid #e2e8f0; }
        .header h1 { color: #1e293b; font-size: 22px; margin-bottom: 5px; text-align: center; }
        .header p { color: #64748b; font-size: 14px; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #475569; }
        .form-group input { width: 100%; padding: 12px; border: 1.5px solid #e2e8f0; border-radius: 10px; outline: none; transition: 0.2s; }
        .form-group input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .btn-login { width: 100%; background: #2563eb; color: white; padding: 12px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: 0.3s; }
        .btn-login:hover { background: #1d4ed8; transform: translateY(-1px); }
        .error { color: #ef4444; font-size: 12px; text-align: center; margin-bottom: 15px; background: #fef2f2; padding: 8px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <h1>UMKM Digital</h1>
            <p>Kelola bisnis Anda lebih mudah</p>
        </div>
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="admin" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="123" required>
            </div>
            <button type="submit" name="login" class="btn-login">Login Sekarang</button>
        </form>
    </div>
</body>
</html>