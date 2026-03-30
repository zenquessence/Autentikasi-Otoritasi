<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penyewa = $_POST['nama_penyewa'];
    $nik = $_POST['nik'];
    $no_hp = $_POST['no_hp'];
    $id_kamera = $_POST['id_kamera'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $biaya_sewa = $_POST['biaya_sewa'];
    
    // Foto upload
    $foto_jaminan = '';
    
    if (isset($_FILES['foto_jaminan']) && $_FILES['foto_jaminan']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        // Buat folder uploads jika belum ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $tmpName = $_FILES['foto_jaminan']['tmp_name'];
        // Generate nama file unik
        $fileName = time() . '_' . basename($_FILES['foto_jaminan']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($tmpName, $targetPath)) {
            $foto_jaminan = $fileName;
        } else {
            $error = "Gagal mengupload file foto jaminan.";
        }
    }
    
    if (!isset($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO transaksi (nama_penyewa, nik, no_hp, id_kamera, tanggal_pinjam, tanggal_kembali, biaya_sewa, foto_jaminan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_penyewa, $nik, $no_hp, $id_kamera, $tanggal_pinjam, $tanggal_kembali, $biaya_sewa, $foto_jaminan]);
            
            echo "<script>alert('Data transaksi berhasil ditambahkan!'); window.location.href='index.php';</script>";
            exit;
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan saat menyimpan data: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Sistem Peminjaman Kamera</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <h1>Tambah Data Peminjaman</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama_penyewa">Nama Penyewa</label>
                <input type="text" id="nama_penyewa" name="nama_penyewa" class="form-control" placeholder="Masukkan nama langkap" required>
            </div>
            
            <div class="form-group">
                <label for="nik">NIK (Nomor Induk Kependudukan)</label>
                <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan 16 digit NIK" required>
            </div>
            
            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
            </div>
            
            <div class="form-group">
                <label for="id_kamera">ID Kamera</label>
                <input type="text" id="id_kamera" name="id_kamera" class="form-control" placeholder="Contoh: K-001 atau A-001" required>
            </div>
            
            <div class="form-group">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="tanggal_kembali">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="biaya_sewa">Biaya Sewa (Rp)</label>
                <input type="number" step="0.01" id="biaya_sewa" name="biaya_sewa" class="form-control" placeholder="Contoh: 150000" required>
            </div>
            
            <div class="form-group">
                <label for="foto_jaminan">Upload Foto Jaminan (ID Card: KTP/SIM/KTM)</label>
                <input type="file" id="foto_jaminan" name="foto_jaminan" class="form-control" accept="image/*" required>
            </div>
            
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="index.php" class="btn btn-warning">Batal / Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
