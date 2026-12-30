<?php
require_once __DIR__ . '/includes/auth.php'; require_login();
$pageTitle='Products';
$q=trim($_GET['q']??'');
$sql='SELECT p.*, s.name supplier_name FROM products p LEFT JOIN suppliers s ON s.id=p.supplier_id';
$params=[];
if($q!==''){$sql.=' WHERE p.name LIKE ? OR p.sku LIKE ? OR p.category LIKE ?';$like="%$q%";$params=[$like,$like,$like];}
$sql.=' ORDER BY p.created_at DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$products=$stmt->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div><h2>Product catalogue</h2><p class="muted">Manage products, pricing and stock thresholds.</p></div><a class="btn" href="product_form.php">＋ Add product</a></div>
<div class="panel"><form class="toolbar" method="get"><input class="search-input" name="q" value="<?= e($q) ?>" placeholder="Search name, SKU or category..."><button class="btn secondary">Search</button><?php if($q): ?><a class="btn secondary" href="products.php">Clear</a><?php endif; ?></form>
<div class="table-wrap"><table><thead><tr><th>Product</th><th>Category</th><th>Supplier</th><th>Cost price</th><th>Selling price</th><th>In stock</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td class="product-name"><?= e($p['name']) ?><span class="subline"><?= e($p['sku']) ?></span></td><td><?= e($p['category']?:'—') ?></td><td><?= e($p['supplier_name']?:'—') ?></td><td>₹<?= number_format((float)$p['cost_price'],2) ?></td><td>₹<?= number_format((float)$p['selling_price'],2) ?></td><td><strong><?= (int)$p['quantity'] ?></strong></td><td><?php if($p['quantity'] <= $p['low_stock_level']): ?><span class="badge red">Low stock</span><?php else: ?><span class="badge green">In stock</span><?php endif; ?></td><td><div class="actions"><a class="btn small secondary" href="product_form.php?id=<?= (int)$p['id'] ?>">Edit</a><form method="post" action="product_delete.php" onsubmit="return confirm('Delete this product? Existing movement records will also be removed.');"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn small danger">Delete</button></form></div></td></tr><?php endforeach; ?>
<?php if(!$products): ?><tr><td colspan="8" class="empty">No products found. Add your first product to get started.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
