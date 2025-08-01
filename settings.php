<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings | VBook</title>
    <style type="text/css">
        #blue_bar {
            height: 50px;
            background-color: #405d9b;
            color: #d9dfeb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        #search_box {
            width: 400px;
            height: 20px;
            border-radius: 5px;
            border: none;
            padding: 4px;
            font-size: 14px;
        }

        #nav_links {
            display: flex;
            gap: 20px;
        }

        #nav_links a {
            text-decoration: none;
            color: #d9dfeb;
            font-size: 14px;
            font-family: tahoma;
        }

        #nav_links a:hover {
            text-decoration: underline;
        }

        body {
            font-family: tahoma;
            background-color: #f7f7f7;
        }

        .container {
            width: 800px;
            margin: auto;
        }

        .content {
            padding: 20px;
            background-color: white;
            margin-top: 20px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div id="blue_bar">
        <div style="font-size: 30px;">
            VBook
        </div>
        <input type="text" id="search_box" placeholder="Search for people">
        <div id="nav_links">
            <a href="home.php">Home</a>
            <a href="friends.php">Friends</a>
            <a href="messages.php">Messages</a>
            <a href="profile.php">Profile</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Log Out</a>
        </div>
    </div>
    <div class="container">
        <div class="content">
            <h1>Settings</h1>
            <!-- Settings content here -->
        </div>
    </div>
</body>
</html>
