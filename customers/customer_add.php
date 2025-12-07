<?php
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $addr  = $conn->real_escape_string($_POST['address'] ?? '');

    $conn->query("
        INSERT INTO customers (email, phone, address)
        VALUES ('$email', '$phone', '$addr')
    ");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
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
        <h2>Add Customer</h2>

        <form method="post">
            <div class="form-row">
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="customer@example.com" required>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="+1 (555) 123-4567">
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" placeholder="Street address, city, zip..."></textarea>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Save Customer</button>
                <a href="customers_index.php" class="btn btn-secondary" style="text-decoration: none;">Back to Customers</a>
            </div>
        </form>
    </div>

</body>
</html>
    