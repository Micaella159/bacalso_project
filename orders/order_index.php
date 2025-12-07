<?php
include '../database.php';

$sql = "SELECT o.order_id, o.order_date, c.email AS customer_name, IFNULL(SUM(oi.quantity),0) AS total_items
     FROM orders o
     LEFT JOIN customers c ON c.customer_id = o.customer_id
     LEFT JOIN order_items oi ON oi.order_id = o.order_id
     GROUP BY o.order_id
     ORDER BY o.order_id DESC";

$result = null;
try {
    $result = $conn->query($sql);
} catch (mysqli_sql_exception $e) {
    echo '<h3>Database query error</h3>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . "\n\nSQL: " . htmlspecialchars($sql) . '</pre>';
    exit;
}
if (!$result) {
    echo '<h3>Database query error</h3>';
    echo '<pre>' . htmlspecialchars($conn->error) . "\n\nSQL: " . htmlspecialchars($sql) . '</pre>';
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="topbar">
        <div class="topbar-inner container">
            <div class="brand"><h1>Zev Store</h1></div>
            <nav class="topnav">
                <a href="../index.php">Products</a>
                <a href="../categories/manage_categories.php">Categories</a>
                <a href="../customers/customers_index.php">Customers</a>
                <a href="index.php">Orders</a>
            </nav>
            <div class="top-actions"></div>
        </div>
    </div>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="margin: 0;">All Orders</h2>
            <a href="add_order.php" class="btn btn-primary" style="text-decoration: none;">Create Order</a>
        </div>

        <table class="table">
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Items</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td>#<?=$row['order_id']?></td>
            <td><?=htmlspecialchars($row['customer_name'] ?: 'Unknown')?></td>
            <td><?=$row['order_date']?></td>
            <td><?=$row['total_items'] ?: 0?></td>
            <td class="actions">
                <a class="btn btn-secondary" href="view_order.php?id=<?=$row['order_id']?>">View</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
