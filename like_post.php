<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];  // Assuming post_id is sent via POST

$sql = "INSERT INTO likes (post_id, user_id) VALUES ('$post_id', '$user_id')";
if ($conn->query($sql) === TRUE) {
    echo "Post liked!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
