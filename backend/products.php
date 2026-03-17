<?php
header('Content-Type: application/json');
include 'config.php';

$result = $conn->query("SELECT * FROM products");
$products = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode($products);
?>