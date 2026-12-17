#!/usr/bin/php-cgi
<?php

// Ali SHeraz 8435026 A4
// attempting: to let admin only peopel to add and delerte products 
// changing it right in the data base so every users and page gets the update
// for testing purposes i made it easy to be admin and shows how to get admin on sign up page 

// to readd product refer back to the code so you can type out each box as each box is rquired
// and strugglign with trying to show up the product w/detail that you deleted 

require 'functions.php';

if (!$isAdmin) {
    http_response_code(404);
	// only show page TO ADMIN user if someone else then show nothing or 404?
    exit('Not found.');                              
}
 
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
 
    // add product 
    if ($action == 'add') {
		
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
		
        $desc = isset($_POST['description']) ? trim($_POST['description']) : '';
		
        $image = isset($_POST['image']) ? trim($_POST['image']) : '';
		
        $price = isset($_POST['price']) ? $_POST['price'] : '';
		
        $tags = isset($_POST['tags']) ? strtolower($_POST['tags']) : '';
		
        if ($name == '' || $desc == '' || $image == '' || !is_numeric($price) || $price < 0) {
            $msg = 'Fill in every box prices must be integers numbers .';
        } 
		
		else {
            q('INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)', [$name, $desc, $price, $image]);
            
			$newId = db()->lastInsertId();
            
            // tags box, easy to read 
			foreach (preg_split('/[\s,]+/', $tags, -1, PREG_SPLIT_NO_EMPTY) as $t) {
                $t = substr(preg_replace('/[^a-z0-9-]/', '', $t), 0, 20);
                
				if ($t != '') {
                    q('INSERT OR IGNORE INTO product_tags (product_id, tag) VALUES (?, ?)', [$newId, $t]);
                }
            }
            $msg = "Added $name.";
        }
    }
 
    // ---- deletion 
    if ($action == 'delete') {
		
        $pid = isset($_POST['id']) ? (int)$_POST['id'] : 0;
		
		//dletet from eveyrone list
        q('DELETE FROM wishlist WHERE product_id = ?', [$pid]); 
        q('DELETE FROM product_tags WHERE product_id = ?', [$pid]);
		
		// show/count how many rows delted 
        $gone = q('DELETE FROM products WHERE id = ?', [$pid])->rowCount(); 
		
        // doesnt let user delte the same product twice 
        $msg = $gone ? 'Product deleted.' : 'That product was already deleted.';
    }
}

$pageTitle = 'A4 Admin Manage Products';
$font = 'Cormorant Garamond';
include 'head.php';

?>
<main>

  <?php if ($msg): ?><p class="flash"><?= h($msg) ?></p><?php endif; ?>
  
  <h2>Add a product</h2>
  
  <form method="post" class="stack-form">
	<input type="hidden" name="action" value="add">
	<label>Name: <input name="name" maxlength="80" required></label>
	<label>Price: <input name="price" type="number" step="0.01" min="0" required></label>
	<label>Image file name or URL: <input name="image" placeholder="new-item.jpg" required></label>
	<label>Tags (separated by spaces or commas): <input name="tags" placeholder="pie fruit"></label>
	<label>Description: <textarea name="description" rows="3" required></textarea></label>
	<button class="button2" type="submit">Add</button>
  </form>
 
  <h2>All products</h2>
  
<?php foreach (q('SELECT * FROM products ORDER BY id')->fetchAll() as $p): ?>
	<div class="admin-row">
		<img src="<?= h($p['image']) ?>" alt="" style="width:70px;height:70px;object-fit:cover;">
		<div class="admin-info"><a href="product.php?id=<?= $p['id'] ?>"><?= h($p['name']) ?></a> - $<?= number_format($p['price'], 2) ?></div>
		<form method="post" onsubmit="return confirm('Delete this product? It also leaves every wishlist.');">
		<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>">
		<button class="button3" type="submit">Delete</button>
    </form>
  </div>
  
  <?php endforeach; ?>
  
</main>

<?php include 'footer.php'; ?>