<!DOCTYPE html>
<html>
<head>
    <title>Friend Requests | VBook</title>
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

        .request {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
        }

        .request h2 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .request p {
            margin: 5px 0;
            color: #555;
        }

        .request button {
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-right: 10px;
        }

        .request .accept {
            background-color: #28a745;
            color: white;
        }

        .request .decline {
            background-color: #dc3545;
            color: white;
        }

        .loading {
            display: none;
            color: #333;
            font-size: 14px;
            margin-top: 10px;
        }

        .feedback {
            display: none;
            margin-top: 10px;
            font-size: 14px;
        }

        .feedback.success {
            color: #28a745;
        }

        .feedback.error {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div id="blue_bar">
        <div style="font-size: 30px;">VBook</div>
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
        <div class="content">
            <h1>Friend Requests</h1>
            <?php
            session_start();
            include 'db_connection.php';

            $user_id = $_SESSION['user_id'];
            $query = "SELECT friend_requests.id, users.id as user_id, users.first_name, users.last_name, users.email 
                      FROM friend_requests 
                      JOIN users ON friend_requests.sender_id = users.id 
                      WHERE friend_requests.receiver_id = ? AND friend_requests.status = 'pending'";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $requests_result = $stmt->get_result();

            if ($requests_result->num_rows > 0) {
                while ($request = $requests_result->fetch_assoc()) {
                    echo "<div class='request'>";
                    echo "<h2><a href='profile.php?id=" . $request['user_id'] . "'>" . $request['first_name'] . " " . $request['last_name'] . "</a></h2>";
                    echo "<p>Email: " . $request['email'] . "</p>";
                    echo "<button class='accept' onclick='handleRequest(" . $request['id'] . ", \"accept\")'>Accept</button>";
                    echo "<button class='decline' onclick='handleRequest(" . $request['id'] . ", \"decline\")'>Decline</button>";
                    echo "<div class='loading' id='loading-" . $request['id'] . "'>Processing...</div>";
                    echo "<div class='feedback success' id='feedback-success-" . $request['id'] . "'>Request accepted successfully!</div>";
                    echo "<div class='feedback error' id='feedback-error-" . $request['id'] . "'>Failed to process request. Please try again.</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>You have no friend requests at the moment.</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>

    <script>
        function handleRequest(requestId, action) {
            var loadingElement = document.getElementById('loading-' + requestId);
            var feedbackSuccessElement = document.getElementById('feedback-success-' + requestId);
            var feedbackErrorElement = document.getElementById('feedback-error-' + requestId);

            loadingElement.style.display = 'block';
            feedbackSuccessElement.style.display = 'none';
            feedbackErrorElement.style.display = 'none';

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "handle_request.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    loadingElement.style.display = 'none';
                    if (xhr.status === 200 && xhr.responseText.trim() === 'Success') {
                        feedbackSuccessElement.style.display = 'block';
                    } else {
                        feedbackErrorElement.style.display = 'block';
                    }
                }
            };
            xhr.send("request_id=" + requestId + "&action=" + action);
        }
    </script>
</body>
</html>
