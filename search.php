<?php
session_start();
require 'config.php';

$query = $_GET['query'] ?? '';

$stmt = $conn->prepare("SELECT id, first_name, last_name FROM users WHERE (first_name LIKE ? OR last_name LIKE ?) AND id != ?");
$search_query = "%$query%";
$current_user_id = $_SESSION['user_id'];
$stmt->bind_param("ssi", $search_query, $search_query, $current_user_id);
$stmt->execute();
$result = $stmt->get_result();

$users = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode($users);
?>
