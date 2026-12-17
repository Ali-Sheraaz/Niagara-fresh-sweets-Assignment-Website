<?php 

// To replace head banners with php so it loads with cookie
// Ali Sheraz, 8435026, A3
// Common banner acrros all pages  so like creating a .js and .css file isntead of having the same thing copied every page
// new admin stuff in banner + nightmode button 
?>

<header>
<div class = "header-banner">
<!-- login topright box -->
	<div class = "user-box">
	
	<?php if ($user): 
	// problem does say admin admin if logged in, 
	// making others admin work check in incognito, when banning it signs them out if they reload or change page
	
	?>
		Konichiwa or should I say hello , <?= h($user) ?><?= $isAdmin ? ' (admin)' : '' ?> | 
		
		<a href="logout.php" onclick="return confirm('Sign out? Your wishlist will still be saved!.');">Sign out</a>
		<?php else: ?>
			<a href = "login.php">Sign in</a> | <a href= "signup.php"> Sign up</a>
		<?php endif; ?>
	</div>
	
	<!-- add a button on the right side of the banner for nightmode 
	simple as trying to add a image and align and make small and clickable to muych work --!>
	<button type= "button" id="theme-toggle" class="theme-btn">Night mode</button>
	
	<h2><?= h($pageTitle) ?></h2>
	<p>Student 8435026, Ali's WebPage</p>
	</div>


<nav>
	<strong>Navigation links</strong>
	<div class="nav-container"><ul class="nav-menu">
		<li>Navigation Section:</li>
          <li><a href="index.php" class="button3">Index HomePage</a></li>
          <li><a href="products.php" class="button3">Sweet and Desserts</a></li>
		  <li><a href="wishlist.php" class="button3">View Wishlist</a></li>
          <li><a href="Contact.php" class="button3">Contact</a></li>
		  <?php if ($isAdmin): ?>
		  <li><a href="admin_products.php" class="button3">Admin Products Page</a></li>
		  <li><a href="admin_users.php" class="button3">Admin Manage User</a></li>
		
		<?php endif;?>
	
		</ul>
	</div>
</nav>
</header>
	