<?php
session_start();
if (isset($_SESSION['loggedin']) || (isset($_COOKIE['user']) && $_COOKIE['user'] == 'admin')) {
    $_SESSION['loggedin'] = true;
    header('Location: crud.php'); exit;
}

$error = '';
if ($_POST) {
    if ($_POST['username'] == 'admin' && $_POST['password'] == '123') {
        $_SESSION['loggedin'] = true;
        if (isset($_POST['remember'])) {
            setcookie('user', 'admin', time() + (86400 * 30), "/"); // 30 hari
        }
        header('Location: crud.php'); exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg" style="width: 400px;">
            <div class="card-body p-5">
                <h3 class="text-center mb-4">Login Admin</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" value="admin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember Me</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>


$conn->query("DELETE FROM siswa WHERE id={$_GET['hapus']}");
