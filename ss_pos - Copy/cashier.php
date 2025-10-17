<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Process Sale
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $selected = $_POST['items'] ?? [];

    if (!empty($selected)) {
        try {
            $pdo->beginTransaction();

            $total = 0;

            // Insert into sales (without user_id)
            $stmt = $pdo->prepare("INSERT INTO sales (total_amount) VALUES (?)");
            $stmt->execute([0]); // Placeholder total
            $salesId = $pdo->lastInsertId();

            foreach ($selected as $invId => $qty) {
                if ($qty <= 0) continue;

                $itemStmt = $pdo->prepare("SELECT * FROM inventory WHERE inventory_id = ?");
                $itemStmt->execute([$invId]);
                $item = $itemStmt->fetch();

                if (!$item) {
                    throw new Exception("Item with ID $invId not found.");
                }

                // 🚨 New validation: prevent buying more than stock
                if ($qty > $item['quantity_in_stock']) {
                    throw new Exception("Not enough stock for " . htmlspecialchars($item['product_name']) . ".");
                }

                $lineTotal = $item['price'] * $qty;
                $total += $lineTotal;

                // Insert into sales_detail
                $detailStmt = $pdo->prepare("INSERT INTO sales_detail (sales_id, inventory_id, quantity, price_each) VALUES (?, ?, ?, ?)");
                $detailStmt->execute([$salesId, $invId, $qty, $item['price']]);

                // Update inventory
                $updateStmt = $pdo->prepare("UPDATE inventory SET quantity_in_stock = quantity_in_stock - ? WHERE inventory_id = ?");
                $updateStmt->execute([$qty, $invId]);
            }

            // Update total in sales
            $pdo->prepare("UPDATE sales SET total_amount = ? WHERE sales_id = ?")->execute([$total, $salesId]);

            $pdo->commit();
            echo "<p class='success'>Sale completed! Total: ₱" . number_format($total, 2) . "</p>";
        } catch (Exception $e) {
            $pdo->rollBack();
            echo "<p class='error'>Sale failed: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}

// Fetch items
$items = $pdo->query("SELECT * FROM inventory WHERE quantity_in_stock > 0")->fetchAll();
?>

<h2>Cashier</h2>
<form method="post">
    <table>
        <thead>
            <tr><th>Item</th><th>Price</th><th>Stock</th><th>Quantity to Buy</th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td>₱<?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity_in_stock'] ?></td>
                <td>
                    <input type="number" name="items[<?= $item['inventory_id'] ?>]" min="0" max="<?= $item['quantity_in_stock'] ?>">
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <button type="submit" name="checkout">Checkout</button>
</form>

<?php require_once 'includes/footer.php'; ?>
