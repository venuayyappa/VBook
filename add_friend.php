<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sender_id'])) {
    $receiver_id = $_SESSION['user_id'];
    $sender_id = $_POST['sender_id'];

    // Update friend request status to accepted
    $stmt = $conn->prepare("UPDATE friend_requests SET status = 'accepted' WHERE sender_id = ? AND receiver_id = ?");
    $stmt->bind_param("ii", $sender_id, $receiver_id);
    $stmt->execute();

    // Add to friends table
    $stmt = $conn->prepare("INSERT INTO friends (user_id, friend_id) VALUES (?, ?), (?, ?)");
    $stmt->bind_param("iiii", $receiver_id, $sender_id, $sender_id, $receiver_id);
    $stmt->execute();

    $stmt->close();
    $conn->close();

    header("Location: friends.php");
    exit();
}
?>
