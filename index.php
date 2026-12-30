<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$pageTitle = 'Dashboard';
$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalUnits = (int)$pdo->query('SELECT COALESCE(SUM(quantity),0) FROM products')->fetchColumn();
$lowStock = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE quantity <= low_stock_level')->fetchColumn();
$stockValue = (float)$pdo->query('SELECT COALESCE(SUM(quantity * cost_price),0) FROM products')->fetchColumn();
$recent = $pdo->query("SELECT m.*, p.name AS product_name FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.created_at DESC LIMIT 7")->fetchAll();
$lowItems = $pdo->query('SELECT id,name,sku,quantity,low_stock_level FROM products WHERE quantity <= low_stock_level ORDER BY quantity ASC LIMIT 6')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><h2>Overview</h2><p class="muted">Here’s what’s happening with your inventory today.</p></div><a class="btn" href="product_form.php">＋ Add product</a></div>
<div class="stats">
 <div class="stat-card"><div class="stat-top">Total products <span class="stat-icon">▤</span></div><div class="stat-value"><?= number_format($totalProducts) ?></div><div class="stat-note">Active items in catalogue</div></div>
 <div class="stat-card"><div class="stat-top">Units in stock <span class="stat-icon">▦</span></div><div class="stat-value"><?= number_format($totalUnits) ?></div><div class="stat-note">Across all products</div></div>
 <div class="stat-card"><div class="stat-top">Low stock alerts <span class="stat-icon" style="background:#fff4e5;color:#d88b24">!</span></div><div class="stat-value"><?= number_format($lowStock) ?></div><div class="stat-note">Products at or below threshold</div></div>
 <div class="stat-card"><div class="stat-top">Inventory value <span class="stat-icon" style="background:#e8f7f1;color:#14966b">₹</span></div><div class="stat-value">₹<?= number_format($stockValue,2) ?></div><div class="stat-note">Based on current cost prices</div></div>
</div>
<div class="grid-two"><section class="panel"><div class="panel-head"><h3>Recent stock activity</h3><a class="muted" href="purchases.php">View records →</a></div><div class="table-wrap"><table><thead><tr><th>Product</th><th>Type</th><th>Quantity</th><th>Date</th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td class="product-name"><?= e($r['product_name']) ?><span class="subline"><?= e($r['reference'] ?? '') ?></span></td><td><span class="badge <?= $r['movement_type']==='IN'?'green':'amber' ?>"><?= e($r['movement_type']) ?></span></td><td><?= number_format((int)$r['quantity']) ?></td><td><?= date('d M Y',strtotime($r['created_at'])) ?></td></tr><?php endforeach; ?><?php if(!$recent): ?><tr><td colspan="4" class="empty">No stock activity yet.</td></tr><?php endif; ?></tbody></table></div></section>
<section class="panel"><div class="panel-head"><h3>Low stock alerts</h3><span class="badge red"><?= count($lowItems) ?> shown</span></div><?php foreach($lowItems as $p): ?><div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #f0f2f6"><div><strong><?= e($p['name']) ?></strong><span class="subline"><?= e($p['sku']) ?> · Alert at <?= (int)$p['low_stock_level'] ?></span></div><span class="badge red"><?= (int)$p['quantity'] ?> left</span></div><?php endforeach; ?><?php if(!$lowItems): ?><div class="empty">All products are above their low-stock thresholds.</div><?php endif; ?></section></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
