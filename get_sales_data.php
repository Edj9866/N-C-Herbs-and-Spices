<?php
require_once 'db_connect.php';
header('Content-Type: application/json');

// Improved: Split up to 20 products per order, trim spaces, ignore empty product names
$sql = "SELECT 
            TRIM(product) AS productName, 
            DATE_FORMAT(order_date, '%b') AS month, 
            COUNT(*) AS total
        FROM (
            SELECT 
                TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(productName, ',', n.n + 1), ',', -1)) AS product,
                order_date
            FROM checkout
            JOIN (
                SELECT 0 n UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
                UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
                UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12 UNION ALL SELECT 13 UNION ALL SELECT 14
                UNION ALL SELECT 15 UNION ALL SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18 UNION ALL SELECT 19
            ) n
            WHERE n.n < 20 AND productName IS NOT NULL AND productName != ''
        ) AS sales
        WHERE product != ''
        GROUP BY productName, month
        ORDER BY productName, STR_TO_DATE(month, '%b')";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $product = trim($row['productName']);
    $month = $row['month'];
    $total = (int)$row['total'];
    if (!isset($data[$product])) $data[$product] = [];
    $data[$product][$month] = $total;
}
echo json_encode($data); 