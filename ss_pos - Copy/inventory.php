<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Handle Add Item
if (isset($_POST['add_item'])) {
    $stmt = $pdo->prepare("INSERT INTO inventory (product_name, category, price, quantity_in_stock) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['product_name'],
        $_POST['category'],
        $_POST['price'],
        $_POST['quantity']
    ]);
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM inventory WHERE inventory_id = ?");
    $stmt->execute([$_GET['delete']]);
}

// Fetch all items
$items = $pdo->query("SELECT * FROM inventory")->fetchAll();
?>

<h2>Inventory</h2>

<form method="post">
    <input type="text" name="product_name" placeholder="Product Name" required>
    <input type="text" name="category" placeholder="Category">
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit" name="add_item">Add Item</button>
</form>

<table>
    <thead>
        <tr>
            <th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= htmlspecialchars($item['category']) ?></td>
                <td><?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity_in_stock'] ?></td>
                <td><a href="?delete=<?= $item['inventory_id'] ?>" onclick="return confirm('Delete item?')">Delete</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>
