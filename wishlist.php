#!/usr/bin/php-cgi
<?php 
// Ali sheraz
// 8435026 A4
// simialr to A3
// https://youtu.be/3DtVikrAItk 
// https://youtu.be/5MmEUWfuZFk?list=PLWCLxMult9xd7hF3sTS0zIqKTnyGlm6Lq
require 'functions.php';
$print = isset($_GET['print']);
$pageTitle = 'A4 Wishlist'; 
$font = 'Merriweather';
include 'head.php';

?>


<!-- Student 8435026, Ali's Webpage! -->


  
<main style = "max-width: 800px; margin: 0 auto; padding: 20px;">

<!-- A4 --!>
<?php if ($print): ?>
	<h2> WIshlist<?=$user ?' for ' . h($user) : '' ?> - Nigara Fresh Sweets</h2>
	<p><button class="button2" onclick="window.print()"> Print Page</button> <a class="button3" href="wishlist.php">Back</a></p>

<?php else: ?>
	<h2> Current Selection: </h2>
	<p><?= $user ? 'Saved on the server for ' . h($user) . '.' : 
	'Saved in this browser. <a href="login.php">Sign in</a> to keep it on the server.' ?></p>
	<p><a class="button3" href="wishlist.php?print=1" target="_blank">Printable Version</a></p>
	
<?php if ($user): ?>
  <!-- shareable link: built from servver and shows only the name and wishlist -->
  
  <p>Share your wishlist!!!:
     <input readonly size="55" onclick="this.select()"
        value="<?= h((empty($_SERVER['HTTPS']) ? 'http' : 'https') . '://' . $_SERVER['HTTP_HOST'] . $base . 'share.php?user=' . urlencode($user)) ?>"></p>
	<?php endif; ?>

<?php endif; ?>
	<div id="wishlist-container"></div>

  </main>

<?php include 'footer.php'; ?>







