<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];  // Assuming post_id is sent via POST
$content = $_POST['content'];

$sql = "INSERT INTO comments (post_id, user_id, content) VALUES ('$post_id', '$user_id', '$content')";
if ($conn->query($sql) === TRUE) {
    echo "Comment added!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
