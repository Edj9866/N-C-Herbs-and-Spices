<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $originalProductName = $_POST['originalProductName'];
    $productName = $_POST['productName'];
    $category = $_POST['category'];
    $productPrice = $_POST['productPrice'];
    $stock = $_POST['stock'];

     // Check if product name already exists
     $check_sql = "SELECT productName FROM products WHERE productName = '$productName' AND productName != '$originalProductName'";
     $check_result = $conn->query($check_sql);
     
     if ($check_result->num_rows > 0) {
         echo json_encode(['status' => 'error', 'message' => 'Product already exists.']);
         exit;
     }
    // Update product details
    $sql = "UPDATE products SET 
            productName = '$productName',
            category = '$category',
            productPrice = '$productPrice',
            stock = '$stock'
            WHERE productName = '$originalProductName'";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success', 'message' => 'Product updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $conn->error]);
    }

    $conn->close();
}
?> 