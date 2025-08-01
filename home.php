<!DOCTYPE html>
<html>
<head>
    <title>Home | VBook</title>
    <style>
        #blue_bar {
            height: 50px;
            background-color: #405d9b;
            color: #d9dfeb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        #search_box_container {
            position: relative;
        }

        #search_box {
            width: 400px;
            height: 20px;
            border-radius: 5px;
            border: none;
            padding: 4px;
            font-size: 14px;

        }

        #suggestions {
            position: absolute;
            background-color: white;
            border: 1px solid #ccc;
            width: 400px;
            z-index: 1000;
            max-height: 200px;
            overflow-y: auto;
            display: none;
        }

        #suggestions div {
            padding: 10px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #405d9b;
        }

        #suggestions div:hover {
            background-color: #f0f0f0;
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

        .post {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
            margin-bottom: 10px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .post h2 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .post p {
            margin: 5px 0;
            color: #555;
        }

        .post time {
            font-size: 12px;
            color: #999;
        }

        .send-request-form {
            display: inline-block;
            margin-left: 20px;
        }

        .send-request-form button {
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        .send-request-form button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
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

        .new-post-icon {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background-color: #405d9b;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            cursor: pointer;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        }

        .new-post-icon:hover {
            background-color: #314f8a;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .post-form textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .post-form button {
            padding: 10px 20px;
            background-color: #405d9b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .post-form button:hover {
            background-color: #314f8a;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function loadPosts() {
                $.ajax({
                    url: 'fetch_posts.php',
                    method: 'GET',
                    success: function(data) {
                        var posts = JSON.parse(data);
                        var postsContainer = $(".posts");
                        postsContainer.empty();
                        if (posts.length > 0) {
                            posts.forEach(function(post) {
                                var postHtml = '<div class="post">' +
                                    '<h2>' + post.first_name + ' ' + post.last_name + '</h2>' +
                                    '<time>' + new Date(post.created_at).toLocaleString() + '</time>' +
                                    '<p>' + post.content + '</p>' +
                                    '</div>';
                                postsContainer.append(postHtml);
                            });
                        } else {
                            postsContainer.append("<p>No posts to show</p>");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to fetch posts:", error);
                    }
                });
            }

            function createPost(content) {
                $.ajax({
                    url: 'post.php',
                    method: 'POST',
                    data: { post_content: content },
                    success: function(data) {
                        if (data === "Success") {
                            loadPosts();
                        } else {
                            console.error("Failed to create post:", data);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to create post:", error);
                    }
                });
            }

            loadPosts();

            $("#post_button").click(function() {
                var postContent = $("#post_content").val();
                if (postContent.trim() !== "") {
                    createPost(postContent);
                    $("#post_content").val("");
                }
            });

            $("#new_post_icon").click(function() {
                $("#postModal").css("display", "flex");
            });

            $(".close").click(function() {
                $("#postModal").css("display", "none");
            });

                
           
            $("#search_box").on("input", function() {
                var query = $(this).val();
                if (query.length > 0) {
                    $.ajax({
                        url: 'search.php',
                        method: 'GET',
                        data: { query: query },
                        success: function(data) {
                            var users = JSON.parse(data);
                            var suggestions = $("#suggestions");
                            suggestions.empty();
                            if (users.length > 0) {
                                users.forEach(function(user) {
                                    var userHtml = '<div>' +
                                        '<span>' + user.first_name + ' ' + user.last_name + '</span>' +
                                        '<form class="send-request-form" data-user-id="' + user.id + '">' +
                                        '<button type="button">Send Request</button>' +
                                        '</form>' +
                                        '</div>';
                                    suggestions.append(userHtml);
                                });
                                suggestions.show();
                            } else {
                                suggestions.append("<p>No users found</p>");
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Failed to search users:", error);
                        }
                    });
                } else {
                    $("#suggestions").hide();
                }
            });

            $(document).on("click", ".send-request-form button", function() {
                var button = $(this);
                var userId = button.closest("form").data("user-id");
                button.prop("disabled", true);

                $.ajax({
                    url: 'send_request.php',
                    method: 'POST',
                    data: { user_id: userId },
                    success: function(data) {
                        console.log(data); // For debugging
                        if (data.trim() === "Success") {
                            button.text("Request Sent Successfully");
                        } else {
                            console.error("Failed to send friend request:", data);
                            button.prop("disabled", false);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to send friend request:", error);
                        button.prop("disabled", false);
                    }
                });
            });
        });

    </script>
</head>
<body>
    <div id="blue_bar">
        <div style="font-size: 30px;">VBook</div>
        <div id="search_box_container">
            <input type="text" id="search_box" placeholder="Search for people">
            <div id="suggestions"></div>
        </div>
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
            <h1>Home</h1>
            <div class="posts"></div>
            <div id="postModal" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <form class="post-form">
                        <textarea id="post_content" placeholder="What's on your mind?"></textarea>
                        <button type="button" id="post_button">Post</button>
                    </form>
                </div>
            </div>
        </div>
        <div id="new_post_icon" class="new-post-icon">+</div>
    </div>
</body>
</html>
