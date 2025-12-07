<?php
include '../database.php';

$id = (int)$_GET['id'];
$conn->query("DELETE FROM customers WHERE customer_id = $id");

header("Location: index.php");
exit;
?>
