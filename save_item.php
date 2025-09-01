<?php
require_once 'db_connect.php'; // Ensure this file connects to your database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'];
    $productName = $_POST['product-name'];
    $productPrice = $_POST['product-price'];
    $stock = $_POST['product-stock'];
    $productImage = null;

    // Check if product name already exists
    $check_sql = "SELECT productName FROM products WHERE productName = '$productName'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Product already exists. Add a different product.']);
        exit;
    }

    // Handle image upload
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
        $imageData = file_get_contents($_FILES['productImage']['tmp_name']);
        $productImage = addslashes($imageData);
    }

    // Insert into database
    $sql = "INSERT INTO products (category, productName, productPrice, stock, productImage) VALUES ('$category', '$productName', '$productPrice', '$stock', '$productImage')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success', 'message' => 'Product saved successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $conn->error]);
    }

    $conn->close();
}
?> 