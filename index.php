<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SI-KEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%); height: 100 vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 400px; border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
    </style>
</head>
<body class="d-flex align-items-center py-4 bg-primary">
<main class="form-signin w-100 m-auto">
    <div class="card login-card mx-auto">
        <div class="card-body p-5 text-center">
            <h2 class="text-primary fw-bold mb-4">SI-KEP</h2>
            <p class="text-muted">Silakan login untuk mengelola keuangan</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-floating mb-3 text-start">
                    <input type="text" name="username" class="form-control" id="uInput" placeholder="Username" required>
                    <label for="uInput">Username</label>
                </div>
                <div class="form-floating mb-4 text-start">
                    <input type="password" name="password" class="form-control" id="pInput" placeholder="Password" required>
                    <label for="pInput">Password</label>
                </div>
                <button class="btn btn-primary w-100 py-2 fw-bold" type="submit">LOGIN</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>