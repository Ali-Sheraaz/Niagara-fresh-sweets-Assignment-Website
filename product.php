#!/usr/bin/php-cgi
<?php 

// ALi sheraz 8435026
// instead of indiivual product 1-4 have product page show one product by url id
// same thing but for all prodcuts 1-n or 1-12 in this case. ex: product.php?id=5
// ADMIN CAN SEE FORMS, REMOVE TAAGS ON PROODUCTS TO KEEP IT SIMPLE

require 'functions.php';

$id = (int)($_GET['id'] ?? 0); /// turns the returning value into integer


// admin tag stuff
if($isAdmin && $_SERVER['REQUEST_METHOD'] == 'POST') {
	
	// tags into lowercase letters, numbers and - only, max 20 characters
    $tag = substr(preg_replace('/[^a-z0-9-]/', '', strtolower($_POST['tag'] ?? '')), 0, 20);
	
    if ($tag != '' && isset($_POST['add']))    q('INSERT OR IGNORE INTO product_tags (product_id, tag) VALUES (?, ?)', [$id, $tag]);
	
    if ($tag != '' && isset($_POST['remove'])) q('DELETE FROM product_tags WHERE product_id = ? AND tag = ?', [$id, $tag]);
	
    header('Location: product.php?id=' . $id); exit; // redirect
}

$p = q('SELECT * FROM products WHERE id = ?', [$id])->fetch(); // false if no product existance
if(!$p) {
http_response_code(404); 
}


$pageTitle = $p ? $p ['name'] : 'Product Not Found';
$font = 'Cormorant Garamond';
include 'head.php';

?>

<!DOCTYPE html>
<html>
<head>
<main>

<?php if ($p): ?>


<div class="individual-product-container" data-id="<?= h($p['id']) ?>">
	<h1 class="heading-box"><?= h($p['name']) ?></h1>
		<button class="wishlist-btn button2" data-id="<?= h($p['id']) ?>">Add to WishList</button>
			<p>Product ID: <?= h($p['id']) ?> | Price: $<?= number_format((float)$p['price'], 2) ?></p>
<div class="flex-section">
	<div class="autobox"><p class="flex-text"><?= h($p['description']) ?></p></div>
		<img src="<?= h($p['image']) ?>" alt="<?= h($p['name']) ?>" class="flex-image">
	</div>
</div>
<?php else: ?>
<h1> Product Not Found </h1>
<p> Sorry it dont exit. 
<a href = "products.php" class="button3">Back to product_overview</a></p>

<?php endif; ?>
</main>
<?php include 'footer.php'; ?>
</body>
</html>


  
  