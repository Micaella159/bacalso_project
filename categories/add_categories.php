<?php include '../database.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$name = $conn->real_escape_string($_POST['name']);
$desc = $conn->real_escape_string($_POST['description']);
$conn->query("INSERT INTO categories (name, description) VALUES ('$name', '$desc')");
header('Location: manage_categories.php'); exit;
}
?>
<!doctype html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Add Category</title>
		<link rel="stylesheet" href="../style.css">
	</head>
	<body>
		<div class="container">
			<h2>Add Category</h2>
			<form method="post">
				<div class="form-row">
					<div class="field"><input type="text" name="name" placeholder="Name" required></div>
				</div>
				<div class="form-row">
					<div class="field"><textarea name="description" placeholder="Description"></textarea></div>
				</div>
				<div style="margin-top:12px">
					<button type="submit" class="btn btn-primary">Save</button>
					<a href="manage_categories.php" class="btn btn-secondary" style="text-decoration:none;">Back</a>
				</div>
			</form>
		</div>
	</body>
</html>