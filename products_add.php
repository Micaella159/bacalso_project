<?php
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $qty = (int)$_POST['quantity'];
    $cat = (int)$_POST['category_id'];
    $desc = $conn->real_escape_string($_POST['description']);

    $conn->query("
        INSERT INTO products (name, price, quantity, category_id, description)
        VALUES ('$name', $price, $qty, $cat, '$desc')
    ");

    header("Location: ../index.php");
    exit;
}

$cats = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
        <title>Add Product</title>
        <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="topbar">
        <div class="topbar-inner container">
            <div class="brand"><h1>Zev Store</h1></div>
            <nav class="topnav">
                <a href="index.php">Products</a>
                <a href="categories/manage_categories.php">Categories</a>
                <a href="customers/customers_index.php">Customers</a>
                <a href="orders/order_index.php">Orders</a>
            </nav>
            <div class="top-actions"></div>
        </div>
    </div>

    <div class="container">
        <h2>Add Product</h2>

        <form method="post">
            <div class="form-row"><div class="field"><input type="text" name="name" placeholder="Product Name" required></div></div>
            <div class="form-row"><div class="field"><input type="number" step="0.01" name="price" placeholder="Price" required></div><div class="field"><input type="number" name="quantity" placeholder="Quantity" required></div></div>
            <div class="form-row"><div class="field"><select name="category_id" required><option value="">-- Select Category --</option><?php while ($c = $cats->fetch_assoc()): ?><option value="<?=$c['category_id']?>"><?=htmlspecialchars($c['name'])?></option><?php endwhile; ?></select></div></div>
            <div class="form-row"><div class="field"><textarea name="description" placeholder="Description"></textarea></div></div>

            <div style="margin-top:12px">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="index.php" class="btn btn-secondary" style="text-decoration:none">Back</a>
            </div>
        </form>
    </div>

</body>
</html>
