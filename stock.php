<?php
require_once __DIR__ . '/includes/auth.php';require_login();verify_csrf();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $productId=(int)($_POST['product_id']??0);$type=$_POST['movement_type']??'';$qty=(int)($_POST['quantity']??0);$reference=trim($_POST['reference']??'');$notes=trim($_POST['notes']??'');
 if(!in_array($type,['IN','OUT'],true)||$qty<1){$error='Choose a movement type and enter a quantity greater than zero.';}
 else{
  try{$pdo->beginTransaction();$st=$pdo->prepare('SELECT id,quantity FROM products WHERE id=? FOR UPDATE');$st->execute([$productId]);$p=$st->fetch();if(!$p)throw new RuntimeException('Select a valid product.');if($type==='OUT'&&(int)$p['quantity']<$qty)throw new RuntimeException('Not enough stock available for this stock-out.');$newQty=(int)$p['quantity']+($type==='IN'?$qty:-$qty);$pdo->prepare('UPDATE products SET quantity=? WHERE id=?')->execute([$newQty,$productId]);$pdo->prepare('INSERT INTO stock_movements(product_id,movement_type,quantity,reference,notes,admin_id) VALUES(?,?,?,?,?,?)')->execute([$productId,$type,$qty,$reference,$notes,$_SESSION['admin_id']]);$pdo->commit();flash('Stock movement recorded successfully.');header('Location: stock.php');exit;}
  catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();$error=$ex instanceof RuntimeException?$ex->getMessage():'Unable to record stock movement.';}
 }
}
$products=$pdo->query('SELECT id,name,sku,quantity FROM products ORDER BY name')->fetchAll();
$history=$pdo->query('SELECT m.*,p.name product_name FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.created_at DESC LIMIT 30')->fetchAll();
$pageTitle='Stock In / Out';require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div><h2>Adjust inventory</h2><p class="muted">Every adjustment is recorded in the stock movement history.</p></div></div>
<div class="grid-two"><section class="form-card" style="max-width:none"><h3 style="font:700 14px Manrope;margin:0 0 18px">New stock movement</h3><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-grid">
<div class="field full"><label>Product *</label><select name="product_id" required><option value="">Select a product</option><?php foreach($products as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> (<?= e($p['sku']) ?>) — <?= (int)$p['quantity'] ?> in stock</option><?php endforeach; ?></select></div>
<div class="field"><label>Movement type *</label><select name="movement_type" required><option value="IN">Stock In — receive / purchase</option><option value="OUT">Stock Out — sale / usage</option></select></div>
<div class="field"><label>Quantity *</label><input type="number" name="quantity" min="1" required></div>
<div class="field full"><label>Reference (invoice / order no.)</label><input name="reference" placeholder="e.g. PO-2026-001"></div>
<div class="field full"><label>Notes</label><textarea name="notes" placeholder="Optional details"></textarea></div>
</div><div class="form-actions"><button class="btn">Save movement</button></div></form></section>
<section class="panel"><div class="panel-head"><h3>Quick stock guide</h3></div><p class="muted">Use <strong>Stock In</strong> when goods arrive from a supplier. Use <strong>Stock Out</strong> when goods are sold, used or removed from available inventory.</p><div class="alert success">Stock changes are applied immediately and saved to the movement history.</div><p class="muted">A stock-out cannot reduce a product below zero. If a quantity looks incorrect, record a correcting movement rather than editing it directly.</p></section></div>
<div class="panel"><div class="panel-head"><h3>Movement history</h3><span class="muted">Latest 30 records</span></div><div class="table-wrap"><table><thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Quantity</th><th>Reference</th><th>Notes</th></tr></thead><tbody><?php foreach($history as $m): ?><tr><td><?= date('d M Y, H:i',strtotime($m['created_at'])) ?></td><td class="product-name"><?= e($m['product_name']) ?></td><td><span class="badge <?= $m['movement_type']==='IN'?'green':'amber' ?>"><?= e($m['movement_type']) ?></span></td><td><?= (int)$m['quantity'] ?></td><td><?= e($m['reference']?:'—') ?></td><td><?= e($m['notes']?:'—') ?></td></tr><?php endforeach; ?><?php if(!$history): ?><tr><td colspan="6" class="empty">No movements recorded yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
