<?php
require_once __DIR__ . '/includes/auth.php'; require_login(); verify_csrf();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: products.php');exit;}
$id=(int)($_POST['id']??0);
try{$st=$pdo->prepare('DELETE FROM products WHERE id=?');$st->execute([$id]);flash($st->rowCount()?'Product deleted.':'Product not found.',$st->rowCount()?'success':'error');}
catch(PDOException $e){flash('Could not delete product because it is referenced by records.','error');}
header('Location: products.php');exit;
