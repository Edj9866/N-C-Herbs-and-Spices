<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

try {
    // Fetch product sales data from checkout table
    $sql = "SELECT productName, totalItems FROM checkout";
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Database query failed: " . $conn->error);
    }

    $productSales = array();

    

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Parse the products JSON string

            $products = json_decode($row["productName"], true);
            $quantities = json_decode($row["totalItems"], true);
            
            if ($products) {
                foreach ($products as $product) {
                    $productName = $product['name'];
                    $quantity = intval($product['quantity']);   
                    
                    if (isset($productSales[$productName])) {
                        $productSales[$productName] += $quantity;
                    } else {
                        $productSales[$productName] = $quantity;
                    }
                }
            }
        }
    }

    // Sort products by quantity in descending order
    arsort($productSales);

    echo json_encode($productSales);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("error" => $e->getMessage()));
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?> 