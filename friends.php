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

// Fetch friends
$friends_sql = "
    SELECT u.* 
    FROM users u 
    JOIN friends f ON u.id = f.friend_id 
    WHERE f.user_id = '$user_id'";
$friends_result = $conn->query($friends_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Friends | VBook</title>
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
            margin: 0;
            padding: 0;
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

        .friend {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
            display: flex;
            align-items: center;
        }

        .friend img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .friend h2 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .friend p {
            margin: 5px 0;
            color: #555;
        }
    </style>
</head>
<body>
    <div id="blue_bar">
        <div style="font-size: 30px;">VBook</div>
        
        <div id="nav_links">
            <a href="home.php">Home</a>
            <a href="friends.php">Friends</a>
            <a href="requests.php">Requests</a>
            <a href="messages.php">Messages</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="content">
            <h1>Your Friends</h1>
            <?php
            if ($friends_result->num_rows > 0) {
                while ($friend = $friends_result->fetch_assoc()) {
                    echo "<div class='friend'>";
                    echo "<img src='logo.png' alt='Profile Logo'>";
                    echo "<div>";
                    echo "<h2><a href='friend_profile.php?user_id=" . $friend['id'] . "'>" . $friend['first_name'] . " " . $friend['last_name'] . "</a></h2>";
                    echo "<p>Email: " . $friend['email'] . "</p>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>You have no friends yet.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
