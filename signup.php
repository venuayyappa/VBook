<!DOCTYPE html>
<html>
<head>
    <title>VBook | Signup</title>
    <style>
        #bar {
            height: 100px;
            background-color: #3c5a99;
            color: #d9dfeb;
            padding: 4px;
        }
        #signup_button {
            background-color: #42b72a;
            width: 70px;
            text-align: center;
            padding: 4px;
            border-radius: 4px;
            float: right;
        }
        #bar2 {
            background-color: white;
            width: 800px;
            margin: auto;
            margin-top: 50px;
            padding: 10px;
            padding-top: 50px;
            text-align: center;
            font-weight: bold;
        }
        #text {
            height: 40px;
            width: 300px;
            border-radius: 4px;
            border: solid 1px #ccc;
            padding: 4px;
            font-size: 14px;
        }
        #button {
            width: 300px;
            height: 40px;
            border-radius: 4px;
            font-weight: bold;
            border: none;
            background-color: #3c5a99;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body style="font-family: tahoma; background-color: #e9ebee">
    <div id="bar">
        <div style="font-size: 40px;"> VBook </div>
        <div id="signup_button" onclick="window.location.href='login.php'"> Log in </div>
    </div>
    <div id="bar2">
        Sign up to VBook<br><br>
        <form method="post" action="register.php">
            <input type="text" id="text" name="first_name" placeholder="First name"><br><br>
            <input type="text" id="text" name="last_name" placeholder="Last name"><br><br>
            <span style="font-weight: normal;">Gender: </span><br>
            <select id="text" name="gender">
                <option>Male</option>
                <option>Female</option>
            </select><br><br>
            <input type="email" id="text" name="email" placeholder="Email"><br><br>
            <input type="password" id="text" name="password" placeholder="Password"><br><br>
            <input type="password" id="text" name="retype_password" placeholder="Retype Password"><br><br>
            <input type="submit" id="button" value="Sign up"><br><br><br>
        </form>
    </div>
</body>
</html>
