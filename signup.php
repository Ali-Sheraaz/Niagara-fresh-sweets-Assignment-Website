#!/usr/bin/php-cgi
<?php

// Ali SHeraz , 8435026
// create new acount and storing password as hash
// signup
// https://www.youtube.com/watch?v=hQPBeS4xlxg
// https://youtu.be/y-ZbTRcH3v4
// https://youtu.be/2MpZwFoBPjQ
require 'functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  
	$name = trim($_POST['username'] ?? '');
	$pass = $_POST['password'] ?? '';
	
	
	// add resictations and give error if
    if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $name)) {
        $error = 'Username: 1-40 letters, numbers, - or _ only.';
		
    } 
	elseif (strlen($pass) < 4) {
        $error = 'Password must be at least 4 characters.';
    } 
	elseif ($pass != ($_POST['password2'] ?? '')) {
        $error = 'Passwords not match.';
    } 
	elseif (q('SELECT id FROM users WHERE username = ?', [$name])->fetch()) {
        $error = 'MEHHH USERNAME ALREADY TAKEN, CHOSE ANOTHER!!.';  // names can't conflict with existing names
	}
	
	else {
		q('INSERT INTO users (username, pass_hash) VALUES (?, ?)', [$name, password_hash($pass, PASSWORD_DEFAULT)]);
		session_regenerate_id(true);                 // new session id on login 
        $_SESSION['uid'] = db()->lastInsertId();     
        header('Location: index.php'); exit;
	}		
}

$pageTitle = 'Sign Up';
include 'head.php';
?>

<main style="max-width:500px; margin:0 auto;">

	<?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
	
	<!-- now showing both username and password UI for sign in-->
	<form method="post" class="stack-form">
	<label> Username: <input name="username" maxlength="40" required></label>
	<label> Password: <input name="password" type="password" required></label>
	<label> Retype Password: <input name="password2" type="password" required></label>
	<button class="button2" type="submit"> Create account</button>
	</form>
	
</main>

<?php include 'footer.php'; ?>

