#!/usr/bin/php-cgi
<?php
// Ali Sheraz | rw24zt | 8435026 | COSC 2P89 A4
// diag.php: run this FIRST. Shows the PHP version and whether SQLite and the data/ folder work.
header('Content-Type: text/plain');
echo "PHP version: " . PHP_VERSION . "\n";
echo "pdo_sqlite: " . (extension_loaded('pdo_sqlite') ? 'yes' : 'NO') . "\n";
echo "data/ exists: " . (is_dir(__DIR__ . '/data') ? 'yes' : 'no (proddata_db.php will create it)') . "\n";
echo "data/ writable: " . (is_writable(__DIR__ . '/data') ? 'yes' : 'NO (run: chmod 777 data)') . "\n";
echo "database exists: " . (is_file(__DIR__ . '/data/a4.db') ? 'yes' : 'no (run proddata_db.php)') . "\n";