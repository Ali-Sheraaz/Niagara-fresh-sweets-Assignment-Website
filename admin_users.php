#!/usr/bin/php-cgi
<?php

// A4 Ali Sheraz 8435026
// ADMIN ONLY. List users, ban them, make or remove admins.
// A command called "Ban" = clear the password hash aka [empty hash can never match a password]. 
// admin can no see password only the hashes for it
// only hashes are stored.
// AFTER: admin can see if its user, can see name, cannot unban so careful

/*
https://youtu.be/wODW8RLBPt0
https://youtu.be/45UduehYl2M
https://youtu.be/2y77hhwqopM
*/

require 'functions.php';

if (!$isAdmin) { 
http_response_code(404); exit('Not found.'); 
}
 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
	$action = $_POST['action'] ?? '';
	// nobody can change their own account here
        // is_admin = 0 
    if ($id != $userId) {
        if ($action == 'ban') {
			
			q("UPDATE users SET pass_hash = '' WHERE id = ? AND is_admin = 0", [$id]);
		}
        // AND pass_hash <> '': a banned user can't be promoted
        if ($action == 'make_admin') {
			q("UPDATE users SET is_admin = 1 WHERE id = ? AND pass_hash <> ''", [$id]);
		}
		
        if ($action == 'remove_admin') {
			q('UPDATE users SET is_admin = 0 WHERE id = ?', [$id]);
		}
    }
}
 
$pageTitle = 'A4 Admin Mange Users';
$font = 'Merriweather';
include 'head.php';
?>

<main>
  <table class="data-table">
	<tr><th>ID</th><th>Username</th><th>Role</th><th>Status</th><th>Actions</th></tr>
    <?php foreach (q('SELECT * FROM users ORDER BY id')->fetchAll() as $u): ?>
    <tr>
		<td><?= $u['id'] ?></td>
		<td><?= h($u['username']) ?></td>
		<td><?= $u['is_admin'] ? 'Admin' : 'User' ?></td>
		<td><?= $u['pass_hash'] == '' ? 'Banned' : 'Active' ?></td>
      <td>

<?php if ($u['id'] != $userId && $u['pass_hash'] != ''): ?>
	<form method="post" class="inline-form">
		<input type="hidden" name="id" value="<?= $u['id'] ?>">
        <button class="button2" name="action" value="<?= $u['is_admin'] ? 'remove_admin' : 'make_admin' ?>"><?= $u['is_admin'] ? 'Remove admin' : 'Make admin' ?></button>

<?php if (!$u['is_admin']): ?><button class="button3" name="action" value="ban" onclick="return confirm('You sure you wanna ban this user??? Their password is cleared.');">Ban</button><?php endif; ?>

</form>
	<?php endif; ?>
    </td>
    </tr>
    <?php endforeach; ?>
  </table>
</main>

<?php include 'footer.php'; ?>
 