#!/usr/bin/php-cgi
<?php
// Ali SHeraz, 8435026 A4
// NOTE for self: remove the 'reemenber' and make the session simpler as no DATA_DIR and its a named session
// SIneplr sign in with no token delting just ending session 
// 
// server list

require 'functions.php';

$_SESSION = [];

//end session
session_destroy();

// expire cookie after set time
setcookie(session_name(), '', time() - 3600, $base);


header('Location: index.php'); exit;
