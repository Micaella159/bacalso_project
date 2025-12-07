<?php
include '../database.php';

$id = (int)$_GET['id'];

$order = $conn->query(""
    SELECT o.*, c.email AS customer_name, c.email, c.phone, c.address
    FROM orders o
    LEFT JOIN customers c ON o.customer_id = c.customer_id
    WHERE o.order_id = $id
")->fetch_assoc();

$items = $conn->query(""
    SELECT oi.*, p.name 
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = $id
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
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
        <h2>Order #<?=$id?></h2>

        <h3>Customer</h3>
        <p><strong><?=$order['customer_name']?></strong></p>
        <p><?=$order['email']?> | <?=$order['phone']?></p>
        <p><?=$order['address']?></p>

        <hr>

        <h3>Items</h3>

        <table class="table">
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
        </tr>

        <?php 
        $total = 0;
        while ($i = $items->fetch_assoc()):
            $sub = $i['quantity'] * $i['price'];
            $total += $sub;
        ?>
        <tr>
            <td><?=htmlspecialchars($i['name'])?></td>
            <td><?=$i['quantity']?></td>
            <td>₱<?=number_format($i['price'],2)?></td>
            <td>₱<?=number_format($sub,2)?></td>
        </tr>
        <?php endwhile; ?>

        <tr>
            <th colspan="3" style="text-align:right;">Total:</th>
            <th>₱<?=number_format($total,2)?></th>
        </tr>
    </table>

    <p><a href="index.php">Back</a></p>
</div>

</body>
</html>
