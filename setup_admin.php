<?php
require_once __DIR__ . '/includes/auth.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$error = '';
if ($count > 0) { exit('An administrator already exists. For security, delete setup_admin.php from your project folder.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter a name, valid email and password with at least 8 characters.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO admins (name,email,password) VALUES (?,?,?)');
        $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
        header('Location: login.php?created=1'); exit;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create Admin</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="login-page"><section class="login-art"><h1>Create your administrator account.</h1><p>This one-time setup creates the first secure login for your inventory workspace.</p></section><section class="login-form-wrap"><form class="login-form" method="post"><div class="login-brand">◈ StockPilot</div><h2>Admin setup</h2><p class="muted">Use a strong password with at least 8 characters.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Full name</label><input name="name" required></div><div class="field"><label>Email</label><input type="email" name="email" required></div><div class="field"><label>Password</label><input type="password" name="password" minlength="8" required></div><button class="btn">Create administrator</button></form></section></div></body></html>
