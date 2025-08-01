<?php
session_start();
include("db_connect.php");

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bio = $_POST['bio'];
    $lives_in = $_POST['lives_in'];
    $mobile_number = $_POST['mobile_number'];
    $qualifications = $_POST['qualifications'];
    $marital_status = $_POST['marital_status'];
    $age = $_POST['age'];
    $interests = $_POST['interests'];

    // Check if profile exists
    $sql = "SELECT * FROM profile WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update profile
        $sql = "UPDATE profile SET bio = ?, lives_in = ?, mobile_number = ?, qualifications = ?, marital_status = ?, age = ?, interests = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $bio, $lives_in, $mobile_number, $qualifications, $marital_status, $age, $interests, $user_id);
    } else {
        // Insert new profile
        $sql = "INSERT INTO profile (user_id, bio, lives_in, mobile_number, qualifications, marital_status, age, interests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssi", $user_id, $bio, $lives_in, $mobile_number, $qualifications, $marital_status, $age, $interests);
    }

    if ($stmt->execute()) {
        // Fetch updated profile details
        $sql = "SELECT * FROM users INNER JOIN profile ON users.id = profile.user_id WHERE users.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_details = $result->fetch_assoc();
        
        echo json_encode($user_details);
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
