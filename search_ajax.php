#!/usr/bin/php-cgi
<?php

// ALi S 8435026
// A4
// gets called on every key typed in the serach bar, return sproduct as html so page doesn't reload 
 
require 'functions.php';
 
$tags = get_tags();
 
$q = (isset($_GET['q']) && is_string($_GET['q'])) ? $_GET['q'] : '';

echo show_cards(find_products($q, $tags), $tags);