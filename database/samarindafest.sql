CREATE DATABASE IF NOT EXISTS samarindafest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE samarindafest;

CREATE TABLE admins (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nama_admin VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE konser (
    id_konser INT AUTO_INCREMENT PRIMARY KEY,
    nama_konser VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    tanggal DATE NOT NULL,
    lokasi VARCHAR(180) NOT NULL,
    gambar VARCHAR(500),
    harga_regular DECIMAL(12,2) NOT NULL,
    harga_vip DECIMAL(12,2) NOT NULL,
    harga_vvip DECIMAL(12,2) NOT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    id_konser INT NOT NULL,
    kategori_tiket ENUM('regular','vip','vvip') NOT NULL,
    jumlah_tiket TINYINT UNSIGNED NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    status_pemesanan ENUM('menunggu','dikonfirmasi','dibatalkan') NOT NULL DEFAULT 'menunggu',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pemesanan_konser FOREIGN KEY (id_konser) REFERENCES konser(id_konser)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pesan_kontak (
    id_pesan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    isi_pesan TEXT NOT NULL,
    status ENUM('baru','dibaca') NOT NULL DEFAULT 'baru',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO konser (nama_konser,deskripsi,tanggal,lokasi,gambar,harga_regular,harga_vip,harga_vvip,status) VALUES
('RibertFest 2026','Festival musik dengan berbagai penampil.','2026-11-15','GOR Sempaja, Samarinda','https://picsum.photos/400/220?random=10',350000,525000,700000,'aktif'),
('PestaPora','Panggung musik dan hiburan.','2027-01-21','Stadion Palaran, Samarinda','https://picsum.photos/400/220?random=11',250000,375000,500000,'aktif'),
('MusikFest','Festival musik lintas genre.','2027-02-12','GOR Segiri, Samarinda','https://picsum.photos/400/220?random=12',300000,450000,600000,'aktif');
