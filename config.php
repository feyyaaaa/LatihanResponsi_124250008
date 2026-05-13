<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'perpustakaan';

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname");
mysqli_select_db($conn, $dbname);

/*  BUAT TABEL BUKU  */
$sql_buku = "CREATE TABLE IF NOT EXISTS buku (
    id_buku INT PRIMARY KEY AUTO_INCREMENT,
    kode_buku VARCHAR(20) UNIQUE NOT NULL,
    judul_buku VARCHAR(200) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    stok INT DEFAULT 0
)";

mysqli_query($conn, $sql_buku);

/*  BUAT TABEL USERS  */
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";

mysqli_query($conn, $sql_users);

/*  BUAT TABEL PEMINJAMAN  */
$sql_peminjaman = "CREATE TABLE IF NOT EXISTS peminjaman (
    id_peminjaman INT PRIMARY KEY AUTO_INCREMENT,
    kode_peminjaman VARCHAR(20) UNIQUE NOT NULL,
    nama_peminjam VARCHAR(100) NOT NULL,
    id_buku INT NOT NULL,
    tanggal_peminjaman DATE NOT NULL,
    tanggal_pengembalian DATE DEFAULT NULL,
    status ENUM('Dipinjam', 'Dikembalikan') DEFAULT 'Dipinjam',
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE
)";

mysqli_query($conn, $sql_peminjaman);

/*  CEK & TAMBAH USER DEFAULT  */
$check_user = mysqli_query($conn, "SELECT * FROM users WHERE username='admin'");
if (mysqli_num_rows($check_user) == 0) {
    mysqli_query($conn, "INSERT INTO users (username, password) VALUES 
        ('admin', MD5('admin123')),
        ('petugas', MD5('petugas123'))");
}

/* CEK & TAMBAH SAMPLE BUKU  */
$check_buku = mysqli_query($conn, "SELECT * FROM buku");
if (mysqli_num_rows($check_buku) == 0) {
    mysqli_query($conn, "INSERT INTO buku (kode_buku, judul_buku, pengarang, kategori, stok) VALUES
        ('BK001', 'Pemrograman Web Dasar', 'Andi Wijaya', 'Teknologi', 10),
        ('BK002', 'Database Sistem', 'Budi Santoso', 'Teknologi', 3),
        ('BK003', 'Matematika Diskrit', 'Citra Dewi', 'Matematika', 1),
        ('BK004', 'Bahasa Inggris', 'Diana Putri', 'Bahasa', 0),
        ('BK005', 'Algoritma dan Struktur Data', 'Eko Prasetyo', 'Teknologi', 8)");
}

session_start();
?>