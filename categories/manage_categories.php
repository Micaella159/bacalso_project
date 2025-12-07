	<?php include '../database.php'; ?>
	<!doctype html>
	<html>
	<head><meta charset="utf-8"><title>Manage Categories</title><link rel="stylesheet" href="../style.css"></head>
	<body>

    <div class="topbar">
        <div class="topbar-inner container">
            <div class="brand"><h1>Categories</h1></div>
            <nav class="topnav">
                <a href="../index.php">Products</a>
                <a href="manage_categories.php">Categories</a>
                <a href="../customers/customers_index.php">Customers</a>
                <a href="../orders/order_index.php">Orders</a>
            </nav>
            <div class="top-actions"></div>
        </div>
    </div>

	<div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="margin: 0;">All Categories</h2>
            <a href="add_categories.php" class="btn btn-primary">Add Category</a>
        </div>

		<table class="table">
			<tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr>
	<?php
	$res = $conn->query("SELECT * FROM categories ORDER BY category_id DESC");
	while ($row = $res->fetch_assoc()) {
		echo '<tr>';
		echo '<td>' . $row['category_id'] . '</td>';
		echo '<td>' . htmlspecialchars($row['name']) . '</td>';
		echo '<td>' . htmlspecialchars($row['description']) . '</td>';
		echo '<td class="actions">';
		echo '<a class="btn btn-secondary" href="edit_categories.php?id=' . $row['category_id'] . '">Edit</a> ';
		echo '<a class="btn btn-danger" href="delete_categories.php?id=' . $row['category_id'] . '" onclick="return confirm(\'Delete?\')">Delete</a>';
		echo '</td>';
		echo '</tr>';
	}
	?>
	</table>
	</div>
	</body>
	</html>
	