CREATE DATABASE IF NOT EXISTS db_peminjaman;
USE db_peminjaman;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

INSERT INTO users (username, password) VALUES ('admin', 'admin123');

CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT PRIMARY KEY AUTO_INCREMENT,
    nama_penyewa VARCHAR(150) NOT NULL,
    nik VARCHAR(20) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    id_kamera VARCHAR(50) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    biaya_sewa DECIMAL(15,2) NOT NULL,
    foto_jaminan VARCHAR(100) NOT NULL
);

INSERT INTO transaksi (nama_penyewa, nik, no_hp, id_kamera, tanggal_pinjam, tanggal_kembali, biaya_sewa, foto_jaminan)
VALUES 
('Budi Santoso', '3301234567890001', '081234567890', 'K-001', '2024-03-01', '2024-03-03', 300000, 'budi_ktp.jpg'),
('Siti Aminah', '3309876543210002', '089876543210', 'K-002', '2024-03-05', '2024-03-06', 150000, 'siti_sim.jpg'),
('Andi Pratama', '3301122334450003', '085678901234', 'K-003', '2024-03-10', '2024-03-12', 400000, 'andi_ktm.jpg'),
('Dimas Kanjeng', '3304455667780004', '081122334455', 'K-004', '2024-03-15', '2024-03-17', 250000, 'dimas_ktp.jpg'),
('Eko Purnomo', '3305566778890005', '089988776655', 'K-005', '2024-03-18', '2024-03-19', 100000, 'eko_sim.jpg'),
('Farida Ayu', '3306677889900006', '085544332211', 'K-001', '2024-03-20', '2024-03-22', 300000, 'farida_ktm.jpg');
