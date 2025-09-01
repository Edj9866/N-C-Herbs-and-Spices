<?php
require_once 'db_connect.php';

// Check if the request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user ID and new status from POST data
    $userId = isset($_POST['userId']) ? $_POST['userId'] : null;
    $newStatus = isset($_POST['status']) ? $_POST['status'] : null;

    // Validate input
    if (!$userId || !$newStatus || !in_array($newStatus, ['enabled', 'disabled'])) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
        exit;
    }

    // Update user status in database
    $stmt = $conn->prepare("UPDATE userTable SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $userId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

$conn->close();
?> 