#!/usr/bin/php-cgi

<?php 
// A4
// ALi Sheraz 8435206

require 'functions.php'; $pageTitle = 'A4 Index Homepage'; 
include 'head.php';

/* USED for for php and cookies: vids, slides, labs, some listed below
	https://www.php.net/manual/en/language.functions.php
	https://youtu.be/SBFO5bIDYHQ
	https://www.youtube.com/watch?v=JXKQmIpjRTk
	https://www.php.net/manual/en/function.dir.php
	https://httpd.apache.org/docs/current/howto/htaccess.html
	
	*/
	
?>

  <main>
  
<!-- Student 8435026, Ali's Webpage! -->

    <h1> About Niagara Fresh Sweets </h1>
    <p> <div class = "autobox">
      Welcome to Niagara Fresh Sweets, your local destination for premium, handcrafted confections in the heart 
      of the Niagara region! We specialize in small-batch treats made from locally sourced fruit, fresh farm dairy, 
      and high-quality chocolate. From our signature fruit tarts to artisan fudges and seasonal pastries, everything 
      we bake is crafted with care to bring a sweet touch of Niagara straight to your table.
    </p> 
	</div>


    <h1> Traditional French-Canadian Tourtière  </h1>
    <div class="flex-section">
		<div class = "autobox">
	<p class="flex-text">
        The traditional French-Canadian Tourtière, a beautifully spiced meat pie baked inside a golden, 
		flaky golden-brown pastry crust. Alongside this classic holiday centerpiece, we offer hearty comfort 
		staples like our slow-cooked Beef Pot Roast Pie and the rich Turkey Dinner Pie. Each recipe brings 
		together fresh, locally sourced ingredients tucked beneath a delicate, hand-crimped dough designed to 
		trap a perfectly rich filling sauce. For a unique flavor twist, customers can also explore our savory 
		Butter Chicken or comforting Sweet Potato & Bean options tailored for cozy family dinners. Whether you 
		take home a frozen pie to bake fresh or grab a slice hot from the oven, our rustic variety brings 
		traditional home-style warmth straight to your dining table.
      </p> </div> 
      <!-- image -->
      <img src="dinner-pie_tourtiere.webp" alt="Sweets Showcase Picture" class="flex-image">
    </div>

    <p>Hungry? Visit <a href="products.php">Sweets and Desserts</a>. Questions? Click <a href="Contact.php">Contact</a>.</p>
  </main>

  <?php include 'footer.php'; ?>

