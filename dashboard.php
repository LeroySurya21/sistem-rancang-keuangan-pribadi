<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$role = $_SESSION['role'];
$sql_summary = "SELECT 
                    SUM(CASE WHEN jenis = 'Pemasukan' THEN jumlah ELSE 0 END) as total_pemasukan,
                    SUM(CASE WHEN jenis = 'Pengeluaran' THEN jumlah ELSE 0 END) as total_pengeluaran
                FROM transaksi";
$result_summary = mysqli_query($koneksi, $sql_summary);
$summary = mysqli_fetch_assoc($result_summary);
$saldo = $summary['total_pemasukan'] - $summary['total_pengeluaran'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #0d6efd; }
        .card-header { font-weight: bold; background-color: #e7f1ff; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">💰 SI-KEP</a>
        <div class="navbar-text text-white">
            Halo, <strong><?php echo $_SESSION['username']; ?></strong> (<?php echo $role; ?>)
        </div>
        <a href="logout.php" class="btn btn-outline-light btn-sm ms-3">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-primary mb-3 shadow-sm">
                <div class="card-body text-primary">
                    <h6 class="card-title">Total Saldo</h6>
                    <h3 class="card-text">Rp <?php echo number_format($saldo, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success mb-3 shadow-sm">
                <div class="card-body text-success">
                    <h6 class="card-title">Pemasukan</h6>
                    <h3 class="card-text">Rp <?php echo number_format($summary['total_pemasukan'], 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger mb-3 shadow-sm">
                <div class="card-body text-danger">
                    <h6 class="card-title">Pengeluaran</h6>
                    <h3 class="card-text">Rp <?php echo number_format($summary['total_pengeluaran'], 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header text-primary">Navigasi Fitur</div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="transaksi.php" class="list-group-item list-group-item-action">📊 Kelola Transaksi Keuangan</a>
                        <?php if (is_admin()): ?>
                        <a href="kategori.php" class="list-group-item list-group-item-action">🏷️ Kelola Kategori (Admin)</a>
                        <a href="user_management.php" class="list-group-item list-group-item-action">👥 Kelola Pengguna (Admin)</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>