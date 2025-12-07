<?php
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $customer_id = (int)$_POST['customer_id'];
        $products = $_POST['product_id'] ?? [];
        $qtys = $_POST['qty'] ?? [];

        $conn->query("INSERT INTO orders (customer_id) VALUES ($customer_id)");
        $order_id = $conn->insert_id;

        foreach ($products as $i => $product_id) {
                $product_id = (int)$product_id;
                $qty = (int)($qtys[$i] ?? 0);
                if ($qty <= 0) continue;
                $price = $conn->query("SELECT price FROM products WHERE product_id=$product_id")->fetch_assoc()['price'];
                $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $product_id, $qty, $price)");
        }

        header('Location: order_index.php');
        exit;
}

$customers = $conn->query("SELECT * FROM customers");
$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
        <meta charset="utf-8">
        <title>Create Order</title>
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
                <a href="order_index.php">Orders</a>
            </nav>
            <div class="top-actions"></div>
        </div>
    </div>

    <div class="container">
        <h2>Create Order</h2>

        <form method="post">
            <div class="form-row">
                <div class="field">
                    <label for="customer">Customer</label>
                    <select id="customer" name="customer_id" required>
                        <option value="">-- Select Customer --</option>
                        <?php while ($c = $customers->fetch_assoc()): ?>
                            <option value="<?=$c['customer_id']?>"><?=htmlspecialchars($c['email'])?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <h3 style="margin-top: 2rem;">Add Products</h3>
            <table class="table">
                <tr><th>Product</th><th>Quantity</th></tr>
                <?php while ($p = $products->fetch_assoc()): ?>
                <tr>
                    <td><?=htmlspecialchars($p['name'])?> — ₱<?=number_format($p['price'],2)?></td>
                    <td style="width: 120px;"><input type="number" name="qty[]" min="0" value="0" style="width: 100%;"><input type="hidden" name="product_id[]" value="<?=$p['product_id']?>"></td>
                </tr>
                <?php endwhile; ?>
            </table>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Create Order</button>
                <a href="order_index.php" class="btn btn-secondary" style="text-decoration: none;">Back to Orders</a>
            </div>
        </form>
    </div>

</body>
</html>
