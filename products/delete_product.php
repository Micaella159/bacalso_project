<?php
include '../database.php';

$id = (int)$_GET['id'];

$conn->query("DELETE FROM products WHERE product_id = $id");

header("Location: ../index.php");
exit;
?>
