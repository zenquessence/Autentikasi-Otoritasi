<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';

// Pastikan parameter id tersedia di URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        // Ambil info foto terlebih dahulu untuk menghapus file jadinya
        $stmt = $pdo->prepare("SELECT foto_jaminan FROM transaksi WHERE id_transaksi = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        
        if ($row) {
            $foto = $row['foto_jaminan'];
            
            // Hapus row transaksi dari database
            $deleteStmt = $pdo->prepare("DELETE FROM transaksi WHERE id_transaksi = ?");
            if ($deleteStmt->execute([$id])) {
                
                // Hapus file fisik di folder uploads jika ada
                if (!empty($foto) && file_exists('uploads/' . $foto)) {
                    unlink('uploads/' . $foto);
                }
                
                echo "<script>alert('Data transaksi dan foto jaminan berhasil dihapus!'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Gagal menghapus data dari database.'); window.location.href='index.php';</script>";
            }
        } else {
            echo "<script>alert('Error: Data transaksi tidam ditemukan.'); window.location.href='index.php';</script>";
        }
        
    } catch (PDOException $e) {
        // Handle constraint failures or other PDO issues
        echo "<script>alert('Error fatal: " . addslashes($e->getMessage()) . "'); window.location.href='index.php';</script>";
    }
} else {
    // Redirect logis kalau id tidak ada
    header('Location: index.php');
}
?>
