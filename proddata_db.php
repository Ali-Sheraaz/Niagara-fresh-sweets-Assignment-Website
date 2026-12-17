<?php
// Ali SHeraz 8435026 blah blah
// Rebio;ds the data in a table format simimlar to the table and coloumn in sqlite
/// proddata
header('Content-type: text/plain');

// moved from functions to here
// moves the file to data folder with set persmiiosn
// fix: https://youtu.be/xSAyEDFLFTw:
	// having issues with signup page where it would take the input yet return back an error and would not stor ethe username and data this should avoid it
 

$live = '/tmp/a4_8435026_' . get_current_user() . '.db';   // copy on local 
$seed = __DIR__ . '/data/a4.db';                           // copy that gets submitted

if(!is_dir(__DIR__ . '/data')) mkdir(__DIR__ . '/data', 0777);
if(is_file($live)) unlink($live);
if(is_file($seed)) unlink($seed);

$db = new PDO('sqlite:' . $live);
$db -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');       


// the tables
// user, products, product tags, and wishlist
$db->exec("

CREATE TABLE users (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  username  TEXT NOT NULL UNIQUE COLLATE NOCASE,   -- no camel case so  (Ali and ali count same)
  pass_hash TEXT NOT NULL,                         -- hashed password, Empty text = banned
  is_admin  INTEGER NOT NULL DEFAULT 0             --  1 = admin
);
CREATE TABLE products (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  name        TEXT NOT NULL,
  description TEXT NOT NULL,
  price       REAL NOT NULL,
  image       TEXT NOT NULL                        -- file name
);
CREATE TABLE product_tags (                        -- product can have many tags
  product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
  tag        TEXT NOT NULL,
  PRIMARY KEY (product_id, tag)
);
CREATE TABLE wishlist (                            -- one row per (user, product) the user saved
  user_id    INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
  PRIMARY KEY (user_id, product_id)                -- the same product can't be in a wishlist twice
);
");

// admin account with password_hash()
$db-> prepare('INSERT INTO users (username, pass_hash, is_admin) VALUES (?, ?, 1)')
	->execute(['admin', password_hash('iamAdmin182', PASSWORD_DEFAULT)]);
	
// 12 products with their name, price , depcriotn and stuff, tags 
// for pricing for easyness iam jst gonna this format
// Prices: pies $20-25, cakes $10-19, drinks $5-8, everything else $25-30.
// reduced product depscriotn to 2 sentances since i have lot more products
// [displayname, price, decspruionb, image name so it renders, tags]

$products = [
 ['Traditional Tourtière', 20.99,
  'The traditional French-Canadian Tourtière is a beautifully spiced pork and beef pie baked inside a golden, flaky pastry crust. Slow-simmered with sage, clove and nutmeg, it brings authentic winter warmth straight to your family dinner table.',
  'TraditionalTourtiere.jpg', 'pie savory meat'],
 ['Beef Pot Roast Pie', 22.99,
  'Our slow-cooked Beef Pot Roast Pie packs tender beef, root vegetables and rich gravy beneath a delicate, hand-crimped crust. Every bite delivers comforting home-style flavour made from fresh, locally sourced ingredients.',
  'BeefPie.jpg', 'pie savory meat'],
 ['Apple Pie', 21.99,
  'Crisp Niagara apples are tossed with cinnamon and brown sugar, then baked under a golden lattice until bubbling. Serve it warm from the oven for a classic taste of the orchard.',
  'AppleCrumblePie.jpg', 'pie dessert fruit'],
 ['Raspberry Pie', 23.99,
  'Tart raspberries are folded into a sweet, glossy filling and baked inside a buttery, flaky crust. A light dusting of sugar on top makes this a bright and fruity favourite.',
  'pie_raspberry.webp', 'pie dessert fruit'],
 ['Chocolate Pudding', 26.99,
  'Silky chocolate pudding made from high-quality dark chocolate and fresh farm cream, chilled until perfectly smooth. Each cup is finished with a light swirl of whipped cream.',
  'ChocPudding.jpg', 'chocolate dessert pudding'],
 ['Strawberry Cake', 14.99,
  'Light vanilla sponge layers are filled with fresh strawberries and whipped cream, then finished with a sweet strawberry glaze. It is a soft and fruity centrepiece for any celebration.',
  'StrawberryCake.jpg', 'strawberry cake dessert fruit'],
 ['Strawberry Pie', 24.99,
  'Juicy fresh strawberries are set in a sweet glaze inside a crisp, flaky pie crust. Chilled and served with whipped cream, it tastes like a Niagara summer.',
  'StrawberryPie.jpg', 'pie strawberry dessert fruit'],
 ['Cappuccino', 5.99,
  'A rich double shot of espresso is topped with velvety steamed milk and a thick layer of foam. Smooth, bold and made fresh to order.',
  'CappuccinoDrink.jpg', 'drink coffee hot'],
 ['Cheesecake', 18.99,
  'Creamy baked cheesecake rests on a buttery graham cracker crust and is finished with a smooth, golden top. Rich yet light, it pairs perfectly with a fresh fruit topping.',
  'Cheesecake.jpg', 'cheesecake cake dessert'],
 ['Cookie Butter Ice Cream', 27.99,
  'Cold, creamy vanilla ice cream is swirled with spiced cookie butter and crunchy cookie crumbles. Every spoonful balances warm cinnamon flavour with a sweet, frozen finish.',
  'Cookiebutter_icecream.jpg', 'icecream frozen dessert'],
 ['Chocolate Hazelnut Cake', 17.99,
  'Moist chocolate cake layers are filled with smooth hazelnut cream and covered in a rich chocolate ganache. Toasted hazelnuts on top add a crunchy, nutty finish.',
  'Hazelnut_cake.jpg', 'chocolate hazelnut cake dessert'],
 ['Karak Chai', 6.49,
  'Strong black tea is simmered with cardamom and creamy milk until it turns golden and fragrant. Sweet, spicy and warming, it is the perfect cup for a cold Niagara day.',
  'Karak_chai.jpg', 'drink tea hot'],
];

// the last part of the array it takes the string in ' ' and sperates each word with , creating tags
foreach($products as $p) {
	$db->prepare('INSERT into productS (name, price, description, image) VALUES (?, ?, ?, ?)')
		->execute([$p[0], $p[1], $p[2], $p[3]]);
	$id = $db->lastInsertId();	//id SQlite 
	foreach(explode(' ', $p[4]) as $tags) { // 'pie savory meat' -> pie, savory, meat
	$db->prepare('INSERT INTO product_tags (product_id, tag) VALUES (?, ?)')->execute([$id, $tags]);
	}
}
$db = null;
copy($live, $seed);
chmod($live, 0666);
chmod($seed, 0666);

echo 'Done: ' . count($products) . " products. Admin Login: admin / iamAdmin182\n";