<?php
session_start();
include("config.php");

$user_id = $_SESSION['user_id'];

$query = "SELECT users.id, users.first_name, users.last_name 
          FROM friends 
          JOIN users ON (friends.user_id = users.id OR friends.friend_id = users.id) 
          WHERE (friends.user_id = ? OR friends.friend_id = ?) AND users.id != ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$friends = [];
while ($row = $result->fetch_assoc()) {
    $friends[] = $row;
}

echo json_encode($friends);
?>
