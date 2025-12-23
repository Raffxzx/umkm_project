<?php
include 'includes/config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// 1. LOGIKA TAMBAH KE KERANJANG
if (isset($_GET['beli'])) {
    $id = mysqli_real_escape_string($conn, $_GET['beli']);
    // Cek apakah produk sudah ada di keranjang
    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id]++;
    } else {
        $_SESSION['keranjang'][$id] = 1;
    }
    header("Location: keranjang.php");
    exit();
}

// 2. LOGIKA HAPUS DARI KERANJANG
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id]);
    header("Location: keranjang.php");
    exit();
}

include 'layout/header.php';
?>

<style>
    .cart-container { max-width: 900px; margin: 40px auto; padding: 20px; background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    .cart-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .cart-table th { text-align: left; padding: 15px; border-bottom: 2px solid #f1f5f9; color: #64748b; font-size: 14px; }
    .cart-table td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; }
    .product-info { display: flex; align-items: center; gap: 15px; }
    .product-img { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; }
    .qty-badge { background: #f1f5f9; padding: 5px 12px; border-radius: 8px; font-weight: 600; }
    .total-section { margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 15px; display: flex; justify-content: space-between; align-items: center; }
    .btn-checkout { background: #2563eb; color: white; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: 700; transition: 0.3s; }
    .btn-checkout:hover { background: #1d4ed8; transform: translateY(-2px); }
</style>

<div class="cart-container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>🛒 Keranjang Belanja</h2>
        <a href="index.php" style="text-decoration: none; color: #2563eb; font-size: 14px; font-weight: 600;">+ Tambah Produk Lagi</a>
    </div>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_belanja = 0;
            if (!empty($_SESSION['keranjang'])):
                foreach ($_SESSION['keranjang'] as $id => $jumlah):
                    // Query diperbaiki sesuai database kamu: id_produk
                    $res = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id'");
                    if ($res && mysqli_num_rows($res) > 0):
                        $p = mysqli_fetch_assoc($res);
                        $subtotal = $p['harga'] * $jumlah;
                        $total_belanja += $subtotal;
            ?>
            <tr>
                <td>
                    <div class="product-info">
                        <img src="uploads/<?= $p['foto'] ?>" class="product-img" onerror="this.src='https://via.placeholder.com/100'">
                        <div>
                            <div style="font-weight: 700; color: #1e293b;"><?= $p['nama_produk'] ?></div>
                            <small style="color: #94a3b8;"><?= $p['id_produk'] ?></small>
                        </div>
                    </div>
                </td>
                <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                <td><span class="qty-badge"><?= $jumlah ?></span></td>
                <td style="font-weight: 700; color: #2563eb;">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                <td>
                    <a href="keranjang.php?hapus=<?= $id ?>" style="color: #ef4444; text-decoration: none; font-size: 18px;">🗑️</a>
                </td>
            </tr>
            <?php 
                    endif;
                endforeach; 
            else:
            ?>
            <tr>
                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 40px;">Keranjang masih kosong.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if ($total_belanja > 0): ?>
    <div class="total-section">
        <div>
            <div style="color: #64748b; font-size: 14px;">Total yang harus dibayar:</div>
            <div style="font-size: 24px; font-weight: 800; color: #1e293b;">Rp <?= number_format($total_belanja, 0, ',', '.') ?></div>
        </div>
        <a href="checkout.php" class="btn-checkout">Proses Checkout →</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'layout/footer.php'; ?>