<?php
// Connect to the database
require_once 'db_connect.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture form data
    $firstName = $_POST['firstName'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $street = $_POST['street'] ?? '';
    $municipality = $_POST['municipality'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    $zipcode = $_POST['zipcode'] ?? '';
    
    // Explicitly convert numeric values
    $totalItems = isset($_POST['totalItems']) ? intval($_POST['totalItems']) : 0;
    $subTotal = isset($_POST['subTotal']) ? floatval(str_replace(['₱', ','], '', $_POST['subTotal'])) : 0.0;
    $shipping = isset($_POST['shipping']) ? floatval(str_replace(['₱', ','], '', $_POST['shipping'])) : 0.0;
    $additional = isset($_POST['additional']) ? floatval(str_replace(['₱', ','], '', $_POST['additional'])) : 0.0;
    $grandTotal = isset($_POST['grandTotal']) ? floatval(str_replace(['₱', ','], '', $_POST['grandTotal'])) : 0.0;

    // Get product names array and convert to string
    $productNamesArr = isset($_POST['productNames']) ? json_decode($_POST['productNames'], true) : [];
    $productName = is_array($productNamesArr) ? implode(', ', $productNamesArr) : '';

    // Log received data for debugging
    error_log("Checkout data received: " . json_encode($_POST));
    error_log("Processed values - Total Items: $totalItems, Subtotal: $subTotal, Shipping: $shipping, Additional: $additional, Grand Total: $grandTotal");

    // Validate required fields
    if (empty($firstName) || empty($surname) || empty($email) || empty($phone) || empty($street) || empty($municipality) || empty($barangay) || empty($zipcode)) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'All fields are required.'
        ]);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Prepare an SQL statement for checkout
        $sql = "INSERT INTO checkout (firstname, lastname, email, contactNo, streetAddress, municipality, barangay, zipcode, totalItems, subTotal, shipping, additional, grandTotal, productName, date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        // Prepare and bind
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssssssssiddds", $firstName, $surname, $email, $phone, $street, $municipality, $barangay, $zipcode, $totalItems, $subTotal, $shipping, $additional, $grandTotal, $productName);

            // Execute the statement
            if ($stmt->execute()) {
                // Process each product in the order
                foreach ($productNamesArr as $productStr) {
                    // Example format: Black Pepper (1 x ₱369.00)
                    if (preg_match('/^(.*?) \((\d+) x ₱([\d,.]+)\)$/', $productStr, $matches)) {
                        $name = trim($matches[1]);
                        $qty = intval($matches[2]);
                        
                        // Update product stock
                        $update_sql = "UPDATE products SET stock = stock - ? WHERE productName = ? AND stock >= ?";
                        $update_stmt = $conn->prepare($update_sql);
                        $update_stmt->bind_param("isi", $qty, $name, $qty);
                        
                        if (!$update_stmt->execute()) {
                            throw new Exception("Failed to update stock for product: $name");
                        }
                        
                        // Check if any rows were affected
                        if ($update_stmt->affected_rows === 0) {
                            throw new Exception("Insufficient stock for product: $name");
                        }
                        
                        $update_stmt->close();
                    }
                }

                // Send email confirmation using PHPMailer
                $mail = new PHPMailer(true);

                try {
                    //Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'edjennelleadriano.9866@gmail.com';
                    $mail->Password = 'fpzhbrbvkmjogidw';
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = 587;
                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true
                        )
                    );
                    $mail->SMTPDebug = 0;

                    //Recipients
                    $mail->setFrom('edjennelleadriano.9866@gmail.com', 'N&C Herbs and Spices');
                    $mail->addAddress($email, $firstName . ' ' . $surname);

                    // Build product table HTML for email
                    $productTableHtml = '';
                    if (!empty($productNamesArr)) {
                        $productTableHtml = '<h3>Order Summary</h3>';
                        $productTableHtml .= '<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;margin-bottom:20px;">';
                        $productTableHtml .= '<thead><tr style="background:#f8f8f8;"><th align="left">Product</th><th align="right">Price</th><th align="right">Quantity</th></tr></thead><tbody>';
                        foreach ($productNamesArr as $productStr) {
                            if (preg_match('/^(.*?) \((\d+) x ₱([\d,.]+)\)$/', $productStr, $matches)) {
                                $name = htmlspecialchars($matches[1]);
                                $qty = intval($matches[2]);
                                $price = '₱' . number_format(floatval(str_replace(',', '', $matches[3])), 2);
                                $productTableHtml .= "<tr><td>$name</td><td align='right' style='color:#43a047;font-weight:bold;'>$price</td><td align='right'>$qty</td></tr>";
                            }
                        }
                        $productTableHtml .= '</tbody></table>';
                    }

                    //Content
                    $mail->isHTML(true);
                    $mail->Subject = 'Order Confirmation - N&C Herbs and Spices';
                    
                    $mail->Body = "
                    <html>
                    <head>
                        <title>Order Confirmation</title>
                        <style>
                            body { font-family: Arial, sans-serif; }
                            .order-details { margin: 20px 0; }
                            .total { font-weight: bold; color: #43a047; font-size: 1.2em; }
                            table { border-collapse: collapse; width: 100%; }
                            th, td { border: 1px solid #eee; padding: 8px; }
                            th { background: #f8f8f8; }
                            .summary-label { color: #ff9800; font-weight: bold; }
                            .summary-value { color: #ff9800; }
                        </style>
                    </head>
                    <body>
                        <h2>Thank you for your order!</h2>
                        <p>Dear $firstName $surname,</p>
                        <p>Your order has been successfully placed. Here are your order details:</p>
                        $productTableHtml
                        <table style='width:100%;margin-bottom:20px;'>
                            <tr><td class='summary-label'>Total Items (Quantity):</td><td class='summary-value' align='right'>$totalItems</td></tr>
                            <tr><td class='summary-label'>Subtotal:</td><td class='summary-value' align='right'>₱" . number_format($subTotal, 2) . "</td></tr>
                            <tr><td class='summary-label'>Shipping:</td><td class='summary-value' align='right'>₱" . number_format($shipping, 2) . "</td></tr>
                            <tr><td class='summary-label'>Additional (₱10 per kg):</td><td class='summary-value' align='right'>₱" . number_format($additional, 2) . "</td></tr>
                            <tr><td class='total'>Total:</td><td class='total' align='right'>₱" . number_format($grandTotal, 2) . "</td></tr>
                        </table>
                        <div class='order-details'>
                            <h3>Shipping Address</h3>
                            <p>$street</p>
                            <p>$barangay, $municipality</p>
                            <p>Zip Code: $zipcode</p>
                        </div>
                        <p>We will process your order shortly. Thank you for shopping with us!</p>
                    </body>
                    </html>
                    ";

                    $mail->send();
                    
                    // Commit transaction
                    $conn->commit();
                    
                    // Return success response
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Order placed successfully! A confirmation email has been sent to your email address.'
                    ]);
                } catch (Exception $e) {
                    // Rollback transaction if email fails
                    $conn->rollback();
                    
                    // Return error response
                    header('Content-Type: application/json');
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Error processing order: ' . $e->getMessage()
                    ]);
                }
            } else {
                // Rollback transaction if checkout fails
                $conn->rollback();
                
                // Return error response
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error: ' . $stmt->error
                ]);
            }

            // Close the statement
            $stmt->close();
        } else {
            // Rollback transaction if statement preparation fails
            $conn->rollback();
            
            // Return error response for SQL preparation failure
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'Error preparing statement: ' . $conn->error
            ]);
        }
    } catch (Exception $e) {
        // Rollback transaction on any error
        $conn->rollback();
        
        // Return error response
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Error processing order: ' . $e->getMessage()
        ]);
    }

    // Close the connection
    $conn->close();
} else {
    // Return error response for invalid request method
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
}
?>