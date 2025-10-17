<?php
require_once 'includes/auth.php';
requireAdmin();
require_once 'includes/db.php';
require_once 'includes/header.php';

// Fetch all sales with item details
$stmt = $pdo->query("
    SELECT s.sale_date, u.username, i.product_name, sd.quantity, sd.price_each
    FROM sales s
    JOIN sales_detail sd ON s.sales_id = sd.sales_id
    JOIN inventory i ON sd.inventory_id = i.inventory_id
    JOIN user u ON s.user_id = u.user_id
    ORDER BY s.sale_date DESC
");

$sales = $stmt->fetchAll();
?>

<h2>Sales Reports</h2>
<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Sold By</th>
            <th>Item</th>
            <th>Quantity</th>
            <th>Price Each</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($sales as $s): ?>
            <tr>
                <td><?= $s['sale_date'] ?></td>
                <td><?= htmlspecialchars($s['username']) ?></td>
                <td><?= htmlspecialchars($s['product_name']) ?></td>
                <td><?= $s['quantity'] ?></td>
                <td>₱<?= number_format($s['price_each'], 2) ?></td>
                <td>₱<?= number_format($s['price_each'] * $s['quantity'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>
