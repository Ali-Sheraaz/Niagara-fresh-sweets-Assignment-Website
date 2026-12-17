#!/usr/bin/php-cgi
<?php

// Ali Shersaz, 8435026 A4
// takes POST requst from script.js file and decides which lists changed.
// used https://www.stanza.dev/courses/php-api-development/rest-fundamentals/php-api-development-json-handling for help

ini_set('display_errors', '0');
require 'functions.php';
header('Content-Type: application/json');

// return product in one row
function load_product($id) {
	return q('SELECT * FROM products WHERE id =?', [(int)$id])->fetch();
}



// keeep the ids of products no dups
function clean_ids($arr) {
	$r = [];
	if (!is_array($arr)) {
		return $r;
	}
	foreach ($arr as $i) {
		if ((is_string($i) || is_int($i)) && ctype_digit((string)$i) && load_product($i) && !in_array((string)$i, $r, true)) {
            $r[] = (string)$i;
        }
    }
	return $r;
}

function load_list($uid) {
	return clean_ids(q('SELECT product_id FROM wishlist WHERE user_id = ? ORDER BY product_id',[$uid])->fetchAll(PDO::FETCH_COLUMN));
}


// reads the page input 
$action = isset($_POST['action']) ? $_POST['action'] : '';
$id = isset($_POST['id']) ? $_POST['id'] : '';

if (!is_string($id)) { $id = ''; }
$raw = (isset($_POST['ids']) && is_string($_POST['ids'])) ? $_POST['ids'] : '[]';
// the list of product ids from the page
$ids = clean_ids(json_decode($raw, true));          


/// display products name price iamge for wishsh page
if($action === 'products') {
	
	$products = [];
	foreach($ids as $i) {
		$products[] = load_product($i);
	}
	echo json_encode(['ok' => true, 'products' => $products]);
	exit;
}

// if 
if (!$user) {
	http_response_code(401); 
	echo json_encode(['ok' => false, 'error' => 'login']); exit; 
}

// saving wishlist data to user's.

//  if the product already saved, then do nothing
$insert = 'INSERT OR IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)';

	
	// add prod to wish
	if($action === 'add' && load_product($id)){
		q($insert, [$userId, (int)$id]);
	}
	// remove prod
	if($action === 'remove') {
		q('DELETE FROM wishlist WHERE user_id = ? AND product_id = ?', [$userId, (int)$id]);
	}
	
	if($action === 'merge') {
		foreach ($ids as $i) {
        q($insert, [$userId, (int)$i]);
    }
}
// send back current list every time
echo json_encode(['ok' => true, 'list' => load_list($userId)]);