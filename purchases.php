<?php
require_once __DIR__ . '/includes/auth.php';require_login();
$pageTitle='Purchase Records';
$rows=$pdo->query("SELECT m.id,m.created_at,m.quantity,m.reference,m.notes,p.name product_name,p.cost_price,s.name supplier_name FROM stock_movements m JOIN products p ON p.id=m.product_id LEFT JOIN suppliers s ON s.id=p.supplier_id WHERE m.movement_type='IN' ORDER BY m.created_at DESC")->fetchAll();
$total=0;foreach($rows as $r){$total+=(int)$r['quantity']*(float)$r['cost_price'];}
require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div><h2>Purchase records</h2><p class="muted">Stock-in transactions are listed here as purchase records.</p></div><a class="btn" href="stock.php">＋ Record stock in</a></div>
<div class="stats"><div class="stat-card"><div class="stat-top">Purchase entries</div><div class="stat-value"><?= count($rows) ?></div><div class="stat-note">All stock-in movements</div></div><div class="stat-card"><div class="stat-top">Estimated purchase value</div><div class="stat-value">₹<?= number_format($total,2) ?></div><div class="stat-note">Quantity × current product cost</div></div></div>
<div class="panel"><div class="panel-head"><h3>Purchase history</h3></div><div class="table-wrap"><table><thead><tr><th>Date</th><th>Reference</th><th>Product</th><th>Supplier</th><th>Quantity</th><th>Unit cost</th><th>Est. total</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= date('d M Y, H:i',strtotime($r['created_at'])) ?></td><td><?= e($r['reference']?:'—') ?></td><td class="product-name"><?= e($r['product_name']) ?></td><td><?= e($r['supplier_name']?:'—') ?></td><td><?= (int)$r['quantity'] ?></td><td>₹<?= number_format((float)$r['cost_price'],2) ?></td><td>₹<?= number_format((int)$r['quantity']*(float)$r['cost_price'],2) ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="7" class="empty">No purchase records yet. Record a Stock In movement to get started.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
