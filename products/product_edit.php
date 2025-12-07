<?php
include '../database.php';

$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE product_id = $id")->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $qty = (int)$_POST['quantity'];
    $cat = (int)$_POST['category_id'];
    $desc = $conn->real_escape_string($_POST['description']);

    $conn->query("
        UPDATE products 
        SET name='$name', price=$price, quantity=$qty, category_id=$cat, description='$desc' 
        WHERE product_id=$id
    ");

    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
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
                <a href="../orders/order_index.php">Orders</a>
            </nav>
            <div class="top-actions"></div>
        </div>
    </div>

    <div class="container">
        <h2>Edit Product</h2>

        <form method="post">
            <div class="form-row">
                <div class="field"><input type="text" name="name" value="<?=htmlspecialchars($product['name'])?>" required></div>
            </div>

            <div class="form-row">
                <div class="field"><input type="number" step="0.01" name="price" value="<?=$product['price']?>" required></div>
                <div class="field"><input type="number" name="quantity" value="<?=$product['quantity']?>" required></div>
            </div>

            <div class="form-row">
                <div class="field">
                    <select name="category_id" required>
                        <?php while ($c = $categories->fetch_assoc()): ?>
                        <option value="<?=$c['category_id']?>" <?=$c['category_id'] == $product['category_id'] ? 'selected' : ''?>><?=htmlspecialchars($c['name'])?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="field"><textarea name="description"><?=htmlspecialchars($product['description'])?></textarea></div>
            </div>

            <div style="margin-top:12px">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="../index.php" class="btn btn-secondary" style="text-decoration:none">Back</a>
            </div>
        </form>
    </div>

</body>
</html>
