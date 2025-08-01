<?php
session_start();
include("db_connect.php");

$user_id = $_SESSION['user_id'];

// Fetch user profile details
$sql = "SELECT users.first_name, users.last_name, users.email, profile.* FROM users INNER JOIN profile ON users.id = profile.user_id WHERE users.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile | VBook</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .navbar {
            height: 50px;
            background-color: #405d9b;
            color: #d9dfeb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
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
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 10px;
        }
        input[type="text"], input[type="email"], input[type="number"], select, textarea {
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            padding: 10px;
            background-color: #3b5998;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #314f8a;
        }
        .profile-details {
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .profile-details p {
            margin: 5px 0;
        }
        .profile-logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-logo img {
            width: 100px; /* Adjust as per your design */
            height: 100px; /* Adjust as per your design */
            border-radius: 50%;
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
        <div class="profile-logo">
            <img src="logo.png" alt="Profile Logo">
        </div>
        <h1>Profile</h1>
        <div class="profile-details" id="profile_details">
            <h2>Profile Details</h2>
            <p>Name: <?php echo isset($profile['first_name']) ? $profile['first_name'] . ' ' . $profile['last_name'] : ''; ?></p>
            <p>Email: <?php echo isset($profile['email']) ? $profile['email'] : ''; ?></p>
            <p>Bio: <?php echo isset($profile['bio']) ? $profile['bio'] : ''; ?></p>
            <p>Lives in: <?php echo isset($profile['lives_in']) ? $profile['lives_in'] : ''; ?></p>
            <p>Mobile Number: <?php echo isset($profile['mobile_number']) ? $profile['mobile_number'] : ''; ?></p>
            <p>Qualifications: <?php echo isset($profile['qualifications']) ? $profile['qualifications'] : ''; ?></p>
            <p>Marital Status: <?php echo isset($profile['marital_status']) ? $profile['marital_status'] : ''; ?></p>
            <p>Age: <?php echo isset($profile['age']) ? $profile['age'] : ''; ?></p>
            <p>Interests: <?php echo isset($profile['interests']) ? $profile['interests'] : ''; ?></p>
            <p>Gender: <?php echo isset($profile['gender']) ? $profile['gender'] : ''; ?></p>
        </div>
        <form id="profile_form">
            <label for="bio">Bio:</label>
            <textarea id="bio" name="bio"><?php echo isset($profile['bio']) ? $profile['bio'] : ''; ?></textarea>

            <label for="lives_in">Lives in:</label>
            <input type="text" id="lives_in" name="lives_in" value="<?php echo isset($profile['lives_in']) ? $profile['lives_in'] : ''; ?>">

            <label for="mobile_number">Mobile Number:</label>
            <input type="text" id="mobile_number" name="mobile_number" value="<?php echo isset($profile['mobile_number']) ? $profile['mobile_number'] : ''; ?>">

            <label for="qualifications">Qualifications:</label>
            <select id="qualifications" name="qualifications">
                <option value="undergraduate" <?php echo (isset($profile['qualifications']) && $profile['qualifications'] == 'undergraduate') ? 'selected' : ''; ?>>Undergraduate</option>
                <option value="postgraduate" <?php echo (isset($profile['qualifications']) && $profile['qualifications'] == 'postgraduate') ? 'selected' : ''; ?>>Postgraduate</option>
                <option value="pre_university" <?php echo (isset($profile['qualifications']) && $profile['qualifications'] == 'pre_university') ? 'selected' : ''; ?>>Pre University</option>
                <option value="secondary_school" <?php echo (isset($profile['qualifications']) && $profile['qualifications'] == 'secondary_school') ? 'selected' : ''; ?>>Secondary School</option>
                <option value="other" <?php echo (isset($profile['qualifications']) && $profile['qualifications'] == 'other') ? 'selected' : ''; ?>>Other</option>
            </select>

            <label for="marital_status">Marital Status:</label>
            <select id="marital_status" name="marital_status">
                <option value="single" <?php echo (isset($profile['marital_status']) && $profile['marital_status'] == 'single') ? 'selected' : ''; ?>>Single</option>
                <option value="married" <?php echo (isset($profile['marital_status']) && $profile['marital_status'] == 'married') ? 'selected' : ''; ?>>Married</option>
                <option value="divorced" <?php echo (isset($profile['marital_status']) && $profile['marital_status'] == 'divorced') ? 'selected' : ''; ?>>Divorced</option>
                <option value="other" <?php echo (isset($profile['marital_status']) && $profile['marital_status'] == 'other') ? 'selected' : ''; ?>>Other</option>
            </select>

            <label for="age">Age:</label>
            <input type="number" id="age" name="age" value="<?php echo isset($profile['age']) ? $profile['age'] : ''; ?>">

            <label for="interests">Interests:</label>
            <textarea id="interests" name="interests"><?php echo isset($profile['interests']) ? $profile['interests'] : ''; ?></textarea>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender">
                <option value="male" <?php echo (isset($profile['gender']) && $profile['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                <option value="female" <?php echo (isset($profile['gender']) && $profile['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
            </select>

            <button type="submit">Update Profile</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#profile_form").on("submit", function(e) {
                e.preventDefault();

                $.ajax({
                    url: 'update_profile.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        try {
                            var data = JSON.parse(response);
                            var profileDetails = `
                                <h2>Profile Details</h2>
                                <p>Name: ${data.first_name} ${data.last_name}</p>
                                <p>Email: ${data.email}</p>
                                <p>Bio: ${data.bio}</p>
                                <p>Lives in: ${data.lives_in}</p>
                                <p>Mobile Number: ${data.mobile_number}</p>
                                <p>Qualifications: ${data.qualifications}</p>
                                <p>Marital Status: ${data.marital_status}</p>
                                <p>Age: ${data.age}</p>
                                <p>Interests: ${data.interests}</p>
                                <p>Gender: ${data.gender}</p>
                            `;
                            $("#profile_details").html(profileDetails);
                            alert("Profile updated successfully!");
                        } catch (e) {
                            alert("Failed to update profile. Error: " + response);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Failed to update profile. Error: " + errorThrown);
                    }
                });
            });
        });
    </script>
</body>
</html>
