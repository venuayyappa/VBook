<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];

    $query = "UPDATE friend_requests SET status = 'accepted' WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $request_id);

    if ($stmt->execute()) {
        echo "Friend request accepted.";
    } else {
        echo "Error accepting friend request.";
    }
}
?>

<!-- HTML Form to Accept Friend Request -->
<form method="POST" action="accept_friend_request.php">
    <input type="hidden" name="request_id" value="FRIEND_REQUEST_ID">
    <button type="submit">Accept Friend Request</button>
</form>
