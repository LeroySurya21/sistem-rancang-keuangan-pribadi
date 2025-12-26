<?php
include 'koneksi.php';

// Proteksi: Hanya Admin yang boleh mengakses
if (!is_admin()) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$valid_roles = ['Admin', 'Pengelola Keuangan', 'Pengguna Biasa'];

// --- Aksi DELETE (Hapus User) ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Cek agar admin tidak menghapus dirinya sendiri
    if ($id != $_SESSION['user_id']) {
        $sql_delete = "DELETE FROM user WHERE id='$id'";
        if (mysqli_query($koneksi, $sql_delete)) {
            header("Location: user_management.php?msg=Pengguna berhasil dihapus.");
            exit();
        } else {
            $message = "Error menghapus pengguna: " . mysqli_error($koneksi);
        }
    } else {
        header("Location: user_management.php?err=Anda tidak bisa menghapus akun Anda sendiri!");
        exit();
    }
}

// --- Aksi UPDATE (Ubah Role) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_role'])) {
    $user_id = mysqli_real_escape_string($koneksi, $_POST['user_id']);
    $new_role = mysqli_real_escape_string($koneksi, $_POST['new_role']);

    if (in_array($new_role, $valid_roles)) {
        $sql_update = "UPDATE user SET role='$new_role' WHERE id='$user_id'";
        if (mysqli_query($koneksi, $sql_update)) {
            header("Location: user_management.php?msg=Role pengguna berhasil diperbarui.");
            exit();
        } else {
            $message = "Error memperbarui role: " . mysqli_error($koneksi);
        }
    }
}

// --- Aksi READ (Ambil Semua User) ---
$sql_users = "SELECT id, username, role, created_at FROM user ORDER BY id ASC";
$result_users = mysqli_query($koneksi, $sql_users);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - SI-KEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .card { border: none; border-radius: 12px; }
        .table thead { background-color: #0d6efd; color: white; }
        .role-badge { font-size: 0.85rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">👥 SI-KEP User Management</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($_GET['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['err'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($_GET['err']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm text-center">
                <div class="card-header bg-white py-3 text-start d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-primary fw-bold">Daftar Pengguna Sistem</h5>
                    <span class="badge bg-primary rounded-pill"><?php echo mysqli_num_rows($result_users); ?> Total User</span>
                </div>
                <div class="card-body p-0 text-start">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Username</th>
                                    <th>Role / Level</th>
                                    <th>Tgl Terdaftar</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($u = mysqli_fetch_assoc($result_users)): ?>
                                <tr>
                                    <td class="ps-4 text-muted small"><?php echo $u['id']; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($u['username']); ?></div>
                                        <?php if($u['id'] == $_SESSION['user_id']): ?>
                                            <span class="badge bg-info text-dark" style="font-size: 0.7rem;">Anda</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <select name="new_role" class="form-select form-select-sm" style="max-width: 160px;">
                                                <?php foreach ($valid_roles as $r): ?>
                                                    <option value="<?php echo $r; ?>" <?php echo ($u['role'] == $r) ? 'selected' : ''; ?>>
                                                        <?php echo $r; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" name="update_role" class="btn btn-sm btn-primary">Update</button>
                                        </form>
                                    </td>
                                    <td class="text-muted small"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                                    <td class="text-center">
                                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                            <a href="user_management.php?action=delete&id=<?php echo $u['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus user <?php echo $u['username']; ?>?')">
                                               Hapus
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-light border text-muted" disabled>Locked</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <p class="text-center text-muted mt-4 small">
                SI-KEP Keuangan Pribadi &copy; 2025 - Panel Admin
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>