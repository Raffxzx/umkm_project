<!DOCTYPE html>
<html>
<head>
    <title>UMKM Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="logo">UMKM DIGITAL</a>
    <div>
        <a href="keranjang.php" style="margin-right:20px; text-decoration:none;">🛒 (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>
<div class="container">