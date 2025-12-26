<?php
include 'koneksi.php';

// 1. Pastikan user sudah login
if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

// 2. Definisi variabel peran
$role = $_SESSION['role'];
$can_manage = ($role == 'Admin' || $role == 'Pengelola Keuangan'); 
$message = '';

// 3. Logika DELETE
if ($can_manage && isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $sql_delete = "DELETE FROM transaksi WHERE id='$id'";
    if (mysqli_query($koneksi, $sql_delete)) {
        header("Location: transaksi.php?msg=Transaksi berhasil dihapus.");
        exit();
    }
}

// 4. Logika CREATE
if ($can_manage && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_transaksi'])) {
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis']);
    $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori_id = mysqli_real_escape_string($koneksi, $_POST['kategori_id']);

    $sql_insert = "INSERT INTO transaksi (tanggal, jenis, jumlah, deskripsi, kategori_id) VALUES ('$tanggal', '$jenis', '$jumlah', '$deskripsi', '$kategori_id')";
    mysqli_query($koneksi, $sql_insert);
    header("Location: transaksi.php?msg=Transaksi berhasil ditambahkan!");
    exit();
}

// 5. Logika READ
$sql_transaksi = "SELECT t.*, k.nama as nama_kategori 
                  FROM transaksi t
                  JOIN kategori k ON t.kategori_id = k.id
                  ORDER BY t.tanggal DESC, t.id DESC";
$result_transaksi = mysqli_query($koneksi, $sql_transaksi);

$sql_kategori = "SELECT id, nama FROM kategori ORDER BY nama ASC";
$result_kategori = mysqli_query($koneksi, $sql_kategori);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - SI-KEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4f8; }
        .navbar { background-color: #0d6efd; }
        .card-header { background-color: #0d6efd; color: white; font-weight: bold; }
        .btn-primary { background-color: #0d6efd; border: none; }
        .btn-primary:hover { background-color: #0056b3; }
        .table-primary-header { background-color: #e7f1ff; color: #0d6efd; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">💰 SI-KEP</a>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
    </div>
</nav>

<div class="container pb-5">
    <h2 class="text-primary fw-bold mb-4 text-center">Riwayat Transaksi Keuangan</h2>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>Sukses!</strong> <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($can_manage): ?>
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header py-3">Tambah Transaksi Baru</div>
        <div class="card-body bg-white p-4">
            <form method="POST" class="row g-3">
                <input type="hidden" name="tambah_transaksi" value="1">
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-secondary small">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control border-primary-subtle" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-secondary small">Jenis</label>
                    <select name="jenis" class="form-select border-primary-subtle" required>
                        <option value="Pemasukan">Pemasukan</option>
                        <option value="Pengeluaran">Pengeluaran</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-secondary small">Jumlah (Rp)</label>
                    <input type="number" name="jumlah" class="form-control border-primary-subtle" placeholder="Contoh: 50000" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-secondary small">Kategori</label>
                    <select name="kategori_id" class="form-select border-primary-subtle" required>
                        <?php while($k = mysqli_fetch_assoc($result_kategori)): ?>
                            <option value="<?php echo $k['id']; ?>"><?php echo $k['nama']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-10">
                    <label class="form-label fw-semibold text-secondary small">Deskripsi/Keterangan</label>
                    <input type="text" name="deskripsi" class="form-control border-primary-subtle" placeholder="Misal: Beli makan siang">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary-header">
                        <tr>
                            <th class="ps-4 py-3">Tanggal</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <?php if ($can_manage): ?><th class="text-center">Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($t = mysqli_fetch_assoc($result_transaksi)): ?>
                        <tr>
                            <td class="ps-4"><?php echo date('d/m/Y', strtotime($t['tanggal'])); ?></td>
                            <td>
                                <span class="badge rounded-pill <?php echo $t['jenis'] == 'Pemasukan' ? 'bg-primary' : 'bg-danger'; ?>">
                                    <?php echo $t['jenis']; ?>
                                </span>
                            </td>
                            <td class="fw-bold">Rp <?php echo number_format($t['jumlah'], 0, ',', '.'); ?></td>
                            <td><span class="text-primary fw-medium"><?php echo $t['nama_kategori']; ?></span></td>
                            <td class="text-muted small"><?php echo htmlspecialchars($t['deskripsi']); ?></td>
                            <?php if ($can_manage): ?>
                            <td class="text-center">
                                <a href="transaksi.php?action=delete&id=<?php echo $t['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>