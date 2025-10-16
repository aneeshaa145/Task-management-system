<?php
include 'includes/db_connect.php'; // Include database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Task Management System</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f5f7; /* Trello light gray background */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #172b4d; /* Trello dark text */
        }

        .container {
            width: 90%;
            max-width: 800px;
            background-color: #ffffff; /* White card background */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
            overflow: hidden;
        }

        .header {
            background-color: #0079bf; /* Trello blue */
            color: #ffffff; /* White text for header */
            padding: 20px;
            text-align: center; /* Center the title */
        }

        .header h1 {
            font-size: 1.75rem;
            margin: 0;
            font-weight: bold;
        }

        .content {
            padding: 30px;
            text-align: center;
        }

        .content p {
            font-size: 1.1rem;
            color: #555555; /* Subtle gray text for description */
            margin-bottom: 25px;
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
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            border-radius: 5px; /* Rounded corners for buttons */
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth hover effect */
            width: 80%;
            max-width: 300px;
            margin-bottom: 15px; /* Space between buttons */
        }

        .user-login {
            background-color: #5aac44; /* Trello green */
            color: white; /* White text for button */
        }

        .user-register {
            background-color: #f2d600; /* Trello yellow */
            color: #333333; /* Darker text for contrast */
        }

        .role-btn:hover {
            opacity: 0.9; /* Slight transparency on hover */
            transform: translateY(-2px); /* Lift effect on hover */
        }

        @media (min-width: 600px) {
            .button-group {
                flex-direction: row; /* Align buttons in a row for larger screens */
                justify-content: center; /* Distribute buttons evenly */
                gap: 15px; /* Add space between buttons */
            }

            .role-btn {
                width: auto; /* Allow buttons to size themselves */
                max-width: 180px; /* Reduce maximum button width in the row */
                margin: 0 10px 15px; /* Adjust margins for row layout */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Employee Task Management System</h1>
        </div>
        <div class="content">
            <p>Assign and manage tasks effectively and stay organized with task management system.</p>
            <div class="button-group">
                <a href="choose_login_role.php" class="role-btn user-login">Login</a>
                <a href="register.php" class="role-btn user-register">Register</a>
            </div>
        </div>
    </div>
</body>
</html>
