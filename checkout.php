<?php
include 'includes/config.php';

// 1. Validasi Keranjang
if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    header("Location: index.php");
    exit();
}

// 2. Hitung Total Belanja
$total_final = 0;
foreach ($_SESSION['keranjang'] as $id => $jumlah) {
    $id_safe = mysqli_real_escape_string($conn, $id);
    $res = mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk = '$id_safe'");
    if ($res && $p = mysqli_fetch_assoc($res)) {
        $total_final += ($p['harga'] * $jumlah);
    }
}

// 3. Proses Checkout
if (isset($_POST['konfirmasi'])) {
    $tgl = date('Y-m-d H:i:s');
    
    // Generate ID Transaksi Otomatis (TRS001...)
    $query_id = mysqli_query($conn, "SELECT id_pesanan FROM pesanan ORDER BY id_pesanan DESC LIMIT 1");
    if (mysqli_num_rows($query_id) > 0) {
        $data_id = mysqli_fetch_assoc($query_id);
        $last_id = $data_id['id_pesanan'];
        $number  = (int)substr($last_id, 3); 
        $new_id_pesanan = "TRS" . str_pad($number + 1, 3, "0", STR_PAD_LEFT);
    } else {
        $new_id_pesanan = "TRS001";
    }

    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

    // QUERY DIPERBAIKI: Menggunakan 'tgl_pesanan' sesuai screenshot kamu
    // Kita isi kolom id_pesanan, tgl_pesanan, dan total_harga saja.
    $query_pesanan = "INSERT INTO pesanan (id_pesanan, tgl_pesanan, total_harga, status) 
                      VALUES ('$new_id_pesanan', '$tgl', '$total_final', 'Selesai')";
    
    if (mysqli_query($conn, $query_pesanan)) {
        
        foreach ($_SESSION['keranjang'] as $id_produk => $qty) {
            $id_p_safe = mysqli_real_escape_string($conn, $id_produk);
            
            // Ambil data produk
            $q_prod = mysqli_query($conn, "SELECT harga, stok FROM produk WHERE id_produk = '$id_p_safe'");
            $d_prod = mysqli_fetch_assoc($q_prod);
            $harga_satuan = $d_prod['harga'];
            $stok_sekarang = $d_prod['stok'];

            // Simpan ke detail_pesanan
            mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan) 
                                VALUES ('$new_id_pesanan', '$id_p_safe', '$qty', '$harga_satuan')");

            // Update Stok
            $stok_baru = $stok_sekarang - $qty;
            mysqli_query($conn, "UPDATE produk SET stok = '$stok_baru' WHERE id_produk = '$id_p_safe'");
        }

        unset($_SESSION['keranjang']);
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
        
        echo "<script>alert('Berhasil! ID Transaksi: $new_id_pesanan'); window.location='index.php';</script>";
        exit();
    } else {
        die("Gagal Simpan Database: " . mysqli_error($conn));
    }
}

include 'layout/header.php';
?>

<div style="max-width: 500px; margin: 60px auto; padding: 30px; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; font-family: sans-serif;">
    <h3 style="color: #64748b;">Ringkasan Pembayaran</h3>
    <h1 style="color: #2563eb; font-size: 42px; margin: 15px 0;">Rp <?= number_format($total_final, 0, ',', '.') ?></h1>
    
    <form method="POST" style="margin-top: 30px;">
        <button type="submit" name="konfirmasi" style="width: 100%; background: #22c55e; color: white; border: none; padding: 18px; border-radius: 12px; font-weight: bold; cursor: pointer; font-size: 16px;">
            Bayar Sekarang & Potong Stok
        </button>
    </form>
    <a href="keranjang.php" style="display: block; margin-top: 20px; color: #94a3b8; text-decoration: none;">Kembali ke Keranjang</a>
</div>

<?php include 'layout/footer.php'; ?>