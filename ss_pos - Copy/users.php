<?php
require_once 'includes/auth.php';
requireAdmin();
require_once 'includes/db.php';
require_once 'includes/header.php';

$message = '';

// Handle user creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password']; // You can hash this for real-world use
    $role = $_POST['role'];

    $stmt = $pdo->prepare("INSERT INTO user (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password, $role]);

    $message = "User '$username' added successfully.";
}

// Get all users
$users = $pdo->query("SELECT user_id, username, role FROM user")->fetchAll();
?>

<h2>User Management</h2>

<?php if ($message): ?>
    <p class="success"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="text" name="password" placeholder="Password" required>
    <select name="role" required>
        <option value="cashier">Cashier</option>
        <option value="admin">Admin</option>
    </select>
    <button type="submit">Add User</button>
</form>

<h3>Existing Users</h3>
<table>
    <thead>
        <tr><th>ID</th><th>Username</th><th>Role</th></tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['user_id'] ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= $u['role'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>
