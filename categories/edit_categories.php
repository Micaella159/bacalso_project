<?php include '../database.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: manage_categories.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$name = $conn->real_escape_string($_POST['name']);
$desc = $conn->real_escape_string($_POST['description']);
$conn->query("UPDATE categories SET name='$name', description='$desc' WHERE category_id=$id");
header('Location: manage_categories.php'); exit;
}
$row = $conn->query("SELECT * FROM categories WHERE category_id=$id")->fetch_assoc();
?>
<!doctype html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Edit Category</title>
		<link rel="stylesheet" href="../style.css">
	</head>
	<body>
		<div class="container">
			<h2>Edit Category</h2>
			<form method="post">
				<div class="form-row">
					<div class="field"><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required></div>
				</div>
				<div class="form-row">
					<div class="field"><textarea name="description"><?php echo htmlspecialchars($row['description']); ?></textarea></div>
				</div>
				<div style="margin-top:12px">
					<button type="submit" class="btn btn-primary">Update</button>
					<a href="manage_categories.php" class="btn btn-secondary" style="text-decoration:none;">Back</a>
				</div>
			</form>
		</div>
	</body>
</html>