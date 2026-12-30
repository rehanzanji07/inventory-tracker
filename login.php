<?php
require_once __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id, name, email, password FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: index.php'); exit;
    }
    $error = 'Email or password is incorrect.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login · StockPilot</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="login-page"><section class="login-art"><div class="eyebrow" style="color:#9db9ef">INVENTORY, SIMPLIFIED</div><h1>Know your stock.<br>Grow with confidence.</h1><p>A clear view of your products, purchases and sales — all in one simple workspace.</p></section><section class="login-form-wrap"><form class="login-form" method="post"><div class="login-brand">◈ StockPilot</div><h2>Welcome back</h2><p class="muted">Sign in to manage your inventory.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Email address</label><input type="email" name="email" required autocomplete="username" placeholder="admin@example.com"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Your password"></div><button class="btn" type="submit">Sign in <span>→</span></button><p class="hint">First time here? Open <strong>setup_admin.php</strong> once to create your administrator account, then delete that setup file.</p></form></section></div></body></html>
