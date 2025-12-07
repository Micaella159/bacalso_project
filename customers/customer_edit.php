<?php
include '../database.php';

$id = (int)$_GET['id'];
$customer = $conn->query("SELECT * FROM customers WHERE customer_id = $id")->fetch_assoc();

if (!$customer) {
    die("Customer not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $addr  = $conn->real_escape_string($_POST['address'] ?? '');

    $conn->query("
        UPDATE customers 
        SET email='$email', phone='$phone', address='$addr'
        WHERE customer_id = $id
    ");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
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
        <h2>Edit Customer</h2>

        <form method="post">
            <div class="form-row">
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?=htmlspecialchars($customer['email'])?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="<?=htmlspecialchars($customer['phone'] ?? '')?>">
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"><?=htmlspecialchars($customer['address'] ?? '')?></textarea>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Update Customer</button>
                <a href="customers_index.php" class="btn btn-secondary" style="text-decoration: none;">Back to Customers</a>
            </div>
        </form>
    </div>

</body>
</html>
