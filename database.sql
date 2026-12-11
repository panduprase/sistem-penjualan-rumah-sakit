CREATE DATABASE IF NOT EXISTS db_penjualan_rs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_penjualan_rs;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE pasien (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_rm VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jk ENUM('L','P') NOT NULL,
  tgl_lahir DATE NULL,
  alamat TEXT NULL,
  telepon VARCHAR(20) NULL
) ENGINE=InnoDB;

CREATE TABLE dokter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  spesialis VARCHAR(80) NULL
) ENGINE=InnoDB;

CREATE TABLE layanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(120) NOT NULL,
  tarif DECIMAL(12,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE obat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(120) NOT NULL,
  satuan VARCHAR(20) NOT NULL,
  harga DECIMAL(12,0) NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE penjualan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_nota VARCHAR(30) NOT NULL UNIQUE,
  tanggal DATETIME NOT NULL,
  pasien_id INT NOT NULL,
  dokter_id INT NULL,
  total DECIMAL(14,0) NOT NULL,
  bayar DECIMAL(14,0) NOT NULL,
  kembali DECIMAL(14,0) NOT NULL,
  metode ENUM('Tunai','Transfer','BPJS/Asuransi') NOT NULL DEFAULT 'Tunai',
  user_id INT NOT NULL,
  FOREIGN KEY (pasien_id) REFERENCES pasien(id),
  FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE penjualan_item (
  id INT AUTO_INCREMENT PRIMARY KEY,
  penjualan_id INT NOT NULL,
  jenis ENUM('layanan','obat') NOT NULL,
  item_id INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  harga DECIMAL(12,0) NOT NULL,
  qty INT NOT NULL,
  subtotal DECIMAL(14,0) NOT NULL,
  FOREIGN KEY (penjualan_id) REFERENCES penjualan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (username, nama, password) VALUES ('admin', 'Administrator', '$2y$12$K3fseJRORIbCmvkGsPugkeajWo2z97LnDRSee6jMM6/g7TYmyspba');

INSERT INTO dokter (nama, spesialis) VALUES
('dr. Andi Pratama, Sp.PD', 'Penyakit Dalam'), ('dr. Rina Wulandari, Sp.A', 'Anak'), ('dr. Budi Santoso', 'Umum');
INSERT INTO layanan (kode, nama, tarif) VALUES
('LY001', 'Konsultasi Dokter Umum', 75000), ('LY002', 'Konsultasi Dokter Spesialis', 150000),
('LY003', 'Pemeriksaan Laboratorium Darah', 120000), ('LY004', 'Rontgen Thorax', 200000), ('LY005', 'Tindakan Jahit Luka', 250000);
INSERT INTO obat (kode, nama, satuan, harga, stok) VALUES
('OB001', 'Paracetamol 500 mg', 'strip', 5000, 200), ('OB002', 'Amoxicillin 500 mg', 'strip', 12000, 150),
('OB003', 'Ibuprofen 400 mg', 'strip', 8000, 120), ('OB004', 'Vitamin C 500 mg', 'botol', 25000, 80),
('OB005', 'Antasida Sirup', 'botol', 15000, 60), ('OB006', 'Cairan Infus NaCl 0,9%', 'kantong', 20000, 100);
INSERT INTO pasien (no_rm, nama, jk, tgl_lahir, alamat, telepon) VALUES
('RM-0001', 'Siti Nurhaliza', 'P', '1995-04-12', 'Bekasi', '081234567890'),
('RM-0002', 'Ahmad Fauzi', 'L', '1988-09-01', 'Jakarta Timur', '081298765432'),
('RM-0003', 'Dewi Lestari', 'P', '2001-12-20', 'Bekasi', '085611223344');
