<?php
session_start();

// Kalau udah login, langsung redirect ke tampil.php
if (isset($_SESSION['user'])) {
    header("Location: tampil.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Data user hardcode dulu (bisa diganti dari database nanti)
    $users = [
        ['username' => 'admin', 'password' => 'admin123', 'level' => 'admin'],
        ['username' => 'user',  'password' => 'user123',  'level' => 'user'],
    ];

    $found = false;
    foreach ($users as $u) {
        if ($u['username'] === $username && $u['password'] === $password) {
            $_SESSION['user']  = $u['username'];
            $_SESSION['level'] = $u['level'];
            $found = true;
            header("Location: tampil.php");
            exit;
        }
    }

    if (!$found) {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #eee;
            border-radius: 12px 12px 0 0 !important;
            padding: 24px 28px 16px;
        }
        .card-body {
            padding: 24px 28px 28px;
        }
        .btn-primary {
            background: #333;
            border-color: #333;
        }
        .btn-primary:hover {
            background: #555;
            border-color: #555;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 fw-semibold">🗞️ Portal Berita</h5>
            <small class="text-muted">Silakan login untuk melanjutkan</small>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-medium">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-medium">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
            <div class="mt-3 p-2 bg-light rounded small text-muted">
                <strong>Demo:</strong><br>
                Admin → <code>admin</code> / <code>admin123</code><br>
                User &nbsp;→ <code>user</code> / <code>user123</code>
            </div>
        </div>
    </div>
</body>
</html>