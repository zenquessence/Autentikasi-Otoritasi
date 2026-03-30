<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';

// Cek parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// Ambil data dari database untuk ditampilkan di form
$stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
$stmt->execute([$id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    die("Error: Data transaksi dengan ID tersebut tidak ditemukan.");
}

// Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penyewa = $_POST['nama_penyewa'];
    $nik = $_POST['nik'];
    $no_hp = $_POST['no_hp'];
    $id_kamera = $_POST['id_kamera'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $biaya_sewa = $_POST['biaya_sewa'];
    
    // Default: gunakan nama file lama
    $foto_jaminan = $transaksi['foto_jaminan'];
    
    // Jika ada file foto baru diupload
    if (isset($_FILES['foto_jaminan']) && $_FILES['foto_jaminan']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $tmpName = $_FILES['foto_jaminan']['tmp_name'];
        $fileName = time() . '_' . basename($_FILES['foto_jaminan']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($tmpName, $targetPath)) {
            // Hapus file foto lama di folder uploads jika ada
            if (!empty($transaksi['foto_jaminan']) && file_exists($uploadDir . $transaksi['foto_jaminan'])) {
                unlink($uploadDir . $transaksi['foto_jaminan']);
            }
            // Update nama file baru ke database nantinya
            $foto_jaminan = $fileName;
        } else {
            $error = "Gagal mengupload file foto jaminan yang baru.";
        }
    }
    
    if (!isset($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE transaksi SET 
                nama_penyewa = ?, 
                nik = ?, 
                no_hp = ?, 
                id_kamera = ?, 
                tanggal_pinjam = ?, 
                tanggal_kembali = ?, 
                biaya_sewa = ?, 
                foto_jaminan = ? 
                WHERE id_transaksi = ?");
                
            $stmt->execute([
                $nama_penyewa, $nik, $no_hp, $id_kamera, 
                $tanggal_pinjam, $tanggal_kembali, $biaya_sewa, 
                $foto_jaminan, $id
            ]);
            
            echo "<script>alert('Data transaksi berhasil diperbarui!'); window.location.href='index.php';</script>";
            exit;
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan saat mengupdate data: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - Sistem Peminjaman Kamera</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <h1>Edit Data Peminjaman</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama_penyewa">Nama Penyewa</label>
                <input type="text" id="nama_penyewa" name="nama_penyewa" class="form-control" value="<?php echo htmlspecialchars($transaksi['nama_penyewa']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="nik">NIK (Nomor Induk Kependudukan)</label>
                <input type="text" id="nik" name="nik" class="form-control" value="<?php echo htmlspecialchars($transaksi['nik']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?php echo htmlspecialchars($transaksi['no_hp']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="id_kamera">ID Kamera</label>
                <input type="text" id="id_kamera" name="id_kamera" class="form-control" value="<?php echo htmlspecialchars($transaksi['id_kamera']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control" value="<?php echo htmlspecialchars($transaksi['tanggal_pinjam']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="tanggal_kembali">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" class="form-control" value="<?php echo htmlspecialchars($transaksi['tanggal_kembali']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="biaya_sewa">Biaya Sewa (Rp)</label>
                <input type="number" step="0.01" id="biaya_sewa" name="biaya_sewa" class="form-control" value="<?php echo floatval($transaksi['biaya_sewa']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Foto Jaminan Saat Ini</label><br>
                <?php if (!empty($transaksi['foto_jaminan']) && file_exists('uploads/' . $transaksi['foto_jaminan'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($transaksi['foto_jaminan']); ?>" alt="Jaminan" class="img-thumbnail" style="max-width: 150px; margin-top: 10px; margin-bottom: 10px;">
                <?php else: ?>
                    <p style="color: #888; margin-bottom: 10px;"><em><?php echo htmlspecialchars($transaksi['foto_jaminan']); ?> (FIle tidak ditemukan / data dummy)</em></p>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="foto_jaminan">Upload Foto Baru (Opsional - Kosongkan jika tidak ada perubahan)</label>
                <input type="file" id="foto_jaminan" name="foto_jaminan" class="form-control" accept="image/*">
            </div>
            
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary" style="background: #3498db; color: #fff;">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-warning">Batal / Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
