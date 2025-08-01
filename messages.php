<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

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
    <title>Messages | VBook</title>
    <style>
        body {
            font-family: tahoma;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #405d9b;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 0 15px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .container {
            display: flex;
            width: 800px;
            margin: auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .friends-list {
            width: 30%;
            padding: 20px;
            border-right: 1px solid #ccc;
        }
        .friends-list h2 {
            margin-top: 0;
        }
        .friend {
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            cursor: pointer;
        }
        .friend:hover {
            background-color: #f0f0f0;
        }
        .friend h3 {
            margin: 0;
        }
        .messages-area {
            width: 70%;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="home.php">Home</a>
            <a href="friends.php">Friends</a>
            <a href="requests.php">Requests</a>
            <a href="messages.php">Messages</a>
            <a href="profile.php">Profile</a>
            
        </div>
        <div>
            <span>
                <?php
                if (isset($_SESSION['user_name'])) {
                    echo $_SESSION['user_name'];
                } else {
                    echo "Guest";
                }
                ?>
            </span>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="friends-list">
            <h2>Your Friends</h2>
            <?php
            if ($friends_result->num_rows > 0) {
                while ($friend = $friends_result->fetch_assoc()) {
                    echo "<div class='friend' onclick=\"location.href='chat.php?friend_id=" . $friend['id'] . "'\">";
                    echo "<h3>" . $friend['first_name'] . " " . $friend['last_name'] . "</h3>";
                    echo "</div>";
                }
            } else {
                echo "<p>You have no friends yet.</p>";
            }
            ?>
        </div>
        <div class="messages-area">
            <h2>Messages</h2>
            <p>Select a friend to start chatting</p>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
