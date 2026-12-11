<?php
// Konfigurasi koneksi database - sesuaikan dengan MySQL/XAMPP Anda
const DB_HOST = 'localhost';
const DB_NAME = 'db_penjualan_rs';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'SIM Penjualan RS';

date_default_timezone_set('Asia/Jakarta');
$MENU = ['Utama' => ['index.php' => 'Dashboard'], 'Transaksi' => ['transaksi.php' => 'Transaksi Baru', 'riwayat.php' => 'Riwayat Penjualan', 'laporan.php' => 'Laporan'], 'Master Data' => ['pasien.php' => 'Pasien', 'dokter.php' => 'Dokter', 'layanan.php' => 'Layanan / Tindakan', 'obat.php' => 'Obat']];
