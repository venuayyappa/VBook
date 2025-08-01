<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['receiver_id'])) {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'];

    // Check if the request already exists
    $check_query = "SELECT * FROM friend_requests WHERE sender_id = ? AND receiver_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("ii", $sender_id, $receiver_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Friend request already sent.";
    } else {
        $query = "INSERT INTO friend_requests (sender_id, receiver_id) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $sender_id, $receiver_id);

        if ($stmt->execute()) {
            echo "Success";
        } else {
            echo "Error sending friend request.";
        }
    }
}
$conn->close();
?>
