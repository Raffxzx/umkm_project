<?php
include 'includes/config.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil nama foto
    $query_cek = mysqli_query($conn, "SELECT foto FROM produk WHERE id_produk = '$id'");
    $data = mysqli_fetch_assoc($query_cek);
    
    // 2. Hapus file fisik jika ada
    if ($data && !empty($data['foto'])) {
        @unlink("uploads/" . $data['foto']);
    }

    // 3. Matikan pengecekan Foreign Key sementara
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

    // 4. Hapus data produk
    $delete = mysqli_query($conn, "DELETE FROM produk WHERE id_produk = '$id'");

    // 5. Aktifkan kembali pengecekan Foreign Key
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    
    if ($delete) {
        header("Location: index.php?status=terhapus");
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
}
exit();
?>