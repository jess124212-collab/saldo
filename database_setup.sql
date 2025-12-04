-- =====================================================
-- DATABASE SETUP UNTUK SALDO SANTRI APP
-- =====================================================

DROP DATABASE IF EXISTS saldo_app;
CREATE DATABASE saldo_app CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE saldo_app;

-- =====================================================
-- TABEL USERS (Admin/Pengurus)
-- =====================================================
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','pengurus') DEFAULT 'admin',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY unique_username (username),
    UNIQUE KEY unique_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- TABEL SANTRI
-- =====================================================
CREATE TABLE santri (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nis VARCHAR(50) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    kelas VARCHAR(50) DEFAULT NULL,
    alamat TEXT DEFAULT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY unique_nis (nis),
    KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- TABEL SALDO (Saldo per Santri)
-- =====================================================
CREATE TABLE saldo (
    id INT(11) NOT NULL AUTO_INCREMENT,
    santri_id INT(11) NOT NULL,
    saldo_akhir DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY unique_santri_saldo (santri_id),
    CONSTRAINT fk_saldo_santri FOREIGN KEY (santri_id) REFERENCES santri(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- TABEL TRANSAKSI (Transaksi Jajan/Belanja)
-- =====================================================
CREATE TABLE transaksi (
    id INT(11) NOT NULL AUTO_INCREMENT,
    santri_id INT(11) NOT NULL,
    jenis_transaksi ENUM('topup','jajan','belanja','tarik') NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    keterangan TEXT DEFAULT NULL,
    saldo_sebelum DECIMAL(15,2) NOT NULL,
    saldo_sesudah DECIMAL(15,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_santri_id (santri_id),
    KEY idx_jenis (jenis_transaksi),
    KEY idx_created (created_at),
    CONSTRAINT fk_transaksi_santri FOREIGN KEY (santri_id) REFERENCES santri(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- TABEL RIWAYAT TRANSAKSI (History Lengkap)
-- =====================================================
CREATE TABLE riwayat_transaksi (
    id INT(11) NOT NULL AUTO_INCREMENT,
    santri_id INT(11) NOT NULL,
    transaksi_id INT(11) DEFAULT NULL,
    jenis ENUM('topup','jajan','belanja','tarik') NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    saldo_sebelum DECIMAL(15,2) NOT NULL,
    saldo_sesudah DECIMAL(15,2) NOT NULL,
    keterangan TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_santri_id (santri_id),
    KEY idx_transaksi_id (transaksi_id),
    KEY idx_jenis (jenis),
    KEY idx_created (created_at),
    CONSTRAINT fk_riwayat_santri FOREIGN KEY (santri_id) REFERENCES santri(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_riwayat_transaksi FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- DATA DUMMY
-- =====================================================

-- Insert Admin (Password: password123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('pengurus', 'pengurus@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengurus');

-- Insert Santri
INSERT INTO santri (nis, nama, kelas, alamat, no_hp, status) VALUES
('2024001', 'Ahmad Fauzi', 'Kelas 1A', 'Jl. Merdeka No. 10', '081234567890', 'aktif'),
('2024002', 'Fatimah Zahra', 'Kelas 1A', 'Jl. Sudirman No. 15', '081234567891', 'aktif'),
('2024003', 'Muhammad Rizki', 'Kelas 2B', 'Jl. Gatot Subroto No. 20', '081234567892', 'aktif'),
('2024004', 'Aisyah Putri', 'Kelas 2B', 'Jl. Ahmad Yani No. 25', '081234567893', 'aktif'),
('2024005', 'Abdullah Aziz', 'Kelas 3C', 'Jl. Diponegoro No. 30', '081234567894', 'aktif');

-- Insert Saldo untuk setiap Santri
INSERT INTO saldo (santri_id, saldo_akhir) VALUES
(1, 500000.00),
(2, 750000.00),
(3, 300000.00),
(4, 600000.00),
(5, 450000.00);

-- Insert Transaksi untuk Santri 1 (Ahmad Fauzi)
INSERT INTO transaksi (santri_id, jenis_transaksi, jumlah, keterangan, saldo_sebelum, saldo_sesudah) VALUES
(1, 'topup', 500000.00, 'Top up saldo awal', 0.00, 500000.00),
(1, 'jajan', 15000.00, 'Beli mie ayam', 500000.00, 485000.00),
(1, 'jajan', 10000.00, 'Beli es teh', 485000.00, 475000.00);

-- Insert Transaksi untuk Santri 2 (Fatimah Zahra)
INSERT INTO transaksi (santri_id, jenis_transaksi, jumlah, keterangan, saldo_sebelum, saldo_sesudah) VALUES
(2, 'topup', 750000.00, 'Top up dari orang tua', 0.00, 750000.00),
(2, 'jajan', 20000.00, 'Beli nasi goreng', 750000.00, 730000.00),
(2, 'belanja', 50000.00, 'Beli buku tulis', 730000.00, 680000.00);

-- Insert Transaksi untuk Santri 3 (Muhammad Rizki)
INSERT INTO transaksi (santri_id, jenis_transaksi, jumlah, keterangan, saldo_sebelum, saldo_sesudah) VALUES
(3, 'topup', 300000.00, 'Top up bulanan', 0.00, 300000.00),
(3, 'jajan', 12000.00, 'Beli bakso', 300000.00, 288000.00);

-- Insert Riwayat Transaksi (Copy dari transaksi)
INSERT INTO riwayat_transaksi (santri_id, transaksi_id, jenis, jumlah, saldo_sebelum, saldo_sesudah, keterangan, created_at)
SELECT santri_id, id, jenis_transaksi, jumlah, saldo_sebelum, saldo_sesudah, keterangan, created_at
FROM transaksi;

-- Update saldo akhir sesuai transaksi terakhir
UPDATE saldo s
SET saldo_akhir = (
    SELECT saldo_sesudah 
    FROM transaksi t 
    WHERE t.santri_id = s.santri_id 
    ORDER BY t.created_at DESC 
    LIMIT 1
);

-- =====================================================
-- SELESAI!
-- =====================================================
