<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$username = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* General Body Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f5f7; /* Trello light gray background */
            color: #172b4d; /* Trello dark text */
        }

        /* Header */
        .header {
            background-color: #0079bf; /* Trello blue */
            padding: 20px;
            text-align: left;
            font-size: 24px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
        }

        .header h1 {
            margin: 0;
            color: white;
        }

        .user-info {
            font-size: 14px;
            color: white;
        }

        /* Main Layout */
        .main-table {
            width: 100%;
            height: calc(100vh - 100px);
            display: flex;
            padding: 20px;
            box-sizing: border-box;
        }

        /* Sidebar Menu */
        .menu-table {
            width: 250px;
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px; /* Rounded corners */
            padding: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
        }

        .menu-btn {
            display: block;
            text-decoration: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            padding: 12px 20px;
            margin-bottom: 10px; /* Spacing between buttons */
            background-color: #0079bf; /* Trello blue */
            border-radius: 5px; /* Rounded corners for buttons */
            text-align: center;
            transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth hover effect */
        }

        .menu-btn:hover {
            background-color: #026aa7; /* Darker blue on hover */
            transform: translateY(-2px); /* Slight lift effect on hover */
        }

        /* Instructions Section */
        .instructions {
            flex-grow: 1;
            background-color: #ffffff; /* White card-like background */
            border-radius: 8px; /* Rounded corners */
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            font-size: 1.25rem; /* Soft shadow */
        }

        .instructions h1 {
            color:#172b4d; /* Trello dark text for headings */
        }

        .instructions ul {
            list-style-type: none; /* Remove default list bullets */
            padding-left: 0; 
        }

        .instructions li {
            margin-bottom: 10px; /* Space between items */
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Task Management System</h1>
        <div class="user-info">
            <span>Email:</span> admin@gmail.com | <span>Name:</span> Admin User
        </div>
    </div>


    <div class="main-table">
        
       
        <div class="menu-table">
            <a href="admin_dashboard.php" class="menu-btn">Dashboard</a>
            <a href="create_task.php" class="menu-btn">Create Task</a>
            <a href="manage_task.php" class="menu-btn">Manage Task</a>
            <a href="task_report.php" class="menu-btn">Task Assignment Report</a>
            <a href="leave_application.php" class="menu-btn">Leave Applications</a>
            <a href="logout.php" class="menu-btn">Logout</a>
        </div>

        
        <div class="instructions">
            <h1>Instructions for Admin</h1>
            <ul>
                <li>Everyone must complete their assigned tasks.</li>
                <li>Maintain office decorum at all times.</li>
                <li>Keep the office and your area neat and clean.</li>
                <li>Monitor task progress regularly.</li>
                
                
                
                </ul>
         </div>

    </div>

</body>
</html>
