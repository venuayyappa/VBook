<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || !isset($_GET['friend_id'])) {
    echo json_encode([]);
    exit();
}

$user_id = $_SESSION['user_id'];
$friend_id = $_GET['friend_id'];

$query = "SELECT * FROM messages
          WHERE (sender_id = $user_id AND receiver_id = $friend_id)
          OR (sender_id = $friend_id AND receiver_id = $user_id)
          ORDER BY timestamp ASC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$messages = [];
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}

echo json_encode($messages);
?>
