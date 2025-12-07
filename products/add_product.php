<?php
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $qty = (int)$_POST['quantity'];
    $cat = (int)$_POST['category_id'];
    $desc = $conn->real_escape_string($_POST['description']);
    $img = isset($_POST['image']) ? $conn->real_escape_string($_POST['image']) : '';

    $conn->query("
        INSERT INTO products (name, price, quantity, category_id, description, image)
        VALUES ('$name', $price, $qty, $cat, '$desc', '$img')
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
        <h2>Add Product</h2>

        <form method="post">
            <div class="form-row">
                <div class="field">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" placeholder="e.g., Organic Coffee" required>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="price">Price</label>
                    <input type="number" id="price" step="0.01" name="price" placeholder="0.00" required>
                </div>
                <div class="field">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" placeholder="0" required>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="category">Category</label>
                    <select id="category" name="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php while ($c = $cats->fetch_assoc()): ?>
                            <option value="<?=$c['category_id']?>"><?=htmlspecialchars($c['name'])?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Product description..."></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="image">Image URL</label>
                    <input type="text" id="image" name="image" placeholder="https://example.com/product.jpg" />
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <a href="../index.php" class="btn btn-secondary" style="text-decoration: none;">Back to Products</a>
            </div>
        </form>
    </div>

</body>
</html>
