<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_id']) && isset($_POST['action'])) {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    $query = "SELECT sender_id, receiver_id FROM friend_requests WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $request = $result->fetch_assoc();
        $sender_id = $request['sender_id'];
        $receiver_id = $request['receiver_id'];

        if ($action == 'accept') {
            $conn->begin_transaction();
            try {
                // Update the request status
                $update_query = "UPDATE friend_requests SET status='accepted' WHERE id=?";
                $stmt = $conn->prepare($update_query);
                $stmt->bind_param("i", $request_id);
                $stmt->execute();

                // Insert both users into friends table
                $friends_query = "INSERT INTO friends (user_id, friend_id) VALUES (?, ?), (?, ?)";
                $stmt = $conn->prepare($friends_query);
                $stmt->bind_param("iiii", $sender_id, $receiver_id, $receiver_id, $sender_id);
                $stmt->execute();

                $conn->commit();
                echo "Success";
            } catch (Exception $e) {
                $conn->rollback();
                echo "Error processing request.";
            }
        } elseif ($action == 'decline') {
            $update_query = "UPDATE friend_requests SET status='declined' WHERE id=?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("i", $request_id);
            if ($stmt->execute()) {
                echo "Success";
            } else {
                echo "Error processing request.";
            }
        }
    } else {
        echo "Invalid request.";
    }
}
$conn->close();
?>
