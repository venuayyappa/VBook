<?php
session_start();
include("db_connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_content = $_POST['post_content'];
    $user_id = $_SESSION['user_id'];

    if (!empty($post_content) && !empty($user_id)) {
        $sql = "INSERT INTO posts (user_id, content, created_at) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $user_id, $post_content);

        if ($stmt->execute()) {
            echo "Success";
        } else {
            error_log("Error executing statement: " . $stmt->error);
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        error_log("Error: Post content or user ID is empty.");
        echo "Error: Post content or user ID is empty.";
    }
} else {
    error_log("Error: Invalid request method.");
    echo "Error: Invalid request method.";
}

$conn->close();
?>
