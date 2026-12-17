#!/usr/bin/php-cgi
<?php

// Ali SHeraz 8435026
// new overhhaul with tags + serach box bar better ui as well

require 'functions.php';
$pageTitle = 'Sweet and Desserts'; 
$font = 'Cormorant Garamond';
$search = trim((string)($_GET['q'] ?? ''));
$tags = get_tags();

include 'head.php';

?>

<main>

<!-- serach bar -->
<div class= "serach-bar">
	<label for= "serach-input">Search: </label>

	<!--let prodscript.js keep the tags while user types -->
	<input id = "search-input" type="search" maxlength="60" placeholder="name or tag, ex: pie, choc"
		value="<?= h($search) ?>" data-tags="<?= h(implode(',', $tags)) ?>" autocomplete="off">
		</div>
		
		
	<!-- one chip per chosen tag; the x link reloads the page with that tag taken out -->
  <div class="chips">
  <?php foreach ($tags as $t): ?>
    <span class="chip"><?= h($t) ?> <a href="products.php?t=<?= urlencode(implode(',', array_diff($tags, [$t]))) ?>" title="Remove filter">&times;</a></span>
  <?php endforeach; ?>
  </div>
 
  <!-- replaced the json file fixed product list with the php one which uses serach_ajaxc -->
  <div id="product-grid" class="product-grid"><?= show_cards(find_products($search, $tags), $tags) ?>
  </div>
</main>


<!-- replacing footer and script -->
  <?php include 'footer.php'; ?>

