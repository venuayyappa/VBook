<?php
include 'config.php';
session_start();

if (!isset($_GET['user_id'])) {
    echo "User ID is missing.";
    exit();
}

$friend_id = $_GET['user_id'];
$sql = "SELECT * FROM users WHERE id='$friend_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $friend = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

$profile_sql = "SELECT * FROM profile WHERE user_id='$friend_id'";
$profile_result = $conn->query($profile_sql);
$profile = $profile_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $friend['first_name'] . " " . $friend['last_name']; ?> | VBook</title>
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        #blue_bar {
            height: 50px;
            background-color: #3b5998;
            color: white;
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
            color: white;
            font-size: 14px;
        }
        #nav_links a:hover {
            text-decoration: underline;
        }
        .container {
            width: 800px;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-header {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #ccc;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .profile-header img {
            border-radius: 50%;
            width: 100px;
            height: 100px;
            margin-right: 20px;
        }
        .profile-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .profile-details {
            margin-top: 20px;
        }
        .profile-details h2 {
            margin-bottom: 10px;
            font-size: 20px;
            color: #333;
        }
        .profile-details p {
            margin: 5px 0;
            font-size: 16px;
            color: #555;
        }
    </style>
</head>
<body>
    <div id="blue_bar">
        <div style="font-size: 24px;">VBook</div>
        <input type="text" id="search_box" placeholder="Search for people">
        <div id="nav_links">
            <a href="home.php">Home</a>
            <a href="friends.php">Friends</a>
            <a href="requests.php">Requests</a>
            <a href="messages.php">Messages</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Log Out</a>
        </div>
    </div>
    <div class="container">
        <div class="profile-header">
            <img src="logo.png" alt="Profile Picture"> <C:\xampp\htdocs\vbook>
            <h1><?php echo $friend['first_name'] . " " . $friend['last_name']; ?></h1>
        </div>
        <div class="profile-details">
            <h2>Profile Details</h2>
            <p><strong>Email:</strong> <?php echo $friend['email']; ?></p>
            <?php if ($profile): ?>
                <p><strong>Bio:</strong> <?php echo isset($profile['bio']) ? $profile['bio'] : 'N/A'; ?></p>
                <p><strong>Lives In:</strong> <?php echo isset($profile['lives_in']) ? $profile['lives_in'] : 'N/A'; ?></p>
                <p><strong>Contact:</strong> <?php echo isset($profile['contact']) ? $profile['contact'] : 'N/A'; ?></p>
                <p><strong>Qualification:</strong> <?php echo isset($profile['qualification']) ? $profile['qualification'] : 'N/A'; ?></p>
                <p><strong>Marital Status:</strong> <?php echo isset($profile['marital_status']) ? $profile['marital_status'] : 'N/A'; ?></p>
                <p><strong>Age:</strong> <?php echo isset($profile['age']) ? $profile['age'] : 'N/A'; ?></p>
                <p><strong>Interests:</strong> <?php echo isset($profile['interests']) ? $profile['interests'] : 'N/A'; ?></p>
            <?php else: ?>
                <p>This user has not updated their profile details yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
