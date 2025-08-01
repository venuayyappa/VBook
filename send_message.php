<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("You need to log in first");
}

$user_id = $_SESSION['user_id'];
$friend_id = $_POST['friend_id'];
$message = $_POST['message'];

if (empty($message)) {
    die("Message cannot be empty");
}

$sql = "INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("iis", $user_id, $friend_id, $message);
if ($stmt->execute()) {
    echo "Message sent";
} else {
    echo "Error sending message: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
