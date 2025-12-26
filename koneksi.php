<?php
// Pengaturan Koneksi
$host = "localhost";
$user = "root";       // Ganti jika username DB Anda berbeda
$pass = "";           // Ganti jika password DB Anda berbeda
$db   = "sikepdb";    // Sesuai dengan nama database yang Anda sediakan

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (mysqli_connect_errno()){
    echo "Gagal terhubung ke MySQL: " . mysqli_connect_error();
    // Hentikan eksekusi jika gagal terhubung
    exit(); 
}

// Mulai sesi untuk manajemen login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi sederhana untuk memeriksa role
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'Admin';
}
function can_manage_transaksi() {
    return isset($_SESSION['role']) && ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Pengelola Keuangan');
}
?>