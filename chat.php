<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$friend_id = $_GET['friend_id'];

// Fetch friend's details
$friend_sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($friend_sql);
if ($stmt === false) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("i", $friend_id);
$stmt->execute();
$friend_result = $stmt->get_result();
$friend = $friend_result->fetch_assoc();
$stmt->close();

// Fetch messages
$messages_sql = "SELECT * FROM messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY created_at";
$stmt = $conn->prepare($messages_sql);
if ($stmt === false) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param("iiii", $user_id, $friend_id, $friend_id, $user_id);
$stmt->execute();
$messages_result = $stmt->get_result();
$messages = $messages_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chat with <?php echo htmlspecialchars($friend['first_name']); ?> | VBook</title>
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
            width: 800px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .chat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .messages {
            margin-top: 20px;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        .message {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 10px;
        }
        .message.sent {
            background-color: #d4f3d4;
            align-self: flex-end;
        }
        .message.received {
            background-color: #f3f3f3;
            align-self: flex-start;
        }
        .message-form {
            display: flex;
            margin-top: 20px;
        }
        .message-form input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .message-form button {
            padding: 10px;
            background-color: #405d9b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }
        .message-form button:hover {
            background-color: #314f8a;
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
                    echo htmlspecialchars($_SESSION['user_name']);
                } else {
                    echo "Guest";
                }
                ?>
            </span>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="chat-header">
            <h2>Chat with <?php echo htmlspecialchars($friend['first_name']); ?></h2>
            <a href="messages.php">Back to Messages</a>
        </div>
        <div class="messages">
            <?php
            if (!empty($messages)) {
                foreach ($messages as $message) {
                    $message_class = ($message['sender_id'] == $user_id) ? 'sent' : 'received';
                    echo "<div class='message $message_class'>";
                    echo "<p>" . htmlspecialchars($message['message']) . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>No messages yet.</p>";
            }
            ?>
        </div>
        <form class="message-form" id="message_form">
            <input type="text" name="message" placeholder="Type a message...">
            <button type="submit">Send</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#message_form").on("submit", function(e) {
                e.preventDefault();

                $.ajax({
                    url: 'send_message.php',
                    method: 'POST',
                    data: {
                        friend_id: '<?php echo $friend_id; ?>',
                        message: $("input[name='message']").val()
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Failed to send message. Error: " + errorThrown);
                    }
                });
            });
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>
