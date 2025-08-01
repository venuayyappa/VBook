<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$content = $_POST['content'];

$sql = "INSERT INTO posts (user_id, content) VALUES ('$user_id', '$content')";
if ($conn->query($sql) === TRUE) {
    echo "Post added!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
