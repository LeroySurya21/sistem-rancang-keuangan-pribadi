<?php
include 'koneksi.php';

// Proteksi: Hanya Admin yang boleh mengakses
if (!is_admin()) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$kategori_edit = null;

// --- Aksi CREATE & UPDATE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    
    if (isset($_POST['id_edit']) && !empty($_POST['id_edit'])) {
        // UPDATE
        $id = mysqli_real_escape_string($koneksi, $_POST['id_edit']);
        $sql = "UPDATE kategori SET nama='$nama' WHERE id='$id'";
        if (mysqli_query($koneksi, $sql)) {
            header("Location: kategori.php?msg=Kategori berhasil diperbarui.");
            exit();
        } else {
            $message = "Error: " . mysqli_error($koneksi);
        }
    } else {
        // CREATE
        $sql = "INSERT INTO kategori (nama) VALUES ('$nama')";
        if (mysqli_query($koneksi, $sql)) {
            header("Location: kategori.php?msg=Kategori berhasil ditambahkan.");
            exit();
        } else {
            $message = "Error: " . mysqli_error($koneksi);
        }
    }
}

// --- Aksi READ (Ambil data untuk mode Edit) ---
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $sql_edit = "SELECT id, nama FROM kategori WHERE id='$id'";
    $result_edit = mysqli_query($koneksi, $sql_edit);
    $kategori_edit = mysqli_fetch_assoc($result_edit);
}

// --- Aksi READ (Ambil Semua Kategori) ---
$sql_kategori = "SELECT id, nama FROM kategori ORDER BY nama ASC";
$result_kategori = mysqli_query($koneksi, $sql_kategori);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - SI-KEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .card { border: none; border-radius: 12px; }
        .table thead { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">💎 SI-KEP Admin</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary fw-bold">
                        <?php echo $kategori_edit ? 'Ubah Kategori' : 'Tambah Kategori'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['msg'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($_GET['msg']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="id_edit" value="<?php echo $kategori_edit ? $kategori_edit['id'] : ''; ?>">
                        <div class="mb-3">
                            <label class="form-label text-muted">Nama Kategori</label>
                            <input type="text" name="nama" class="form-control" 
                                   value="<?php echo $kategori_edit ? htmlspecialchars($kategori_edit['nama']) : ''; ?>" 
                                   placeholder="Contoh: Transportasi" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold">
                                <?php echo $kategori_edit ? 'Simpan Perubahan' : 'Tambah Kategori'; ?>
                            </button>
                            <?php if ($kategori_edit): ?>
                                <a href="kategori.php" class="btn btn-light border">Batal</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm text-center">
                <div class="card-header bg-white py-3 text-start">
                    <h5 class="card-title mb-0 text-primary fw-bold">Daftar Kategori</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="80">ID</th>
                                    <th class="text-start">Nama Kategori</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-start">
                                <?php while($k = mysqli_fetch_assoc($result_kategori)): ?>
                                <tr class="align-middle">
                                    <td class="text-center text-muted small"><?php echo $k['id']; ?></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($k['nama']); ?></td>
                                    <td>
                                        <a href="kategori.php?action=edit&id=<?php echo $k['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                           Ubah
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>