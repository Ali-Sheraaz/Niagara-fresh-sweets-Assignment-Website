<?php
// replaces <head> block of the pages with the custom fonts thmees + bannerphp also holds the $pagetitle
// ALi SHERAZ 84352026 

$font = $font ?? 'Playfair Display';
?>

<!DOCTYPE html>
<html lang = "en">
<head>

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
	<title><?= h($pageTitle) ?></title>
	
	 <script>
	 if (localStorage.getItem('a4_theme') == 'dark') 
		 document.documentElement.setAttribute('data-theme', 'dark');
</script>

	<!-- When a website includes a Google Font (via fonts.googleapis.com), the browser makes a secondary request to fonts.gstatic.com to download the actual typeface files. 
	These requests can impact page load times if a site uses multiple heavy font families or weights --!>
	
	<link rel="stylesheet" href="styless.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=<?= str_replace(' ', '+', $font) ?>:wght@400;700&display=swap" rel="stylesheet">
	
	<style>
		
		* {
		font-family: '<?= $font ?>', 'Times New Roman', Times, serif;
		font-size: 12pt;
		font-weight: bold;
		}
	</style>	
  
  
</head>
<body><!-- Student 8435026, Ali's Webpage! -->
	
	<!-- replacs header section -->
  <?php if(empty($print)) include 'Banner.php'; ?>
  
  
