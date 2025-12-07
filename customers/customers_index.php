<?php
include '../database.php';
$result = $conn->query("SELECT * FROM customers");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="topbar">
        <div class="topbar-inner container">
            <div class="brand"><h1>Zev Store</h1></div>
            <nav class="topnav">
                <a href="../index.php">Products</a>
                <a href="../categories/manage_categories.php">Categories</a>
                <a href="index.php">Customers</a>
                <a href="../orders/order_index.php">Orders</a>
            </nav>
            <div class="top-actions"></div>
        </div>
    </div>

    <div class="container">
        <h2>Customers</h2>

        <a href="add.php" class="btn btn-primary" style="text-decoration:none;display:inline-block;margin-bottom:12px;">Add Customer</a>

        <table class="table">
        <tr>
            <th>Name</th>
            <th>Email</th>
        <tr>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?=htmlspecialchars($row['email'])?></td>
            <td><?=htmlspecialchars($row['phone'])?></td>
            <td><?=htmlspecialchars($row['address'])?></td>
            <td class="actions">
                <a class="btn btn-secondary" href="edit.php?id=<?=$row['customer_id']?>">Edit</a>
                <a class="btn btn-danger" href="delete.php?id=<?=$row['customer_id']?>" onclick="return confirm('Delete customer?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</body>
</html>
