<?php
session_start();

if (!empty($_SESSION['auth'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === 'admin' && $password === 'MiniShop@03') {
        session_regenerate_id(true);
        $_SESSION['auth'] = true;
        $_SESSION['username'] = 'admin';
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Sai ten dang nhap hoac mat khau.';
}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>MiniShop Login</title></head><body>
<h1>MiniShop Login</h1>
<?php if ($error !== ''): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post"><label>Username <input name="username" required></label><label>Password <input type="password" name="password" required></label><button>Dang nhap</button></form>
</body></html>
