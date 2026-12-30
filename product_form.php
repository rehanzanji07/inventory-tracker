<?php
require_once __DIR__ . '/includes/auth.php'; require_login(); verify_csrf();
$id=(int)($_GET['id']??0);$product=['name'=>'','sku'=>'','category'=>'','supplier_id'=>'','cost_price'=>'','selling_price'=>'','quantity'=>0,'low_stock_level'=>5,'description'=>''];
if($id){$st=$pdo->prepare('SELECT * FROM products WHERE id=?');$st->execute([$id]);$found=$st->fetch();if(!$found){flash('Product not found.','error');header('Location: products.php');exit;}$product=$found;}
$suppliers=$pdo->query('SELECT id,name FROM suppliers ORDER BY name')->fetchAll();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $product['name']=trim($_POST['name']??'');$product['sku']=trim($_POST['sku']??'');$product['category']=trim($_POST['category']??'');$product['supplier_id']=$_POST['supplier_id']?:null;$product['cost_price']=$_POST['cost_price']??0;$product['selling_price']=$_POST['selling_price']??0;$product['low_stock_level']=$_POST['low_stock_level']??5;$product['description']=trim($_POST['description']??'');
  if($product['name']===''||$product['sku']===''||!is_numeric($product['cost_price'])||!is_numeric($product['selling_price'])||(float)$product['cost_price']<0||(float)$product['selling_price']<0){$error='Enter a product name, SKU and valid non-negative prices.';}
  else{
    try{
      if($id){$st=$pdo->prepare('UPDATE products SET name=?,sku=?,category=?,supplier_id=?,cost_price=?,selling_price=?,low_stock_level=?,description=? WHERE id=?');$st->execute([$product['name'],$product['sku'],$product['category'],$product['supplier_id'],$product['cost_price'],$product['selling_price'],max(0,(int)$product['low_stock_level']),$product['description'],$id]);}
      else{$st=$pdo->prepare('INSERT INTO products(name,sku,category,supplier_id,cost_price,selling_price,quantity,low_stock_level,description) VALUES(?,?,?,?,?,?,0,?,?)');$st->execute([$product['name'],$product['sku'],$product['category'],$product['supplier_id'],$product['cost_price'],$product['selling_price'],max(0,(int)$product['low_stock_level']),$product['description']]);}
      flash($id?'Product updated successfully.':'Product added successfully.');header('Location: products.php');exit;
    }catch(PDOException $ex){$error=$ex->getCode()==='23000'?'That SKU is already in use.':'Unable to save product. Check the information and try again.';}
  }
}
$pageTitle=$id?'Edit product':'Add product';require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div><h2><?= e($pageTitle) ?></h2><p class="muted">Enter product details. Stock quantity is adjusted through Stock In / Out.</p></div><a class="btn secondary" href="products.php">← Back to products</a></div>
<div class="form-card"><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-grid">
<div class="field"><label>Product name *</label><input name="name" value="<?= e($product['name']) ?>" required></div>
<div class="field"><label>SKU / Product code *</label><input name="sku" value="<?= e($product['sku']) ?>" required></div>
<div class="field"><label>Category</label><input name="category" value="<?= e($product['category']) ?>" placeholder="e.g. Electronics"></div>
<div class="field"><label>Supplier</label><select name="supplier_id"><option value="">No supplier selected</option><?php foreach($suppliers as $s): ?><option value="<?= (int)$s['id'] ?>" <?= (string)$product['supplier_id']===(string)$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Cost price (₹) *</label><input type="number" name="cost_price" min="0" step="0.01" value="<?= e((string)$product['cost_price']) ?>" required></div>
<div class="field"><label>Selling price (₹) *</label><input type="number" name="selling_price" min="0" step="0.01" value="<?= e((string)$product['selling_price']) ?>" required></div>
<div class="field"><label>Low stock alert level</label><input type="number" name="low_stock_level" min="0" value="<?= (int)$product['low_stock_level'] ?>" required></div>
<div class="field full"><label>Description / Notes</label><textarea name="description"><?= e($product['description']) ?></textarea></div>
</div><div class="form-actions"><button class="btn">Save product</button><a class="btn secondary" href="products.php">Cancel</a></div></form></div>
<?php require __DIR__.'/includes/footer.php'; ?>
