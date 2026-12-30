<?php
require_once __DIR__ . '/auth.php';
require_login();
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · StockPilot</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <a class="brand" href="index.php"><span class="brand-mark">S</span><span>StockPilot<small>Inventory Suite</small></span></a>
  <div class="nav-label">WORKSPACE</div>
  <nav>
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">▦ <span>Dashboard</span></a>
    <a href="products.php" class="<?= basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : '' ?>">▤ <span>Products</span></a>
    <a href="stock.php" class="<?= basename($_SERVER['PHP_SELF']) === 'stock.php' ? 'active' : '' ?>">⇅ <span>Stock In / Out</span></a>
    <a href="suppliers.php" class="<?= basename($_SERVER['PHP_SELF']) === 'suppliers.php' ? 'active' : '' ?>">♧ <span>Suppliers</span></a>
    <a href="purchases.php" class="<?= basename($_SERVER['PHP_SELF']) === 'purchases.php' ? 'active' : '' ?>">▣ <span>Purchase Records</span></a>
    <a href="reports.php" class="<?= basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'active' : '' ?>">▥ <span>Sales Reports</span></a>
  </nav>
  <div class="sidebar-bottom"><div class="avatar"><?= e(strtoupper(substr($_SESSION['admin_name'] ?? 'A',0,1))) ?></div><div class="user-meta"><strong><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></strong><small>Administrator</small></div><a class="logout" href="logout.php" title="Sign out">↗</a></div>
</aside>
<main class="main-area">
<header class="topbar"><button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button><div><span class="eyebrow">INVENTORY MANAGEMENT</span><h1><?= e($pageTitle) ?></h1></div><div class="top-actions"><span class="date-chip"><?= date('D, d M Y') ?></span><a class="profile-dot" href="logout.php"><?= e(strtoupper(substr($_SESSION['admin_name'] ?? 'A',0,1))) ?></a></div></header>
<div class="content">
<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
