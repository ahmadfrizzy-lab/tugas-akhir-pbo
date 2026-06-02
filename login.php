<?php
// Halaman login multi user untuk admin dan kasir.
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new Auth();

    if ($auth->login($_POST['username'], $_POST['password'])) {
        if ($_SESSION['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
        } else {
            header('Location: ' . BASE_URL . '/cashier/dashboard.php');
        }
        exit;
    }

    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login OLD SKY</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/style.css?v=8">
</head>
<body class="login-page">
<div class="login-card">
<h1>OLD SKY</h1>
<p>Multi User Login</p>
<?php if($error): ?><div class="alert error"><?= $error; ?></div><?php endif; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<small>Admin: admin/admin123<br>Kasir: kasir/kasir123</small>
</div>
</body>
</html>
