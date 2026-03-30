<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';

// Prepare and execute Read query
$stmt = $pdo->query("SELECT * FROM transaksi ORDER BY id_transaksi DESC");
$transaksi = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman Kamera</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Sistem Peminjaman Kamera</h1>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background-color: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #3498db;">
            <p style="margin: 0; font-size: 16px; color: #333;">Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
            <a href="logout.php" class="btn btn-danger" style="text-decoration: none; padding: 8px 15px;">Logout</a>
        </div>
        
        <div class="header-actions">
            <h2>Data Transaksi</h2>
            <a href="tambah.php" class="btn btn-success">+ Tambah Data Transaksi</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>NIK</th>
                    <th>No HP</th>
                    <th>ID Kamera</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Biaya Sewa</th>
                    <th>Foto Jaminan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($transaksi) > 0): ?>
                    <?php $no = 1; foreach ($transaksi as $row): ?>
                    <tr>
                        <td data-label="No"><?php echo $no++; ?></td>
                        <td data-label="Nama Penyewa"><?php echo htmlspecialchars($row['nama_penyewa']); ?></td>
                        <td data-label="NIK"><?php echo htmlspecialchars($row['nik']); ?></td>
                        <td data-label="No HP"><?php echo htmlspecialchars($row['no_hp']); ?></td>
                        <td data-label="ID Kamera"><?php echo htmlspecialchars($row['id_kamera']); ?></td>
                        <td data-label="Tanggal Pinjam"><?php echo date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td data-label="Tanggal Kembali"><?php echo date('d-m-Y', strtotime($row['tanggal_kembali'])); ?></td>
                        <td data-label="Biaya Sewa">Rp <?php echo number_format($row['biaya_sewa'], 0, ',', '.'); ?></td>
                        <td data-label="Foto Jaminan">
                            <?php if (!empty($row['foto_jaminan']) && file_exists('uploads/' . $row['foto_jaminan'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($row['foto_jaminan']); ?>" alt="Jaminan" class="img-thumbnail">
                            <?php else: ?>
                                <span style="color: #999; font-size: 12px; font-style: italic;"><?php echo htmlspecialchars($row['foto_jaminan']); ?> (Belum ada file)</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Aksi">
                            <div class="action-buttons">
                                <a href="edit.php?id=<?php echo $row['id_transaksi']; ?>" class="btn btn-warning">Edit</a>
                                <a href="hapus.php?id=<?php echo $row['id_transaksi']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data peminjaman atas nama <?php echo htmlspecialchars($row['nama_penyewa']); ?>?');">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center">Belum ada data transaksi peminjaman.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
