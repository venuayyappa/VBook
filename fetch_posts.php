<?php
session_start();
include("db_connect.php");

$user_id = $_SESSION['user_id'];

// Fetch posts from user and their friends
$sql = "SELECT p.id, p.content, p.created_at, u.first_name, u.last_name 
        FROM posts p
        JOIN users u ON p.user_id = u.id
        WHERE p.user_id = ? OR p.user_id IN (
            SELECT f.friend_id FROM friends f WHERE f.user_id = ?
        )
        ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$posts = array();
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($posts);
?>
