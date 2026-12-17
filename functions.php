<?php
 
 
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/') . '/';
session_name('a4_8435026_sess');
// 30 min
session_set_cookie_params(['lifetime' => 1800, 'path' => $base, 'httponly' => true]);   
session_start();
 
 
function h($s) {
	return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// for debugging as signup page doesn't pick up keeps giving error 
// fix: https://youtu.be/xSAyEDFLFTw 
// suggeted changes to function and prod_db
// only for db() to create a copy of a temp data file also make a similar change in proddata_db 
// network home folder ("database is locked"). data/a4.db is the seed/backup copy that gets copied

// a4
function db() {
	static $db = null;
	if ($db == null) {
		$live = '/tmp/a4_8435026_' . get_current_user() . '.db';
		if (!is_file($live)) {
			copy(__DIR__ . '/data/a4.db', $live);   
		}
		$db = new PDO('sqlite:' . $live);
		$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$db->setAttribute(PDO::ATTR_TIMEOUT, 5);
		$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
		$db->exec('PRAGMA foreign_keys = ON');
	}
	return $db;
}

// a4 run SQL with placeholders returning results
function q($sql, $args = [] ) {
	$st = db()->prepare($sql);
	$st->execute($args);
	return $st;
}

// who logged in , user, no user, admin?
$user = null; 
$userId = 0;
$isAdmin = false;

if(isset($_SESSION['uid'])) {
	$row = q('Select * FROM users WHERE id = ?', [$_SESSION['uid']])->fetch();
	if ($row && $row['pass_hash'] != '') {
        $user = $row['username'];
        $userId = (int)$row['id'];
        $isAdmin = $row['is_admin'] == 1;
    }
}

// tags of one product, as a plain array (used by show_cards and product.php)
function tags_of($id) {
    return q('SELECT tag FROM product_tags WHERE product_id = ? ORDER BY tag', [$id])->fetchAll(PDO::FETCH_COLUMN);
}

// getting the tags of the item for searchbar 
// displaying them in an array organized format
function get_tags() {
    $t = (isset($_GET['t']) && is_string($_GET['t'])) ? $_GET['t'] : '';
    return array_values(array_filter(explode(',', $t)));
}

// sereach bar which matches 
// https://www.youtube.com/watch?v=voZbt1eJs3E
// https://www.youtube.com/watch?v=kaOI6ibSMwo
function find_products($search, $tags) {
    $sql = 'SELECT * FROM products WHERE 1'; $args = [];
    foreach ($tags as $t) {
        $sql .= ' AND id IN (SELECT product_id FROM product_tags WHERE tag = ?)';
        $args[] = $t;
    }
    $search = trim(str_replace(['%', '_'], '', $search));
    if ($search != '') {
        $sql .= ' AND (name LIKE ? OR name LIKE ? OR id IN (SELECT product_id FROM product_tags WHERE tag LIKE ?))';
        array_push($args, "$search%", "% $search%", "$search%");
    }
    return q($sql . ' ORDER BY id', $args)->fetchAll();
}

// admin only clickable tags
function show_cards($rows, $tags) {
	global $isAdmin;
	if(!$rows){
		return '<p class="empty-message">No Match of Products</p>';
	}
	$out = '';
	$all = [];                                           // all tags in ONE query
foreach (q('SELECT product_id, tag FROM product_tags ORDER BY tag')->fetchAll() as $r) {
    $all[$r['product_id']][] = $r['tag'];
}

	foreach ($rows as $p) {
        $out .= '<div class="product-item box-1">'
              . '<a href="product.php?id=' . $p['id'] . '" class="grid-link"><img src="' . h($p['image']) . '" alt="' . h($p['name']) . '" class="grid-image">'
              . '<div class="product-title">' . h($p['name']) . ' - $' . number_format($p['price'], 2) . '</div></a><div class="tag-line">';
        foreach ((isset($all[$p['id']]) ? $all[$p['id']] : []) as $t) {
            if ($isAdmin) {
                $more = implode(',', array_unique(array_merge($tags, [$t])));
                $out .= '<a class="tag" href="products.php?t=' . urlencode($more) . '">' . h($t) . '</a>';
            } else {
                $out .= '<span class="tag">' . h($t) . '</span>';
            }
        }
        $out .= '</div><button class="wishlist-btn button2" data-id="' . $p['id'] . '">Add to WishList</button></div>';
    }
    return $out;
}

