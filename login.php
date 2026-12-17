#!/usr/bin/php-cgi
<?php

// Ali Sheraz 8435026 stuff  A4
// login php to handle login user name and redirect them to index 
// username + password for A4, previosiuly only username for A4
// https://youtu.be/WYufSGgaCZ8

require 'functions.php';

$error = '';
	
	// runs when form submitted
	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		$name = (isset($_POST['username']) && is_string($_POST['username'])) ? trim($_POST['username']) : '';
		$pass = (isset($_POST['password']) && is_string($_POST['password'])) ? $_POST['password'] : '';
		$row = q('SELECT * FROM users WHERE username = ?', [$name])->fetch();
		
		if(!$row || !password_verify($pass, $row['pass_hash'])) {
		$error = 'Wrong username or pass';
		}
		else {
			session_regenerate_id(true);
			$_SESSION['uid'] = $row['id'];
			header('Location: index.php'); exit;
		}		
	}
	
		
	$pageTitle = 'Sign in';
	include 'head.php';
	?>

<!--page styling:
inlcuding heading, show what they logged in as, errors if any, fotter, and all that -->

<main style="max-width:500px; margin:0 auto;">

	<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
	
	<!-- now showing both username and password UI for sign in-->
	<form method="post" class="stack-form">
	<label> Username: <input name="username" maxlength="40" required></label>
	<label> Password: <input name="password" type="password" required></label>
	<button class="button2" type="submit">Sign in</button>
	</form>
	
	<!-- takes them to signin page if no account  --!>
	<p> No account yet? click here to sign in! <a href="signup.php"> Sign in </a></p>
	<div class="legend">Demo admin login<br>Username: admin<br>Password: iamAdmin182</div>

</main>

<?php include 'footer.php'; ?>

