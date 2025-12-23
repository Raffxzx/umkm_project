<?php 
include 'includes/config.php';

// Proteksi Halaman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// 1. LOGIKA TAMBAH PRODUK DENGAN AUTO-ID
if (isset($_POST['add'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    
    // Generate ID Otomatis (PRD001, PRD002...)
    $query_id = mysqli_query($conn, "SELECT id_produk FROM produk ORDER BY id_produk DESC LIMIT 1");
    if (mysqli_num_rows($query_id) > 0) {
        $data_id = mysqli_fetch_assoc($query_id);
        $last_id = $data_id['id_produk']; // Ambil PRD001
        $number  = (int)substr($last_id, 3); // Ambil angka 001
        $new_id  = "PRD" . str_pad($number + 1, 3, "0", STR_PAD_LEFT);
    } else {
        $new_id = "PRD001";
    }

    // Penanganan Foto
    $foto_name = $_FILES['foto']['name'];
    $target_dir = "uploads/";
    $nama_file_db = ""; 

    if (!empty($foto_name)) {
        $nama_file_db = time() . "_" . $foto_name;
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir . $nama_file_db);
    }

    // Query INSERT (Pastikan kolom sesuai: id_produk, nama_produk, harga, stok, foto)
    $query = "INSERT INTO produk (id_produk, nama_produk, harga, stok, foto) 
              VALUES ('$new_id', '$nama', '$harga', '$stok', '$nama_file_db')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=success");
        exit();
    } else {
        die("Gagal Simpan: " . mysqli_error($conn));
    }
}

include 'layout/header.php';
?>

<style>
    :root { --primary: #2563eb; --bg: #f8fafc; }
    body { background-color: var(--bg); font-family: 'Inter', sans-serif; }
    .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
    .card-form { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 40px; }
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; align-items: flex-end; }
    .input-control { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; }
    .btn-primary { background: var(--primary); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer; }
    
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
    .product-card { background: white; border-radius: 15px; overflow: hidden; border: 1px solid #eef2f6; transition: 0.3s; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .product-img { width: 100%; height: 200px; object-fit: cover; background: #f1f5f9; }
    .card-body { padding: 20px; }
    .price { font-size: 20px; font-weight: 700; color: var(--primary); margin: 10px 0; }
</style>

<div class="container">
    <h2 style="margin-bottom: 20px;">Manajemen Produk UMKM</h2>

    <div class="card-form">
        <form method="POST" enctype="multipart/form-data" class="form-grid">
            <div>
                <label style="font-size: 12px; font-weight: 600;">Nama Produk</label>
                <input type="text" name="nama" class="input-control" required>
            </div>
            <div>
                <label style="font-size: 12px; font-weight: 600;">Harga (Rp)</label>
                <input type="number" name="harga" class="input-control" required>
            </div>
            <div>
                <label style="font-size: 12px; font-weight: 600;">Stok</label>
                <input type="number" name="stok" class="input-control" required>
            </div>
            <div>
                <label style="font-size: 12px; font-weight: 600;">Foto Produk</label>
                <input type="file" name="foto" class="input-control" required>
            </div>
            <button type="submit" name="add" class="btn-primary">Simpan Produk</button>
        </form>
    </div>

    <div class="product-grid">
        <?php 
        $res = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk DESC");
        while($p = mysqli_fetch_assoc($res)): 
            $img = (!empty($p['foto']) && file_exists("uploads/".$p['foto'])) ? "uploads/".$p['foto'] : "https://via.placeholder.com/300x200?text=No+Image";
        ?>
        <div class="product-card">
            <img src="<?= $img ?>" class="product-img">
            <div class="card-body">
                <small style="color: #64748b; font-weight: 600;"><?= $p['id_produk'] ?> | Stok: <?= $p['stok'] ?></small>
                <h3 style="margin: 5px 0;"><?= $p['nama_produk'] ?></h3>
                <p class="price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <a href="keranjang.php?beli=<?= $p['id_produk'] ?>" style="flex: 3; text-align: center; background: #eff6ff; color: var(--primary); text-decoration: none; padding: 10px; border-radius: 8px; font-weight: 600;">Beli</a>
                    <a href="hapus_produk.php?id=<?= $p['id_produk'] ?>" onclick="return confirm('Hapus produk ini?')" style="flex: 1; text-align: center; background: #fff1f2; color: #ef4444; padding: 10px; border-radius: 8px; text-decoration: none;">🗑️</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'layout/footer.php'; ?>