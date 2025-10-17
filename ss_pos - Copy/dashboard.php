<?php
require_once 'includes/auth.php';
require_once 'includes/header.php';
?>

<h1>Welcome, <?= htmlspecialchars($user['username']) ?>!</h1>
<p>You are logged in as <strong><?= htmlspecialchars($role) ?></strong>.</p>

<?php require_once 'includes/footer.php'; ?>
