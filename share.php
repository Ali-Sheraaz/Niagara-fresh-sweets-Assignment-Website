#!/usr/bin/php-cgi
<?php

// A4 Ali S 8435026
// lets you share the wishlist in readonly format, shows name and products
// add to cart does nothing mainly for looks  
// afterting testing shows whos wishlish it is, but afte ryou change page it removes the user.wish page and goes back to local/signin

require 'functions.php';

$name = (isset($_GET['user']) && is_string($_GET['user'])) ? trim($_GET['user']) : '';

// empty pass hash aka banned users count as "not found"
$owner = q("SELECT id, username FROM users WHERE username = ? AND pass_hash <> ''", [$name])->fetch();

if (!$owner) {
    http_response_code(404);
}

$pageTitle = $owner ? $owner['username'] . "'s Wishlist" : 'Wishlist not found';
$font = 'Merriweather';
include 'head.php';

?>

<main style="max-width: 800px; margin: 0 auto; padding: 20px;">

<?php if (!$owner): ?>

  <h2>That wishlist doesn't exist.</h2>
  
<?php else:
  // matching wishlist rows with its products
  $items = q('SELECT p.* FROM wishlist w JOIN products p ON p.id = w.product_id WHERE w.user_id = ? ORDER BY p.id', 
  [$owner['id']])->fetchAll();
  
  if (!$items) {
	  echo '<div class="empty-message">This wishlist is empty.</div>';
  }
  foreach ($items as $p): ?>
  
  <div class="wishlist-summary-item">
    <img src="<?= h($p['image']) ?>" alt="" style="width:70px;height:70px;object-fit:cover;">
    <a class="wishlist-item-title" href="product.php?id=<?= $p['id'] ?>"><?= h($p['name']) ?> - $<?= number_format($p['price'], 2) ?></a>
    <button type="button" class="button2">Add to cart</button>
  
</div>
  
	<?php endforeach; ?>
		<aside class="share-note">"Add to cart" is a quality-of-life button. Mainly for looks does anything.</aside>
<?php endif; ?>

</main>

<?php include 'footer.php'; ?>