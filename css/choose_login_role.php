<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Login Role</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f6fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 600px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }

        h1 {
            font-size: 1.75rem;
            margin-bottom: 20px;
            color: #333;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .role-btn {
            display: inline-block;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 80%;
            max-width: 300px;
            margin-bottom: 15px;
        }

        .user-login {
            background-color: #5aac44; /* Trello green */
            color: #fff;
        }

        .admin-login {
            background-color: #eb5a46; /* Trello red */
            color: #fff;
        }

        .role-btn:hover {
            opacity: 0.9;
            box-shadow: 0 3px 7px rgba(0, 0, 0, 0.15);
        }

        @media (min-width: 600px) {
            .button-group {
                flex-direction: row;
                justify-content: center;
            }

            .role-btn {
                width: auto;
                max-width: 180px;
                margin: 0 10px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Choose Login Role</h1>
        <div class="button-group">
            <a href="user_login.php" class="role-btn user-login">User Login</a>
            <a href="admin.php" class="role-btn admin-login">Admin Login</a>
        </div>
    </div>
</body>
</html>
