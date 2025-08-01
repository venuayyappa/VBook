<?php
session_start();
require 'config.php'; // Ensure this includes your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id'])) {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = $_POST['user_id'];

    // Check if the request already exists
    $stmt = $conn->prepare("SELECT * FROM friend_requests WHERE sender_id = ? AND receiver_id = ?");
    $stmt->bind_param("ii", $sender_id, $receiver_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        // Insert new friend request
        $stmt = $conn->prepare("INSERT INTO friend_requests (sender_id, receiver_id, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("ii", $sender_id, $receiver_id);

        if ($stmt->execute()) {
            echo "Success";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Request already sent";
    }

    $stmt->close();
} else {
    echo "Invalid request method or missing user_id";
}

$conn->close();
?>
